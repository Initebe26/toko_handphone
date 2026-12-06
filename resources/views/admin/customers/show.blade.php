@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('header_title', 'Detail Pelanggan: ' . $customer->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.customers.index') }}" class="btn-secondary">&larr; Kembali ke Daftar Pelanggan</a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="card p-6">
        <h2 class="text-base font-bold text-slate-900">Profil & Alamat</h2>
        <div class="mt-4 space-y-2 text-sm">
            <p><span class="text-slate-500">Nama:</span> <span class="font-bold">{{ $customer->name }}</span></p>
            <p><span class="text-slate-500">Email:</span> {{ $customer->email }}</p>
            <p><span class="text-slate-500">Telepon:</span> {{ $customer->phone ?? '-' }}</p>
            <p><span class="text-slate-500">Bergabung:</span> {{ $customer->created_at->format('d M Y') }}</p>
        </div>

        <h3 class="mt-6 text-sm font-bold text-slate-800">Alamat Pengiriman ({{ $customer->addresses->count() }})</h3>
        <div class="mt-2 space-y-2">
            @forelse($customer->addresses as $addr)
                <div class="rounded-lg border border-slate-200 p-3 text-xs">
                    <p class="font-bold text-slate-900">{{ $addr->label }} — {{ $addr->recipient_name }}</p>
                    <p class="mt-1 text-slate-600">{{ $addr->formatted_address }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada alamat tersimpan.</p>
            @endforelse
        </div>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Riwayat Transaksi ({{ $customer->orders->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">No. Pesanan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-blue-600">
                                <a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-bold">{{ format_rupiah($order->grand_total) }}</td>
                            <td class="px-4 py-3"><x-status-badge type="order" :status="$order->order_status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-500">Pelanggan ini belum memiliki pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection