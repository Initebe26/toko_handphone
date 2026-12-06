<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; line-height: 1.5; }
        .header { width: 100%; border-bottom: 2px solid #2563eb; padding-bottom: 12px; margin-bottom: 20px; }
        .header td { vertical-align: top; }
        .store-name { font-size: 20px; font-weight: bold; color: #1d4ed8; margin: 0; }
        .invoice-title { font-size: 18px; font-weight: bold; text-align: right; color: #111827; margin: 0; }
        .badge { display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: bold; border-radius: 4px; text-transform: uppercase; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-unpaid { background: #fef3c7; color: #92400e; }
        .info-box { width: 100%; margin-bottom: 20px; border-collapse: separate; border-spacing: 8px 0; }
        .info-box td { width: 50%; vertical-align: top; padding: 10px; background: #f9fafb; border: 1px solid #e5e7eb; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th { background: #2563eb; color: #ffffff; text-align: left; padding: 8px 10px; font-size: 11px; }
        table.items td { border-bottom: 1px solid #e5e7eb; padding: 8px 10px; }
        .text-right { text-align: right; }
        .totals { width: 45%; margin-left: auto; border-collapse: collapse; }
        .totals td { padding: 6px 8px; }
        .totals tr.grand td { font-weight: bold; font-size: 14px; border-top: 2px solid #111827; color: #1d4ed8; }
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>
    @php
        $addr = $order->shipping_address_snapshot ?? [];
        $isPaid = in_array($order->payment_status, ['paid', 'verified']) || in_array($order->order_status, ['paid', 'processing', 'shipped', 'completed']);
    @endphp
    <table class="header">
        <tr>
            <td>
                <p class="store-name">{{ config('app.name', 'GadgetStore ID') }}</p>
                <p style="margin:2px 0; color:#4b5563;">Pusat Penjualan Smartphone Resmi & Bergaransi</p>
            </td>
            <td class="text-right">
                <p class="invoice-title">INVOICE</p>
                <p style="margin:2px 0;"><strong>No:</strong> {{ $order->order_number }}</p>
                <p style="margin:2px 0;"><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                <span class="badge {{ $isPaid ? 'badge-paid' : 'badge-unpaid' }}">
                    {{ $isPaid ? 'LUNAS' : strtoupper($order->payment_status ?? $order->order_status) }}
                </span>
            </td>
        </tr>
    </table>

    <table class="info-box">
        <tr>
            <td>
                <strong>Ditagihkan & Dikirim Kepada:</strong><br>
                {{ $addr['recipient_name'] ?? ($order->user->name ?? 'Pelanggan') }} ({{ $addr['phone'] ?? '-' }})<br>
                {{ $order->user->email ?? '-' }}<br>
                {{ $addr['full_address'] ?? '' }} {{ !empty($addr['district']) ? ', Kec. '.$addr['district'] : '' }} {{ !empty($addr['city']) ? ', '.$addr['city'] : '' }} {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}
            </td>
            <td>
                <strong>Pengiriman & Pembayaran:</strong><br>
                Kurir: {{ $order->shipment->shippingMethod->full_service_name ?? ($order->shipment->shippingMethod->name ?? '-') }}<br>
                No. Resi: <strong>{{ $order->shipment->tracking_number ?? 'Belum tersedia' }}</strong><br>
                Metode Bayar: {{ $order->payment->paymentMethod->name ?? '-' }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Produk & Varian</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>
                    <strong>{{ $item->product_name_snapshot ?? ($item->variant->product->name ?? 'Smartphone') }}</strong><br>
                    <small style="color:#6b7280;">Varian: {{ $item->variant_name_snapshot ?? '-' }} (SKU: {{ $item->variant->sku ?? '-' }})</small>
                </td>
                <td class="text-right">Rp {{ number_format($item->unit_price ?? 0, 0, ',', '.') }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal Produk</td>
            <td class="text-right">Rp {{ number_format($order->subtotal ?? 0, 0, ',', '.') }}</td>
        </tr>
        @if(($order->discount_amount ?? 0) > 0)
        <tr>
            <td>Diskon Promo</td>
            <td class="text-right" style="color:#16a34a;">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td>Ongkos Kirim</td>
            <td class="text-right">Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr class="grand">
            <td>TOTAL BAYAR</td>
            <td class="text-right">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah berbelanja di {{ config('app.name', 'GadgetStore ID') }}. Dokumen ini sah dan diterbitkan secara otomatis oleh sistem.
    </div>
</body>
</html>
