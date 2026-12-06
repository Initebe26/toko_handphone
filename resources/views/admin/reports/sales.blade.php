@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('header_title', 'Laporan Penjualan & Analitik')

@section('content')
<!-- Filter Bar -->
<div class="no-print card mb-6 p-5">
    <form method="GET" action="{{ route('admin.reports.sales') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label class="form-label text-xs">Periode Laporan</label>
            <select name="period" class="form-input text-xs">
                <option value="daily" {{ ($filters['period'] ?? '') === 'daily' ? 'selected' : '' }}>Hari Ini (Harian)</option>
                <option value="weekly" {{ ($filters['period'] ?? '') === 'weekly' ? 'selected' : '' }}>Minggu Ini (Mingguan)</option>
                <option value="monthly" {{ ($filters['period'] ?? 'monthly') === 'monthly' ? 'selected' : '' }}>Bulan Ini (Bulanan)</option>
                <option value="yearly" {{ ($filters['period'] ?? '') === 'yearly' ? 'selected' : '' }}>Tahun Ini (Tahunan)</option>
                <option value="custom" {{ ($filters['period'] ?? '') === 'custom' ? 'selected' : '' }}>Rentang Tanggal Kustom</option>
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-input text-xs">
        </div>
        <div>
            <label class="form-label text-xs">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-input text-xs">
        </div>
        <div>
            <label class="form-label text-xs">Status Pesanan</label>
            <select name="order_status" class="form-input text-xs">
                <option value="">Semua Status</option>
                @foreach(config('store.order_statuses') as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['order_status'] ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Kategori</label>
            <select name="category_id" class="form-input text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Produk Handphone</label>
            <select name="product_id" class="form-input text-xs">
                <option value="">Semua Produk</option>
                @foreach($products as $prod)
                    <option value="{{ $prod->id }}" {{ ($filters['product_id'] ?? '') == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Pelanggan</label>
            <select name="customer_id" class="form-input text-xs">
                <option value="">Semua Pelanggan</option>
                @foreach($customers as $cust)
                    <option value="{{ $cust->id }}" {{ ($filters['customer_id'] ?? '') == $cust->id ? 'selected' : '' }}>{{ $cust->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Metode Pembayaran</label>
            <select name="payment_method_id" class="form-input text-xs">
                <option value="">Semua Metode</option>
                @foreach($paymentMethods as $pm)
                    <option value="{{ $pm->id }}" {{ ($filters['payment_method_id'] ?? '') == $pm->id ? 'selected' : '' }}>{{ $pm->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 sm:col-span-2 lg:col-span-4">
            <div class="flex gap-2">
                <button type="submit" class="btn-primary !py-2 text-xs">Terapkan Filter</button>
                <a href="{{ route('admin.reports.sales') }}" class="btn-secondary !py-2 text-xs">Reset</a>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="btn-secondary !py-2 text-xs">Cetak Laporan</button>
                <a href="{{ route('admin.reports.sales.pdf', request()->query()) }}" class="btn-danger !py-2 text-xs">Ekspor PDF</a>
                <a href="{{ route('admin.reports.sales.excel', request()->query()) }}" class="btn-primary !bg-emerald-600 hover:!bg-emerald-700 !py-2 text-xs">Ekspor Excel (.xlsx)</a>
            </div>
        </div>
    </form>
</div>

<!-- Ringkasan Finansial -->
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <div class="card p-4">
        <p class="text-xs text-slate-500">Pendapatan Kotor</p>
        <p class="mt-1 text-lg font-extrabold text-slate-900">{{ format_rupiah($summary['gross_revenue']) }}</p>
    </div>
    <div class="card p-4">
        <p class="text-xs text-slate-500">Total Diskon Promo</p>
        <p class="mt-1 text-lg font-extrabold text-rose-600">-{{ format_rupiah($summary['total_discount']) }}</p>
    </div>
    <div class="card p-4">
        <p class="text-xs text-slate-500">Total Ongkos Kirim</p>
        <p class="mt-1 text-lg font-extrabold text-slate-800">{{ format_rupiah($summary['total_shipping']) }}</p>
    </div>
    <div class="card p-4">
        <p class="text-xs text-slate-500">Total Penerimaan Bersih</p>
        <p class="mt-1 text-lg font-extrabold text-emerald-600">{{ format_rupiah($summary['net_revenue']) }}</p>
    </div>
    <div class="card p-4">
        <p class="text-xs text-slate-500">Total Transaksi / Batal</p>
        <p class="mt-1 text-lg font-extrabold text-slate-900">{{ $summary['total_transactions'] }} <span class="text-xs font-normal text-rose-600">({{ $summary['cancelled_count'] }} batal)</span></p>
    </div>
</div>

<!-- Top Produk, Kategori, & Pelanggan -->
<div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="card p-5">
        <h3 class="text-sm font-bold text-slate-900">Handphone Terlaris</h3>
        <ul class="mt-3 divide-y divide-slate-100 text-xs">
            @forelse($summary['top_products'] as $tp)
                <li class="flex justify-between py-2">
                    <span class="font-medium text-slate-800">{{ $tp->product_name_snapshot }}</span>
                    <span class="font-bold text-blue-600">{{ $tp->total_qty }} unit</span>
                </li>
            @empty
                <li class="py-4 text-center text-slate-400">Tidak ada data</li>
            @endforelse
        </ul>
    </div>
    <div class="card p-5">
        <h3 class="text-sm font-bold text-slate-900">Kategori Terlaris</h3>
        <ul class="mt-3 divide-y divide-slate-100 text-xs">
            @forelse($summary['top_categories'] as $tc)
                <li class="flex justify-between py-2">
                    <span class="font-medium text-slate-800">{{ $tc->category_name }}</span>
                    <span class="font-bold text-blue-600">{{ $tc->total_qty }} unit</span>
                </li>
            @empty
                <li class="py-4 text-center text-slate-400">Tidak ada data</li>
            @endforelse
        </ul>
    </div>
    <div class="card p-5">
        <h3 class="text-sm font-bold text-slate-900">Pelanggan Teraktif</h3>
        <ul class="mt-3 divide-y divide-slate-100 text-xs">
            @forelse($summary['top_customers'] as $tcust)
                <li class="flex justify-between py-2">
                    <span class="font-medium text-slate-800">{{ $tcust->name }} ({{ $tcust->order_count }}x)</span>
                    <span class="font-bold text-emerald-600">{{ format_rupiah($tcust->total_spent) }}</span>
                </li>
            @empty
                <li class="py-4 text-center text-slate-400">Tidak ada data</li>
            @endforelse
        </ul>
    </div>
</div>

<!-- Tabel Detail Transaksi -->
<div class="card overflow-hidden">
    <div class="border-b border-slate-200 px-6 py-4">
        <h3 class="text-sm font-bold text-slate-900">Rincian Transaksi ({{ $summary['start_date']->format('d/m/Y') }} - {{ $summary['end_date']->format('d/m/Y') }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">No. Pesanan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Subtotal</th>
                    <th class="px-4 py-3">Diskon</th>
                    <th class="px-4 py-3">Ongkir</th>
                    <th class="px-4 py-3">Grand Total</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-bold">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $order->user?->name }}</td>
                        <td class="px-4 py-3">{{ format_rupiah($order->subtotal) }}</td>
                        <td class="px-4 py-3 text-rose-600">{{ format_rupiah($order->discount_amount) }}</td>
                        <td class="px-4 py-3">{{ format_rupiah($order->shipping_cost) }}</td>
                        <td class="px-4 py-3 font-bold">{{ format_rupiah($order->grand_total) }}</td>
                        <td class="px-4 py-3">{{ order_status_label($order->order_status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="no-print border-t border-slate-100 px-4 py-3">{{ $orders->links() }}</div>
</div>
@endsection