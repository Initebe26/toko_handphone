@extends('layouts.store')

@section('title', 'Checkout Pesanan')

@section('content')
@php
    $weightKg = max(1, (int) ceil($total_weight_grams / 1000));
    $shippingOptions = $shippingMethods->map(function ($s) use ($weightKg) {
        return [
            'id' => $s->id,
            'cost' => (float) ($s->cost_per_kg * $weightKg),
        ];
    })->values();
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
     x-data="{
         subtotal: {{ (float) $subtotal }},
         shippingOptions: {{ Js::from($shippingOptions) }},
         selectedShippingId: {{ old('shipping_method_id', $shippingMethods->first()?->id ?? 'null') }},
         get shippingCost() {
             const found = this.shippingOptions.find(s => s.id == this.selectedShippingId);
             return found ? found.cost : 0;
         },
         formatRupiah(num) {
             return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
         }
     }">

    <h1 class="text-2xl font-extrabold text-slate-900">Checkout Pengiriman & Pembayaran</h1>

    @if($addresses->isEmpty())
        <div class="card mt-6 p-8 text-center">
            <p class="text-base font-bold text-slate-900">Anda belum memiliki alamat pengiriman</p>
            <p class="mt-1 text-sm text-slate-500">Tambahkan alamat tujuan terlebih dahulu sebelum melanjutkan checkout.</p>
            <a href="{{ route('account.addresses.index') }}" class="btn-primary mt-4">+ Tambah Alamat Pengiriman</a>
        </div>
    @else
        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
            @csrf

            <!-- Kolom Kiri: Alamat, Kurir, & Metode Pembayaran -->
            <div class="space-y-6 lg:col-span-2">
                <!-- 1. Alamat Pengiriman -->
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900">1. Alamat Tujuan Pengiriman</h2>
                        <a href="{{ route('account.addresses.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">+ Kelola Alamat</a>
                    </div>
                    <div class="mt-4 space-y-3">
                        @foreach($addresses as $address)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-blue-400">
                                <input type="radio" name="address_id" value="{{ $address->id }}"
                                       {{ old('address_id', $addresses->firstWhere('is_default', true)?->id ?? $addresses->first()->id) == $address->id ? 'checked' : '' }}
                                       class="mt-1 text-blue-600 focus:ring-blue-500">
                                <div class="text-sm">
                                    <p class="font-bold text-slate-900">
                                        {{ $address->label }} — {{ $address->recipient_name }} ({{ $address->phone }})
                                        @if($address->is_default)
                                            <span class="ml-1.5 rounded bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-700">Utama</span>
                                        @endif
                                    </p>
                                    <p class="mt-1 text-xs text-slate-600">{{ $address->formatted_address }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Jasa Pengiriman -->
                <div class="card p-6">
                    <h2 class="text-base font-bold text-slate-900">2. Pilih Kurir Pengiriman (Berat Paket: {{ format_weight($total_weight_grams) }})</h2>
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach($shippingMethods as $ship)
                            @php
                                $cost = $ship->calculateCost($total_weight_grams);
                            @endphp
                            <label class="flex cursor-pointer items-center justify-between rounded-xl border border-slate-200 p-4 transition hover:border-blue-400">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="shipping_method_id" value="{{ $ship->id }}"
                                           x-model="selectedShippingId"
                                           class="mt-1 text-blue-600 focus:ring-blue-500">
                                    <div>
                                        <p class="text-sm font-bold text-slate-900">{{ $ship->full_service_name }}</p>
                                        <p class="text-xs text-slate-500">Estimasi {{ $ship->estimated_days }}</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-900">{{ format_rupiah($cost) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Metode Pembayaran -->
                <div class="card p-6">
                    <h2 class="text-base font-bold text-slate-900">3. Metode Pembayaran</h2>
                    <div class="mt-4 space-y-3">
                        @foreach($paymentMethods as $pm)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-blue-400">
                                <input type="radio" name="payment_method_id" value="{{ $pm->id }}"
                                       {{ old('payment_method_id', $paymentMethods->first()?->id) == $pm->id ? 'checked' : '' }}
                                       class="mt-1 text-blue-600 focus:ring-blue-500">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $pm->name }}</p>
                                    @if($pm->account_number)
                                        <p class="text-xs text-slate-600">No. Rekening/Akun: <span class="font-mono font-semibold">{{ $pm->account_number }}</span> ({{ $pm->account_holder }})</p>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 4. Kode Promo & Catatan -->
                <div class="card p-6">
                    <h2 class="text-base font-bold text-slate-900">4. Kode Voucher & Catatan Pesanan</h2>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="form-label text-xs">Kode Promo / Voucher (Opsional)</label>
                            <input type="text" name="promo_code" value="{{ old('promo_code') }}" placeholder="Contoh: GADGETBARU" class="form-input uppercase">
                        </div>
                        <div>
                            <label class="form-label text-xs">Catatan untuk Penjual (Opsional)</label>
                            <input type="text" name="customer_notes" value="{{ old('customer_notes') }}" placeholder="Contoh: Tolong packing bubble wrap ekstra" class="form-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan -->
            <div class="card h-fit p-6">
                <h2 class="text-base font-bold text-slate-900">Ringkasan Pesanan ({{ $total_items }} Unit)</h2>
                <div class="mt-4 divide-y divide-slate-100 text-xs">
                    @foreach($items as $item)
                        @php
                            $itemTotal = ($item->variant?->final_price ?? 0) * $item->quantity;
                        @endphp
                        <div class="flex justify-between py-2.5">
                            <div class="pr-3">
                                <p class="font-bold text-slate-900">{{ $item->variant?->product?->name }}</p>
                                <p class="text-slate-500">{{ $item->variant?->full_variant_name }} ({{ $item->quantity }}x)</p>
                            </div>
                            <span class="font-semibold text-slate-800">{{ format_rupiah($itemTotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 space-y-2 border-t border-slate-200 pt-4 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal Produk</span>
                        <span x-text="formatRupiah(subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Ongkos Kirim</span>
                        <span x-text="formatRupiah(shippingCost)"></span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-extrabold text-slate-900">
                        <span>Estimasi Total</span>
                        <span class="text-blue-600" x-text="formatRupiah(subtotal + shippingCost)"></span>
                    </div>
                </div>

                <button type="submit" class="btn-primary mt-6 w-full !py-3">
                    Buat Pesanan Sekarang
                </button>
            </div>
        </form>
    @endif
</div>
@endsection