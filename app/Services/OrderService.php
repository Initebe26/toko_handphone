<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly ActivityLogService $activityLogService
    ) {}

    /**
     * Mengubah status pesanan secara terkontrol dan mencatat riwayat status.
     */
    public function transitionStatus(
        Order $order,
        string $newStatus,
        ?string $notes = null,
        ?int $actorId = null
    ): Order {
        $allowedStatuses = array_keys(config('store.order_statuses'));
        if (!in_array($newStatus, $allowedStatuses, true)) {
            throw new RuntimeException('Status pesanan tidak valid.');
        }

        if ($order->order_status === $newStatus) {
            return $order;
        }

        if (in_array($order->order_status, ['completed', 'cancelled', 'failed'], true)) {
            throw new RuntimeException('Pesanan yang sudah selesai, dibatalkan, atau gagal tidak dapat diubah statusnya lagi.');
        }

        return DB::transaction(function () use ($order, $newStatus, $notes, $actorId) {
            $oldStatus = $order->order_status;
            $updateData = ['order_status' => $newStatus];

            if ($newStatus === 'payment_received' && is_null($order->paid_at)) {
                $updateData['paid_at'] = now();
                $updateData['payment_status'] = 'paid';
            }

            if ($newStatus === 'completed') {
                $updateData['completed_at'] = now();
                if ($order->shipment) {
                    $order->shipment->update([
                        'status' => 'delivered',
                        'delivered_at' => now(),
                    ]);
                }
            }

            if (in_array($newStatus, ['cancelled', 'failed'], true)) {
                $updateData['cancelled_reason'] = $notes ?? 'Dibatalkan';
                if ($order->payment_status === 'paid') {
                    $updateData['payment_status'] = 'refunded';
                } elseif ($newStatus === 'failed') {
                    $updateData['payment_status'] = 'failed';
                }

                // Kembalikan stok varian handphone yang dipesan
                $order->loadMissing('items.variant');
                foreach ($order->items as $item) {
                    if ($item->variant) {
                        $this->stockService->addStock(
                            $item->variant,
                            $item->quantity,
                            'OrderCancelled',
                            $order->id,
                            "Pengembalian stok dari pesanan {$order->order_number} ({$newStatus})",
                            $actorId
                        );
                    }
                }
            }

            $order->update($updateData);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $actorId ?? auth()->id(),
                'status_from' => $oldStatus,
                'status_to' => $newStatus,
                'notes' => $notes,
            ]);

            $this->activityLogService->log(
                'update_order_status',
                'orders',
                "Status pesanan {$order->order_number} diubah dari {$oldStatus} ke {$newStatus}.",
                $order,
                $actorId
            );

            return $order->fresh(['items', 'statusHistories', 'payment', 'shipment']);
        });
    }
}