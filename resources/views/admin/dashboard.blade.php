@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Ringkasan Toko')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Omzet Lunas</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ format_rupiah($totalRevenue) }}</p>
        <p class="mt-1 text-xs text-emerald-600">Hari ini: {{ format_rupiah($todayRevenue) }}</p>
    </div>

    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Perlu Verifikasi Bayar</p>
        <p class="mt-2 text-2xl font-extrabold text-blue-600">{{ $pendingVerificationCount }}</p>
        <a href="{{ route('admin.orders.index', ['payment_status' => 'pending_verification']) }}" class="mt-1 inline-block text-xs font-medium text-blue-600 hover:underline">Cek bukti transfer &rarr;</a>
    </div>

    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pesanan Aktif</p>
        <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ $pendingOrdersCount }}</p>
        <a href="{{ route('admin.orders.index') }}" class="mt-1 inline-block text-xs font-medium text-slate-500 hover:underline">Kelola pesanan &rarr;</a>
    </div>

    <div class="card p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pelanggan & Katalog</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $totalCustomers }} <span class="text-sm font-normal text-slate-500">Pelanggan</span></p>
        <p class="mt-1 text-xs text-slate-500">{{ $totalProducts }} Model Handphone Terdaftar</p>
    </div>
</div>

<!-- Grafik Pendapatan Bulanan (Bar Visual) -->
<div class="card mt-6 p-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-900">Tren Penjualan 6 Bulan Terakhir</h2>
            <p class="text-xs text-slate-500">Akumulasi transaksi valid per bulan</p>
        </div>
        <a href="{{ route('admin.reports.sales') }}" class="btn-secondary !py-1.5 !px-3 text-xs">Buka Laporan Lengkap</a>
    </div>

    @if($monthlySales->isEmpty())
        <p class="mt-6 text-center text-sm text-slate-500">Belum ada data transaksi tercatat.</p>
    @else
        @php
            $maxRevenue = max(1, (float) $monthlySales->max('revenue'));
        @endphp
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-6">
            @foreach($monthlySales as $row)
                @php
                    $heightPercent = max(12, round(((float) $row->revenue / $maxRevenue) * 100));
                @endphp
                <div class="flex flex-col items-center rounded-lg border border-slate-100 bg-slate-50 p-3">
                    <span class="text-[11px] font-semibold text-slate-600">{{ format_rupiah($row->revenue) }}</span>
                    <div class="my-2 flex h-28 w-10 items-end rounded bg-slate-200 p-1">
                        <div class="w-full rounded bg-blue-600 transition-all" style="height: {{ $heightPercent }}%"></div>
                    </div>
                    <span class="text-xs font-bold text-slate-800">{{ $row->month }}</span>
                    <span class="text-[11px] text-slate-500">{{ $row->total_orders }} order</span>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
    <!-- Tabel Pesanan Terbaru -->
    <div class="card overflow-hidden xl:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-blue-600">
                                <a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $order->user?->name }}</td>
                            <td class="px-4 py-3 font-semibold">{{ format_rupiah($order->grand_total) }}</td>
                            <td class="px-4 py-3"><x-status-badge type="payment" :status="$order->payment_status" /></td>
                            <td class="px-4 py-3"><x-status-badge type="order" :status="$order->order_status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Peringatan Stok Menipis</h2>
            <a href="{{ route('admin.stocks.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Restock</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($lowStockVariants as $variant)
                <div class="flex items-center justify-between px-5 py-3.5">
                    <div class="min-w-0 pr-3">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $variant->product?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $variant->full_variant_name }} ({{ $variant->sku_variant }})</p>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-bold {{ $variant->stock <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $variant->stock <= 0 ? 'Habis' : $variant->stock . ' unit' }}
                    </span>
                </div>
            @empty
                <p class="p-6 text-center text-sm text-slate-500">Semua stok varian handphone dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection