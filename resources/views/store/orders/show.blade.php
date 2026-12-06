@extends('layouts.store')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs text-slate-500">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn-primary !bg-slate-800 hover:!bg-slate-900 !py-2 text-xs">
                &#128424; Download Invoice PDF
            </a>
            <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin GadgetStore ID, saya ingin konfirmasi pesanan #' . $order->order_number) }}" target="_blank" class="btn-primary !bg-emerald-600 hover:!bg-emerald-700 !py-2 text-xs">
                Chat WhatsApp
            </a>
            <a href="{{ route('orders.index') }}" class="btn-secondary !py-2 text-xs">&larr; Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <!-- Status & Tombol Aksi Pelanggan -->
            <div class="card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <x-status-badge type="order" :status="$order->order_status" />
                        <x-status-badge type="payment" :status="$order->payment_status" />
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @if(in_array($order->payment_status, ['unpaid', 'failed']) && $order->order_status === 'pending_payment')
                            <a href="{{ route('payment.show', $order) }}" class="btn-primary !py-1.5 !px-3.5 text-xs">Selesaikan Pembayaran</a>
                        @endif

                        @if($order->canBeCancelledByCustomer())
                            <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?');">
                                @csrf
                                <button type="submit" class="btn-danger !py-1.5 !px-3.5 text-xs">Batalkan Pesanan</button>
                            </form>
                        @endif

                        @if($order->order_status === 'shipped')
                            <form method="POST" action="{{ route('orders.confirm-received', $order) }}" onsubmit="return confirm('Konfirmasi bahwa paket handphone sudah Anda terima dengan baik?');">
                                @csrf
                                <button type="submit" class="btn-primary !bg-emerald-600 hover:!bg-emerald-700 !py-1.5 !px-3.5 text-xs">Konfirmasi Pesanan Diterima</button>
                            </form>
                        @endif
                    </div>
                </div>

                @if($order->shipment)
                    <div class="mt-4 rounded-xl bg-slate-50 p-4 text-xs">
                        <p class="font-bold text-slate-900">Informasi Pengiriman ({{ $order->shipment->shippingMethod?->full_service_name }})</p>
                        <p class="mt-1 text-slate-600">
                            Nomor Resi: <span class="font-mono font-bold text-blue-600">{{ $order->shipment->tracking_number ?? 'Menunggu input resi oleh Admin' }}</span>
                        </p>
                    </div>
                @endif
            </div>

            <!-- Item Produk & Form Ulasan -->
            <div class="card overflow-hidden">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-base font-bold text-slate-900">Produk Handphone Dibeli</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $item->product_name_snapshot }}</p>
                                    <p class="text-xs text-slate-500">Varian: {{ $item->variant_name_snapshot }} | {{ $item->quantity }} x {{ format_rupiah($item->unit_price) }}</p>
                                </div>
                                <p class="font-bold text-slate-900">{{ format_rupiah($item->subtotal) }}</p>
                            </div>

                            <!-- Form Ulasan jika Pesanan Selesai -->
                            @if($order->order_status === 'completed')
                                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    @if($item->review)
                                        <p class="text-xs font-bold text-emerald-700">Ulasan Anda: {{ str_repeat('★', $item->review->rating) }}</p>
                                        <p class="mt-1 text-xs text-slate-600">{{ $item->review->comment }}</p>
                                    @else
                                        <form method="POST" action="{{ route('reviews.store', $item) }}" class="space-y-2.5">
                                            @csrf
                                            <p class="text-xs font-bold text-slate-800">Berikan Penilaian & Ulasan Produk:</p>
                                            <div class="flex flex-wrap items-center gap-3">
                                                <select name="rating" required class="form-input !w-36 !py-1.5 text-xs">
                                                    <option value="5">★★★★★ (5 - Sangat Puas)</option>
                                                    <option value="4">★★★★☆ (4 - Puas)</option>
                                                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                                                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                                    <option value="1">★☆☆☆☆ (1 - Buruk)</option>
                                                </select>
                                                <input type="text" name="comment" placeholder="Bagikan pengalaman Anda menggunakan HP ini..." class="form-input flex-1 !py-1.5 text-xs">
                                                <button type="submit" class="btn-primary !py-1.5 !px-3 text-xs">Kirim Ulasan</button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Riwayat Status -->
            <div class="card p-6">
                <h2 class="text-base font-bold text-slate-900">Riwayat Perjalanan Pesanan</h2>
                <div class="mt-4 space-y-3">
                    @foreach($order->statusHistories as $hist)
                        <div class="border-l-2 border-blue-600 pl-3.5 text-xs">
                            <p class="font-bold text-slate-900">{{ order_status_label($hist->status_to) }}</p>
                            @if($hist->notes)
                                <p class="text-slate-600">{{ $hist->notes }}</p>
                            @endif
                            <p class="text-[11px] text-slate-400">{{ $hist->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Ringkasan Pembayaran & Alamat -->
        <div class="space-y-6">
            <div class="card p-6 text-sm">
                <h2 class="text-base font-bold text-slate-900">Rincian Pembayaran</h2>
                <div class="mt-4 space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span>Metode</span>
                        <span class="font-semibold">{{ $order->payment?->paymentMethod?->name }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span>{{ format_rupiah($order->subtotal) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-600">
                            <span>Diskon</span>
                            <span>-{{ format_rupiah($order->discount_amount) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600">
                        <span>Ongkos Kirim</span>
                        <span>{{ format_rupiah($order->shipping_cost) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-2.5 text-base font-extrabold text-slate-900">
                        <span>Total Bayar</span>
                        <span class="text-blue-600">{{ format_rupiah($order->grand_total) }}</span>
                    </div>
                </div>
            </div>

            <div class="card p-6 text-xs">
                <h2 class="text-sm font-bold text-slate-900">Alamat Pengiriman</h2>
                @php $addr = $order->shipping_address_snapshot; @endphp
                <p class="mt-2 font-bold text-slate-800">{{ $addr['recipient_name'] ?? '-' }} ({{ $addr['phone'] ?? '-' }})</p>
                <p class="mt-1 leading-relaxed text-slate-600">
                    {{ $addr['full_address'] ?? '' }}, Kec. {{ $addr['district'] ?? '' }}, {{ $addr['city'] ?? '' }}, {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection