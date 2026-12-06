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
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-4 py-6 sm:grid-cols-3 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-600">100%</div>
            <div>
                <p class="text-sm font-bold text-slate-900">Produk Original & Segel</p>
                <p class="text-xs text-slate-500">IMEI terdaftar resmi Kemenperin & garansi pabrik</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 font-bold text-emerald-600">24H</div>
            <div>
                <p class="text-sm font-bold text-slate-900">Pengiriman Cepat & Diasuransikan</p>
                <p class="text-xs text-slate-500">Packing kayu/bubble tebal ke seluruh Indonesia</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 font-bold text-amber-600">COD/TF</div>
            <div>
                <p class="text-sm font-bold text-slate-900">Pembayaran Aman & Transparan</p>
                <p class="text-xs text-slate-500">Transfer Bank, Virtual Account, & E-Wallet</p>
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