@extends('layouts.store')

@section('title', 'Pusat Penjualan Handphone Resmi & Bergaransi')

@section('content')
<!-- Hero Banner Utama -->
<section class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 text-white">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        @if($banners->isNotEmpty())
            @php $hero = $banners->first(); @endphp
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
                <div>
                    <span class="inline-block rounded-full bg-blue-500/20 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-300 ring-1 ring-blue-400/30">
                        Garansi Resmi Indonesia • Pengiriman Aman
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl">
                        {{ $hero->title }}
                    </h1>
                    @if($hero->subtitle)
                        <p class="mt-4 text-base text-slate-300 sm:text-lg">
                            {{ $hero->subtitle }}
                        </p>
                    @endif
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ $hero->link_url ?: route('catalog.index') }}" class="btn-primary !px-6 !py-3 text-base">
                            Belanja Sekarang
                        </a>
                        <a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="btn-secondary !border-slate-600 !bg-slate-800/70 !px-6 !py-3 text-base !text-white hover:!bg-slate-800">
                            Lihat HP Terpopuler
                        </a>
                    </div>
                </div>
                <div class="overflow-hidden rounded-2xl border border-white/10 shadow-2xl">
                    <img src="{{ \App\Services\FileUploadService::getImageUrl($hero->image_path) }}" alt="{{ $hero->title }}" class="h-72 w-full object-cover sm:h-96">
                </div>
            </div>
        @else
            <div class="max-w-2xl">
                <span class="inline-block rounded-full bg-blue-500/20 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-300">
                    Garansi Resmi & Terpercaya
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl">
                    Upgrade Smartphone Impian Anda di {{ config('store.name') }}
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Pilihan lengkap smartphone flagship, gaming, hingga entry-level dengan stok varian warna dan kapasitas RAM/ROM akurat.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('catalog.index') }}" class="btn-primary !px-6 !py-3 text-base">Jelajahi Katalog HP</a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Keunggulan Layanan Toko -->
<section class="relative z-10 -mt-6 pb-4">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="group flex items-start gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-lg shadow-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-950/10">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 text-white shadow-md shadow-blue-600/20 transition-transform duration-300 group-hover:scale-105">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-extrabold text-slate-900">Produk Original &amp; Segel</h3>
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold text-blue-700">100% Resmi</span>
                    </div>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">IMEI terdaftar resmi Kemenperin &amp; garansi pabrik</p>
                </div>
            </div>

            <div class="group flex items-start gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-lg shadow-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-950/10">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 to-blue-600 text-white shadow-md shadow-sky-500/20 transition-transform duration-300 group-hover:scale-105">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-extrabold text-slate-900">Pengiriman Cepat</h3>
                        <span class="rounded-full bg-sky-50 px-2.5 py-0.5 text-[10px] font-bold text-sky-700">Diasuransikan</span>
                    </div>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Packing kayu &amp; bubble tebal ke seluruh Indonesia</p>
                </div>
            </div>

            <div class="group flex items-start gap-4 rounded-2xl border border-slate-200/90 bg-white p-5 shadow-lg shadow-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-950/10">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 text-white shadow-md shadow-slate-900/15 transition-transform duration-300 group-hover:scale-105">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-extrabold text-slate-900">Pembayaran Aman</h3>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-700">COD &amp; Transfer</span>
                    </div>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">Transfer Bank, Virtual Account, E-Wallet, &amp; COD</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="mx-auto max-w-7xl space-y-14 px-4 py-12 sm:px-6 lg:px-8">
    <!-- Jelajahi Merek Resmi -->
    @if($brands->isNotEmpty())
        <section>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Merek Smartphone Resmi</h2>
                    <p class="text-xs text-slate-500">Pilih berdasarkan brand favorit Anda</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">Semua Merek &rarr;</a>
            </div>
            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-6">
                @foreach($brands as $brand)
                    <a href="{{ route('catalog.index', ['brand' => $brand->slug]) }}" class="card flex flex-col items-center justify-center p-4 text-center transition hover:border-blue-400 hover:shadow-md">
                        @if($brand->logo)
                            <img src="{{ \App\Services\FileUploadService::getImageUrl($brand->logo) }}" alt="{{ $brand->name }}" class="h-10 w-10 object-contain">
                        @else
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-sm font-extrabold text-slate-700">
                                {{ strtoupper(substr($brand->name, 0, 2)) }}
                            </span>
                        @endif
                        <p class="mt-2.5 text-sm font-bold text-slate-900">{{ $brand->name }}</p>
                        <p class="text-[11px] text-slate-500">{{ $brand->products_count }} model</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Filter Kategori -->
    @if($categories->isNotEmpty())
        <section>
            <h2 class="text-xl font-extrabold text-slate-900">Kategori Handphone</h2>
            <div class="mt-4 flex flex-wrap gap-2.5">
                @foreach($categories as $category)
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-blue-500 hover:bg-blue-50 hover:text-blue-700">
                        {{ $category->name }} <span class="ml-1 text-xs text-slate-400">({{ $category->products_count }})</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Handphone Unggulan -->
    @if($featuredProducts->isNotEmpty())
        <section>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Smartphone Unggulan Pilihan</h2>
                    <p class="text-xs text-slate-500">Rekomendasi performa dan kamera terbaik bulan ini</p>
                </div>
                <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">Lihat Katalog &rarr;</a>
            </div>
            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    <!-- Rilisan Terbaru -->
    <section>
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Handphone Terbaru</h2>
                <p class="text-xs text-slate-500">Unit terbaru yang baru saja tiba di gudang kami</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">Semua Produk &rarr;</a>
        </div>
        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($latestProducts as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="card col-span-full p-10 text-center text-sm text-slate-500">
                    Belum ada produk handphone tersedia di katalog saat ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection