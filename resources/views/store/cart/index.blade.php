@extends('layouts.store')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Belanja</h1>

    @if($items->isEmpty())
        <div class="card mt-6 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Keranjang belanja Anda masih kosong</p>
            <p class="mt-1 text-sm text-slate-500">Yuk temukan smartphone impian Anda di katalog kami.</p>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-5">Mulai Belanja</a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Daftar Item Keranjang -->
            <div class="space-y-4 lg:col-span-2">
                @foreach($items as $item)
                    @php
                        $variant = $item->variant;
                        $product = $variant?->product;
                        $imgUrl = \App\Services\FileUploadService::getImageUrl($product?->primaryImage?->image_path);
                    @endphp
                    @if($variant && $product)
                        <div class="card flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-4">
                                <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="h-20 w-20 rounded-xl border border-slate-200 object-cover">
                                <div>
                                    <a href="{{ route('catalog.show', $product) }}" class="font-bold text-slate-900 hover:text-blue-600">
                                        {{ $product->name }}
                                    </a>
                                    <p class="text-xs text-slate-500">Varian: <span class="font-semibold text-slate-700">{{ $variant->full_variant_name }}</span></p>
                                    <p class="mt-1 text-sm font-extrabold text-blue-600">{{ format_rupiah($variant->final_price) }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                <!-- Form Update Qty -->
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $variant->stock }}" class="form-input !w-20 !py-1.5 text-center text-sm">
                                    <button type="submit" class="btn-secondary !py-1.5 !px-3 text-xs">Update</button>
                                </form>

                                <!-- Form Hapus Item -->
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Ringkasan Belanja -->
            <div class="card h-fit p-6">
                <h2 class="text-base font-bold text-slate-900">Ringkasan Belanja</h2>
                <div class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Unit</span>
                        <span class="font-semibold">{{ $total_items }} unit</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Estimasi Berat Paket</span>
                        <span class="font-semibold">{{ format_weight($total_weight_grams) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-3 text-base font-extrabold text-slate-900">
                        <span>Subtotal</span>
                        <span>{{ format_rupiah($subtotal) }}</span>
                    </div>
                </div>
                <p class="mt-2 text-xs text-slate-500">Ongkos kirim dan kode promo dapat dipilih pada halaman Checkout.</p>

                <a href="{{ route('checkout.index') }}" class="btn-primary mt-5 w-full">
                    Lanjut ke Checkout ({{ $total_items }})
                </a>
                <a href="{{ route('catalog.index') }}" class="btn-secondary mt-2.5 w-full">
                    Tambah Produk Lain
                </a>
            </div>
        </div>
    @endif
</div>
@endsection