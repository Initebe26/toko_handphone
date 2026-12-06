<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentService
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
        private readonly OrderService $orderService,
        private readonly ActivityLogService $activityLogService
    ) {}

    /**
     * Pelanggan mengunggah bukti pembayaran manual.
     */
    public function submitManualProof(
        Order $order,
        UploadedFile $proofFile,
        string $senderName,
        ?string $transactionReference = null
    ): Payment {
        if (!in_array($order->payment_status, ['unpaid', 'failed'], true)) {
            throw new RuntimeException('Pembayaran untuk pesanan ini sedang diverifikasi atau sudah lunas.');
        }

        $payment = $order->payment;
        if (!$payment) {
            throw new RuntimeException('Data metode pembayaran pesanan tidak ditemukan.');
        }

        return DB::transaction(function () use ($order, $payment, $proofFile, $senderName, $transactionReference) {
            $newPath = $this->fileUploadService->uploadImage($proofFile, 'payment-proofs');
            if ($payment->proof_image_path) {
                $this->fileUploadService->deleteFile($payment->proof_image_path);
            }

            $payment->update([
                'sender_name' => $senderName,
                'transaction_reference' => $transactionReference,
                'proof_image_path' => $newPath,
                'status' => 'pending',
                'rejection_reason' => null,
            ]);

            $order->update([
                'payment_status' => 'pending_verification',
            ]);

            return $payment->fresh();
        });
    }

    /**
     * Admin memverifikasi atau menolak bukti pembayaran.
     */
    public function verifyByAdmin(
        Order $order,
        string $decision,
        ?string $rejectionReason = null,
        ?int $adminId = null
    ): Order {
        $payment = $order->payment;
        if (!$payment) {
            throw new RuntimeException('Data pembayaran tidak ditemukan.');
        }

        return DB::transaction(function () use ($order, $payment, $decision, $rejectionReason, $adminId) {
            $verifierId = $adminId ?? auth()->id();

            if ($decision === 'approve') {
                $payment->update([
                    'status' => 'verified',
                    'verified_by' => $verifierId,
                    'verified_at' => now(),
                    'rejection_reason' => null,
                ]);

                $this->activityLogService->log(
                    'verify_payment',
                    'payments',
                    "Admin menyetujui pembayaran untuk pesanan {$order->order_number}.",
                    $order,
                    $verifierId
                );

                return $this->orderService->transitionStatus(
                    $order,
                    'payment_received',
                    'Pembayaran telah diverifikasi dan diterima oleh Admin.',
                    $verifierId
                );
            }

            if ($decision === 'reject') {
                $reason = $rejectionReason ?: 'Bukti pembayaran tidak valid atau nominal tidak sesuai.';
                $payment->update([
                    'status' => 'rejected',
                    'verified_by' => $verifierId,
                    'verified_at' => now(),
                    'rejection_reason' => $reason,
                ]);

                $order->update([
                    'payment_status' => 'failed',
                ]);

                $this->activityLogService->log(
                    'reject_payment',
                    'payments',
                    "Admin menolak bukti pembayaran pesanan {$order->order_number}: {$reason}",
                    $order,
                    $verifierId
                );

                return $order->fresh();
            }

            throw new RuntimeException('Keputusan verifikasi pembayaran tidak valid.');
        });
    }

    /**
     * Hook siap integrasi untuk webhook Payment Gateway (Midtrans / Xendit) di masa mendatang.
     */
    public function handleGatewayWebhook(string $orderNumber, string $gatewayStatus, string $referenceId): void
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($gatewayStatus === 'settlement' || $gatewayStatus === 'paid') {
            $order->payment?->update([
                'transaction_reference' => $referenceId,
                'status' => 'verified',
                'verified_at' => now(),
            ]);

            $this->orderService->transitionStatus(
                $order,
                'payment_received',
                "Pembayaran otomatis terkonfirmasi melalui Payment Gateway ({$referenceId})."
            );
        }
    }
}