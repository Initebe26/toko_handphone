@extends('layouts.store')

@section('title', $product->name)

@section('content')
@php
    $imagesData = $product->images->map(fn ($img) => \App\Services\FileUploadService::getImageUrl($img->image_path))->values();
    if ($imagesData->isEmpty()) {
        $imagesData = collect([\App\Services\FileUploadService::getImageUrl(null)]);
    }

    $variantsData = $product->variants->map(fn ($v) => [
        'id' => $v->id,
        'sku' => $v->sku_variant,
        'color_name' => $v->color_name,
        'color_hex' => $v->color_hex ?: '#1e293b',
        'capacity' => $v->size_or_capacity,
        'final_price' => (float) $v->final_price,
        'stock' => (int) $v->stock,
    ])->values();
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
     x-data="{
         images: {{ Js::from($imagesData) }},
         activeImage: 0,
         variants: {{ Js::from($variantsData) }},
         selectedVariantId: {{ $variantsData->first()['id'] ?? 'null' }},
         quantity: 1,
         get currentVariant() {
             return this.variants.find(v => v.id === this.selectedVariantId) || this.variants[0] || null;
         },
         formatRupiah(num) {
             return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
         },
         selectVariant(id) {
             this.selectedVariantId = id;
             if (this.currentVariant && this.quantity > this.currentVariant.stock) {
                 this.quantity = Math.max(1, this.currentVariant.stock);
             }
         }
     }">

    <!-- Breadcrumb -->
    <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-blue-600">Katalog</a>
        <span>/</span>
        <a href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}" class="hover:text-blue-600">{{ $product->category?->name }}</a>
        <span>/</span>
        <span class="font-semibold text-slate-800">{{ $product->name }}</span>
    </nav>

    <div class="card p-6 lg:p-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Galeri Gambar (5 Kolom) -->
            <div class="lg:col-span-5">
                <div class="aspect-square overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                    <img :src="images[activeImage]" alt="{{ $product->name }}" class="h-full w-full object-cover">
                </div>

                <template x-if="images.length > 1">
                    <div class="mt-3 grid grid-cols-5 gap-2">
                        <template x-for="(img, idx) in images" :key="idx">
                            <button type="button" @click="activeImage = idx"
                                    :class="activeImage === idx ? 'ring-2 ring-blue-600 border-blue-600' : 'border-slate-200 opacity-75 hover:opacity-100'"
                                    class="aspect-square overflow-hidden rounded-lg border bg-white">
                                <img :src="img" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Informasi & Pemilih Varian (7 Kolom) -->
            <div class="flex flex-col justify-between lg:col-span-7">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-blue-700">
                            {{ $product->brand?->name }} • {{ $product->category?->name }}
                        </span>
                        <span class="text-xs text-slate-500">
                            SKU: <span class="font-mono font-semibold" x-text="currentVariant ? currentVariant.sku : '{{ $product->sku }}'"></span>
                        </span>
                    </div>

                    <h1 class="mt-3 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $product->name }}</h1>

                    @if($product->short_description)
                        <p class="mt-2 text-sm text-slate-600">{{ $product->short_description }}</p>
                    @endif

                    <!-- Rating & Ulasan Ringkas -->
                    <div class="mt-3 flex items-center gap-3 text-xs text-slate-500">
                        <span class="font-bold text-amber-500">★ {{ number_format($product->reviews->avg('rating') ?? 5, 1) }}</span>
                        <span>({{ $product->reviews->count() }} Ulasan)</span>
                        <span>•</span>
                        <span>Berat: {{ format_weight($product->weight_grams) }}</span>
                    </div>

                    <!-- Harga Dinamis Berdasarkan Varian -->
                    <div class="mt-5 rounded-xl bg-slate-50 p-4">
                        @if($product->isDiscountActive())
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-slate-400 line-through">{{ format_rupiah($product->base_price) }}</span>
                                <span class="rounded bg-rose-100 px-2 py-0.5 text-xs font-bold text-rose-700">Promo Aktif</span>
                            </div>
                        @endif
                        <p class="mt-1 text-3xl font-extrabold text-blue-600"
                           x-text="currentVariant ? formatRupiah(currentVariant.final_price) : '{{ format_rupiah($product->effective_price) }}'">
                        </p>
                    </div>

                    <!-- Pemilih Varian Warna & Kapasitas RAM/ROM -->
                    <div class="mt-6">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-bold text-slate-800">Pilih Varian (Warna & Kapasitas RAM/ROM):</label>
                            <span class="text-xs font-semibold"
                                  :class="currentVariant && currentVariant.stock > 0 ? 'text-emerald-600' : 'text-rose-600'"
                                  x-text="currentVariant ? (currentVariant.stock > 0 ? 'Stok tersedia: ' + currentVariant.stock + ' unit' : 'Stok Habis') : ''">
                            </span>
                        </div>

                        <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            <template x-for="variant in variants" :key="variant.id">
                                <button type="button"
                                        @click="selectVariant(variant.id)"
                                        :class="selectedVariantId === variant.id
                                            ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-600/20'
                                            : 'border-slate-200 bg-white hover:border-slate-300'"
                                        class="flex items-center justify-between rounded-xl border p-3 text-left transition">
                                    <div class="flex items-center gap-2.5">
                                        <span class="h-4 w-4 shrink-0 rounded-full border border-slate-300" :style="`background-color: ${variant.color_hex}`"></span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-900" x-text="`${variant.color_name} — ${variant.capacity}`"></p>
                                            <p class="text-[11px] text-slate-500" x-text="formatRupiah(variant.final_price)"></p>
                                        </div>
                                    </div>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold"
                                          :class="variant.stock > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                                          x-text="variant.stock > 0 ? variant.stock + ' unit' : 'Habis'">
                                    </span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Form Tambah ke Keranjang & Wishlist -->
                <div class="mt-8 border-t border-slate-200 pt-6">
                    @auth
                        <form method="POST" action="{{ route('cart.store') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="product_variant_id" :value="selectedVariantId">

                            <div class="flex items-center gap-4">
                                <label class="text-sm font-semibold text-slate-700">Jumlah:</label>
                                <div class="inline-flex items-center rounded-lg border border-slate-300 bg-white">
                                    <button type="button" @click="if(quantity > 1) quantity--" class="px-3 py-1.5 text-sm font-bold text-slate-600 hover:bg-slate-100">-</button>
                                    <input type="number" name="quantity" x-model="quantity" min="1" :max="currentVariant ? currentVariant.stock : 1" class="w-14 border-0 text-center text-sm font-bold focus:ring-0">
                                    <button type="button" @click="if(currentVariant && quantity < currentVariant.stock) quantity++" class="px-3 py-1.5 text-sm font-bold text-slate-600 hover:bg-slate-100">+</button>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <button type="submit"
                                        :disabled="!currentVariant || currentVariant.stock <= 0"
                                        class="btn-primary flex-1 !py-3 text-sm">
                                    + Tambah ke Keranjang
                                </button>

                                <button type="submit"
                                        name="buy_now"
                                        value="1"
                                        :disabled="!currentVariant || currentVariant.stock <= 0"
                                        class="btn-secondary flex-1 !border-blue-600 !py-3 text-sm !text-blue-600 hover:!bg-blue-50">
                                    Beli Langsung
                                </button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $isWishlisted ? 'text-rose-600' : 'text-slate-600 hover:text-rose-600' }}">
                                <span>{{ $isWishlisted ? '♥ Tersimpan di Wishlist' : '♡ Simpan ke Wishlist' }}</span>
                            </button>
                        </form>
                    @else
                        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm text-blue-900">
                            Silakan <a href="{{ route('login') }}" class="font-bold underline">Masuk ke Akun</a> atau <a href="{{ route('register') }}" class="font-bold underline">Daftar</a> untuk menambahkan handphone ini ke keranjang belanja.
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Spesifikasi & Ulasan Pembeli -->
    <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <h2 class="text-lg font-bold text-slate-900">Spesifikasi & Deskripsi Lengkap</h2>
            <div class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $product->description }}</div>
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-bold text-slate-900">Ulasan Pembeli ({{ $product->reviews->count() }})</h2>
            <div class="mt-4 space-y-4">
                @forelse($product->reviews as $review)
                    <div class="border-b border-slate-100 pb-3 last:border-0">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold text-slate-900">{{ $review->user?->name }}</p>
                            <span class="text-xs font-bold text-amber-500">{{ str_repeat('★', $review->rating) }}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600">{{ $review->comment ?: 'Produk sesuai deskripsi dan bergaransi resmi.' }}</p>
                        <p class="mt-1 text-[10px] text-slate-400">{{ $review->created_at->format('d M Y') }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada ulasan untuk produk ini.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Produk Terkait -->
    @if($relatedProducts->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-xl font-extrabold text-slate-900">Handphone Serupa Lainnya</h2>
            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection