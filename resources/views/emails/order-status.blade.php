<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $headline }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f3f4f6; padding: 24px; color: #1f2937;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e5e7eb;">
        <div style="background: #2563eb; padding: 20px 24px; color: #ffffff;">
            <h2 style="margin: 0; font-size: 18px;">GadgetStore ID</h2>
            <p style="margin: 4px 0 0; font-size: 13px; opacity: 0.9;">{{ $headline }}</p>
        </div>
        <div style="padding: 24px;">
            <p>Halo <strong>{{ $order->user->name ?? 'Pelanggan' }}</strong>,</p>
            <p>{{ $messageBody }}</p>

            <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px; margin: 16px 0; font-size: 13px;">
                <p style="margin: 0 0 6px;"><strong>No. Pesanan:</strong> {{ $order->order_number }}</p>
                <p style="margin: 0 0 6px;"><strong>Status:</strong> {{ strtoupper($order->order_status) }}</p>
                <p style="margin: 0 0 6px;"><strong>Total Pembayaran:</strong> Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
                @if($order->shipment?->tracking_number)
                <p style="margin: 0;"><strong>No. Resi:</strong> {{ $order->shipment->tracking_number }}</p>
                @endif
            </div>

            <a href="{{ route('orders.show', $order->order_number) }}" style="display: inline-block; background: #2563eb; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 8px; font-weight: bold; font-size: 13px;">
                Lihat Detail Pesanan
            </a>
        </div>
        <div style="background: #f9fafb; padding: 14px 24px; text-align: center; font-size: 11px; color: #6b7280; border-top: 1px solid #e5e7eb;">
            Email otomatis dari GadgetStore ID. Mohon tidak membalas email ini secara langsung.
        </div>
    </div>
</body>
</html>
