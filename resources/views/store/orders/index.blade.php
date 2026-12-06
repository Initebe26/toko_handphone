@extends('layouts.store')

@section('title', 'Pesanan Saya')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pesanan Saya</h1>

    <!-- Filter Status -->
    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('orders.index') }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
            Semua
        </a>
        @foreach(config('store.order_statuses') as $key => $label)
            <a href="{{ route('orders.index', ['status' => $key]) }}" class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ request('status') === $key ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 space-y-4">
        @forelse($orders as $order)
            <div class="card p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-sm font-extrabold text-slate-900">{{ $order->order_number }}</span>
                        <span class="ml-2 text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge type="payment" :status="$order->payment_status" />
                        <x-status-badge type="order" :status="$order->order_status" />
                    </div>
                </div>

                <div class="mt-3 space-y-2">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between text-xs">
                            <p class="text-slate-700">
                                <span class="font-bold text-slate-900">{{ $item->product_name_snapshot }}</span>
                                ({{ $item->variant_name_snapshot }}) &times; {{ $item->quantity }}
                            </p>
                            <span class="font-semibold">{{ format_rupiah($item->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
                    <div>
                        <span class="text-xs text-slate-500">Total Pembayaran:</span>
                        <span class="ml-1 text-base font-extrabold text-blue-600">{{ format_rupiah($order->grand_total) }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if(in_array($order->payment_status, ['unpaid', 'failed']) && $order->order_status === 'pending_payment')
                            <a href="{{ route('payment.show', $order) }}" class="btn-primary !py-1.5 !px-3.5 text-xs">Bayar Sekarang</a>
                        @endif
                        <a href="{{ route('orders.show', $order) }}" class="btn-secondary !py-1.5 !px-3.5 text-xs">Detail Pesanan</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-12 text-center">
                <p class="text-base font-bold text-slate-800">Belum ada pesanan</p>
                <p class="mt-1 text-xs text-slate-500">Anda belum pernah melakukan transaksi pembelian handphone.</p>
                <a href="{{ route('catalog.index') }}" class="btn-primary mt-4 text-xs">Mulai Belanja</a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection