<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - {{ config('store.name') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
        .summary-box { margin-bottom: 12px; padding: 8px; background: #f8fafc; border: 1px solid #cbd5e1; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>LAPORAN PENJUALAN — {{ strtoupper(config('store.name')) }}</h1>
    <div class="meta">
        Periode: {{ $summary['start_date']->format('d/m/Y') }} s/d {{ $summary['end_date']->format('d/m/Y') }} |
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <div class="summary-box">
        <strong>Pendapatan Kotor:</strong> {{ format_rupiah($summary['gross_revenue']) }} &nbsp;|&nbsp;
        <strong>Total Diskon:</strong> {{ format_rupiah($summary['total_discount']) }} &nbsp;|&nbsp;
        <strong>Total Ongkir:</strong> {{ format_rupiah($summary['total_shipping']) }} &nbsp;|&nbsp;
        <strong>Penerimaan Bersih:</strong> {{ format_rupiah($summary['net_revenue']) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Diskon</th>
                <th class="text-right">Ongkir</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $order->user?->name }}</td>
                    <td>{{ $order->payment?->paymentMethod?->name ?? '-' }}</td>
                    <td>{{ order_status_label($order->order_status) }}</td>
                    <td class="text-right">{{ format_rupiah($order->subtotal) }}</td>
                    <td class="text-right">{{ format_rupiah($order->discount_amount) }}</td>
                    <td class="text-right">{{ format_rupiah($order->shipping_cost) }}</td>
                    <td class="text-right"><strong>{{ format_rupiah($order->grand_total) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>