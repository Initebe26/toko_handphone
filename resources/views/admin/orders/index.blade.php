@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('header_title', 'Daftar Pesanan Pelanggan')

@section('content')
<div class="mb-5">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="No. Invoice / Nama Pelanggan..." class="form-input !w-64">

        <select name="order_status" class="form-input !w-48">
            <option value="">Semua Status Pesanan</option>
            @foreach(config('store.order_statuses') as $key => $label)
                <option value="{{ $key }}" {{ request('order_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <select name="payment_status" class="form-input !w-48">
            <option value="">Semua Status Bayar</option>
            @foreach(config('store.payment_statuses') as $key => $label)
                <option value="{{ $key }}" {{ request('payment_status') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">No. Pesanan</th>
                    <th class="px-5 py-3">Waktu</th>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">Total Bayar</th>
                    <th class="px-5 py-3">Pembayaran</th>
                    <th class="px-5 py-3">Status Pesanan</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 font-bold text-blue-600">
                            <a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $order->user?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $order->user?->phone }}</p>
                        </td>
                        <td class="px-5 py-4 font-bold text-slate-900">{{ format_rupiah($order->grand_total) }}</td>
                        <td class="px-5 py-4">
                            <x-status-badge type="payment" :status="$order->payment_status" />
                            <p class="mt-1 text-[11px] text-slate-500">{{ $order->payment?->paymentMethod?->name }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <x-status-badge type="order" :status="$order->order_status" />
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-secondary !py-1.5 !px-3 text-xs">Kelola</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">Tidak ada data pesanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-3">{{ $orders->links() }}</div>
</div>
@endsection