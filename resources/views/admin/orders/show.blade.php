@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_number)
@section('header_title', 'Detail Pesanan: ' . $order->order_number)

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2.5">
        <x-status-badge type="order" :status="$order->order_status" />
        <x-status-badge type="payment" :status="$order->payment_status" />
        <span class="text-xs text-slate-500">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn-secondary">&larr; Kembali ke Daftar Pesanan</a>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Kolom Kiri (2 Kolom): Item Produk, Alamat, & Riwayat Status -->
    <div class="space-y-6 lg:col-span-2">
        <!-- Daftar Item Handphone -->
        <div class="card overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-bold text-slate-900">Item Handphone Dipesan</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between gap-4 px-6 py-4">
                        <div>
                            <p class="font-bold text-slate-900">{{ $item->product_name_snapshot }}</p>
                            <p class="text-xs text-slate-600">Varian: <span class="font-semibold">{{ $item->variant_name_snapshot }}</span> | SKU: {{ $item->sku_snapshot }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $item->quantity }} unit x {{ format_rupiah($item->unit_price) }}</p>
                        </div>
                        <p class="font-bold text-slate-900">{{ format_rupiah($item->subtotal) }}</p>
                    </div>
                @endforeach
            </div>
            <div class="space-y-1.5 border-t border-slate-200 bg-slate-50 px-6 py-4 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Produk</span>
                    <span>{{ format_rupiah($order->subtotal) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-600">
                        <span>Diskon Promo ({{ $order->promotion?->code ?? 'Voucher' }})</span>
                        <span>-{{ format_rupiah($order->discount_amount) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-slate-600">
                    <span>Ongkos Kirim ({{ format_weight($order->total_weight_grams) }})</span>
                    <span>{{ format_rupiah($order->shipping_cost) }}</span>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-extrabold text-slate-900">
                    <span>Total Pembayaran</span>
                    <span>{{ format_rupiah($order->grand_total) }}</span>
                </div>
            </div>
        </div>

        <!-- Informasi Pelanggan & Alamat Pengiriman -->
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Informasi Pelanggan & Pengiriman</h2>
            @php $addr = $order->shipping_address_snapshot; @endphp
            <div class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase text-slate-400">Akun Pemesan</p>
                    <p class="mt-1 font-bold text-slate-900">{{ $order->user?->name }}</p>
                    <p class="text-slate-600">{{ $order->user?->email }} • {{ $order->user?->phone }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase text-slate-400">Alamat Penerima ({{ $addr['label'] ?? 'Utama' }})</p>
                    <p class="mt-1 font-bold text-slate-900">{{ $addr['recipient_name'] ?? '-' }} ({{ $addr['phone'] ?? '-' }})</p>
                    <p class="text-slate-600">
                        {{ $addr['full_address'] ?? '' }}, Kec. {{ $addr['district'] ?? '' }}, {{ $addr['city'] ?? '' }}, {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}
                    </p>
                </div>
            </div>
            @if($order->customer_notes)
                <div class="mt-4 rounded-lg bg-amber-50 p-3 text-xs text-amber-900">
                    <span class="font-bold">Catatan Pelanggan:</span> {{ $order->customer_notes }}
                </div>
            @endif
        </div>

        <!-- Riwayat Perubahan Status -->
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Riwayat Status Pesanan</h2>
            <div class="mt-4 space-y-3">
                @foreach($order->statusHistories as $history)
                    <div class="flex items-start justify-between border-l-2 border-blue-600 pl-3.5 text-sm">
                        <div>
                            <p class="font-bold text-slate-900">{{ order_status_label($history->status_to) }}</p>
                            @if($history->notes)
                                <p class="text-xs text-slate-600">{{ $history->notes }}</p>
                            @endif
                            <p class="text-[11px] text-slate-400">Oleh: {{ $history->changer?->name ?? 'Sistem' }}</p>
                        </div>
                        <span class="text-xs text-slate-500">{{ $history->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Panel Aksi Admin (Verifikasi Bayar, Resi, Status) -->
    <div class="space-y-6">
        <!-- Verifikasi Pembayaran -->
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Verifikasi Pembayaran</h2>
            @if($order->payment)
                <div class="mt-3 space-y-1.5 text-sm">
                    <p><span class="text-slate-500">Metode:</span> <span class="font-semibold">{{ $order->payment->paymentMethod?->name }}</span></p>
                    <p><span class="text-slate-500">Nominal:</span> <span class="font-bold text-slate-900">{{ format_rupiah($order->payment->amount) }}</span></p>
                    @if($order->payment->sender_name)
                        <p><span class="text-slate-500">Nama Pengirim:</span> <span class="font-semibold">{{ $order->payment->sender_name }}</span></p>
                    @endif
                    @if($order->payment->transaction_reference)
                        <p><span class="text-slate-500">Ref/Catatan:</span> {{ $order->payment->transaction_reference }}</p>
                    @endif
                </div>

                @if($order->payment->proof_image_path)
                    <div class="mt-4">
                        <p class="mb-1.5 text-xs font-semibold text-slate-600">Bukti Transfer Pelanggan:</p>
                        <a href="{{ \App\Services\FileUploadService::getImageUrl($order->payment->proof_image_path) }}" target="_blank">
                            <img src="{{ \App\Services\FileUploadService::getImageUrl($order->payment->proof_image_path) }}" alt="Bukti Bayar" class="max-h-60 w-full rounded-lg border border-slate-200 object-contain bg-slate-50">
                        </a>
                    </div>
                @else
                    <p class="mt-3 rounded-lg bg-slate-100 p-3 text-xs text-slate-600">Pelanggan belum mengunggah bukti pembayaran.</p>
                @endif

                @if($order->payment_status === 'pending_verification' || ($order->payment->proof_image_path && $order->payment_status !== 'paid'))
                    <div class="mt-4 space-y-3 border-t border-slate-200 pt-4">
                        <form method="POST" action="{{ route('admin.orders.verify-payment', $order) }}">
                            @csrf
                            <input type="hidden" name="decision" value="approve">
                            <button type="submit" class="btn-primary w-full !bg-emerald-600 hover:!bg-emerald-700">Setujui Pembayaran (Lunas)</button>
                        </form>

                        <form method="POST" action="{{ route('admin.orders.verify-payment', $order) }}" class="space-y-2">
                            @csrf
                            <input type="hidden" name="decision" value="reject">
                            <input type="text" name="rejection_reason" required placeholder="Alasan penolakan bukti bayar..." class="form-input text-xs">
                            <button type="submit" class="btn-danger w-full !py-2 text-xs">Tolak Bukti Pembayaran</button>
                        </form>
                    </div>
                @endif
            @endif
        </div>

        <!-- Pengiriman & Input Nomor Resi -->
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Pengiriman & Nomor Resi</h2>
            @if($order->shipment)
                <p class="mt-1 text-xs text-slate-500">Kurir: <span class="font-semibold text-slate-800">{{ $order->shipment->shippingMethod?->full_service_name }}</span></p>
                <form method="POST" action="{{ route('admin.orders.shipment', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="form-label text-xs">Nomor Resi Pengiriman</label>
                        <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->shipment->tracking_number) }}" required class="form-input" placeholder="Contoh: JNE8829102931">
                    </div>
                    <div>
                        <label class="form-label text-xs">Status Pengiriman</label>
                        <select name="shipment_status" class="form-input">
                            <option value="preparing" {{ $order->shipment->status === 'preparing' ? 'selected' : '' }}>Disiapkan</option>
                            <option value="shipped" {{ $order->shipment->status === 'shipped' ? 'selected' : '' }}>Dikirim ke Kurir</option>
                            <option value="in_transit" {{ $order->shipment->status === 'in_transit' ? 'selected' : '' }}>Dalam Perjalanan</option>
                            <option value="delivered" {{ $order->shipment->status === 'delivered' ? 'selected' : '' }}>Terkirim</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary w-full">Simpan Resi & Pengiriman</button>
                </form>
            @endif
        </div>

        <!-- Update Status Pesanan Manual -->
        @if(!in_array($order->order_status, ['completed', 'cancelled', 'failed']))
            <div class="card p-6">
                <h2 class="text-base font-bold text-slate-900">Perbarui Status Pesanan</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="form-label text-xs">Status Baru</label>
                        <select name="order_status" class="form-input">
                            @foreach(config('store.order_statuses') as $key => $label)
                                <option value="{{ $key }}" {{ $order->order_status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-xs">Catatan Riwayat Status</label>
                        <input type="text" name="notes" class="form-input" placeholder="Keterangan perubahan status...">
                    </div>
                    <div>
                        <label class="form-label text-xs">Catatan Internal Admin</label>
                        <textarea name="admin_notes" rows="2" class="form-input">{{ $order->admin_notes }}</textarea>
                    </div>
                    <button type="submit" class="btn-secondary w-full">Update Status Pesanan</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection