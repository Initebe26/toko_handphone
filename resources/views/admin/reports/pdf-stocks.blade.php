<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - {{ config('store.name') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .meta { font-size: 10px; color: #64748b; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h1>LAPORAN STOK PRODUK HANDPHONE — {{ strtoupper(config('store.name')) }}</h1>
    <div class="meta">Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</div>

    <table>
        <thead>
            <tr>
                <th>SKU Varian</th>
                <th>Nama Handphone</th>
                <th>Merek</th>
                <th>Kategori</th>
                <th>Varian (Warna & RAM/ROM)</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-right">Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($variants as $v)
                <tr>
                    <td>{{ $v->sku_variant }}</td>
                    <td>{{ $v->product?->name }}</td>
                    <td>{{ $v->product?->brand?->name }}</td>
                    <td>{{ $v->product?->category?->name }}</td>
                    <td>{{ $v->full_variant_name }}</td>
                    <td class="text-right">{{ format_rupiah($v->final_price) }}</td>
                    <td class="text-right"><strong>{{ $v->stock }}</strong></td>
                    <td>{{ $v->stock <= 0 ? 'Habis' : ($v->stock <= $v->min_stock_alert ? 'Hampir Habis' : 'Aman') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>