<?php

namespace App\Services;

use App\Mail\OrderStatusMail;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    public function notifyOrderUpdate(Order $order, string $headline, string $message): void
    {
        $order->loadMissing(['user', 'shipment']);

        // 1. Kirim Notifikasi Email
        if ($order->user?->email) {
            try {
                Mail::to($order->user->email)->send(new OrderStatusMail($order, $headline, $message));
            } catch (\Throwable $e) {
                Log::warning("Gagal mengirim email notifikasi pesanan {$order->order_number}: " . $e->getMessage());
            }
        }

        // 2. Kirim Notifikasi WhatsApp (via API Gateway seperti Fonnte jika token diisi di .env)
        $waToken = env('WHATSAPP_API_TOKEN');
        $phone = $order->user?->phone;

        if ($waToken && $phone) {
            try {
                $waText = "*[GadgetStore ID] {$headline}*\n\n"
                    . "Halo {$order->user->name},\n{$message}\n\n"
                    . "No. Pesanan: *{$order->order_number}*\n"
                    . "Total: *Rp " . number_format($order->grand_total, 0, ',', '.') . "*\n"
                    . ($order->shipment?->tracking_number ? "No. Resi: *{$order->shipment->tracking_number}*\n" : '')
                    . "\nDetail: " . route('orders.show', $order->order_number);

                Http::withHeaders(['Authorization' => $waToken])
                    ->post(env('WHATSAPP_API_URL', 'https://api.fonnte.com/send'), [
                        'target' => $phone,
                        'message' => $waText,
                    ]);
            } catch (\Throwable $e) {
                Log::warning("Gagal mengirim WhatsApp pesanan {$order->order_number}: " . $e->getMessage());
            }
        }
    }
}
