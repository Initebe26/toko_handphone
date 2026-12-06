@extends('layouts.store')

@section('title', 'Pusat Penjualan Handphone Resmi & Bergaransi')

@section('content')
<!-- Hero Banner Utama dengan Glassmorphism & Interactive Slider -->
<section class="relative overflow-hidden bg-slate-900 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #172554 55%, #0f172a 100%);" id="hero-section">
    <!-- Efek Glow Latar Belakang -->
    <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-blue-600/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 right-0 h-96 w-96 rounded-full bg-indigo-500/25 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        @if($banners->isNotEmpty())
            <div class="relative">
                @foreach($banners as $index => $banner)
                    <div class="hero-slide {{ $index === 0 ? 'grid' : 'hidden' }} grid-cols-1 items-center gap-10 lg:grid-cols-12" data-slide="{{ $index }}">
                        <!-- Kolom Teks & Glass CTA -->
                        <div class="lg:col-span-7">
                            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-blue-200 backdrop-blur-md">
                                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                                Garansi Resmi Indonesia • Pengiriman Diasuransikan
                            </div>

                            <h1 class="mt-5 bg-gradient-to-r from-white via-blue-100 to-blue-300 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent sm:text-5xl sm:leading-tight">
                                {{ $banner->title }}
                            </h1>

                            @if($banner->subtitle)
                                <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                                    {{ $banner->subtitle }}
                                </p>
                            @endif

                            <!-- Tombol CTA Utama -->
                            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                                <a href="{{ $banner->link_url ?: route('catalog.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/30 transition hover:-translate-y-0.5 hover:from-blue-500 hover:to-indigo-500">
                                    Belanja Sekarang
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                </a>
                                <a href="{{ route('catalog.index', ['sort' => 'popular']) }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-md transition hover:bg-white/20">
                                    Lihat HP Terpopuler
                                </a>
                            </div>

                            <!-- Kartu Statistik Glassmorphism -->
                            <div class="mt-9 grid max-w-lg grid-cols-3 gap-3 rounded-2xl border border-white/15 bg-white/5 p-4 backdrop-blur-md">
                                <div>
                                    <p class="text-lg font-extrabold text-white">100%</p>
                                    <p class="text-[11px] text-slate-300">IMEI Terdaftar</p>
                                </div>
                                <div class="border-x border-white/10 px-3">
                                    <p class="text-lg font-extrabold text-emerald-400">24 Jam</p>
                                    <p class="text-[11px] text-slate-300">Proses Kirim Cepat</p>
                                </div>
                                <div>
                                    <p class="text-lg font-extrabold text-blue-300">Resmi</p>
                                    <p class="text-[11px] text-slate-300">Garansi Pabrik</p>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Gambar Hero dengan Bingkai Glassmorphism -->
                        <div class="lg:col-span-5">
                            <div class="relative rounded-3xl border border-white/20 bg-white/10 p-3 shadow-2xl backdrop-blur-xl">
                                <div class="overflow-hidden rounded-2xl">
                                    <img src="{{ \App\Services\FileUploadService::getImageUrl($banner->image_path) }}" alt="{{ $banner->title }}" class="h-72 w-full object-cover transition duration-700 hover:scale-105 sm:h-96">
                                </div>
                                <!-- Floating Glass Tag -->
                                <div class="absolute -bottom-4 left-6 right-6 flex items-center justify-between rounded-2xl border border-white/20 bg-slate-900/80 px-4 py-3 shadow-xl backdrop-blur-md">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Promo Spesial</p>
                                        <p class="text-xs font-bold text-white">Gunakan kode <span class="rounded bg-blue-600/40 px-1.5 py-0.5 font-mono text-blue-200">GADGETBARU</span></p>
                                    </div>
                                    <a href="{{ route('catalog.index') }}" class="rounded-lg bg-white/15 px-3 py-1.5 text-xs font-bold text-white hover:bg-white/25">Klaim &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Navigasi Indikator Slider jika banner > 1 -->
                @if($banners->count() > 1)
                    <div class="mt-10 flex items-center gap-2">
                        @foreach($banners as $index => $banner)
                            <button type="button" onclick="showHeroSlide({{ $index }})" class="hero-dot h-2.5 rounded-full transition-all {{ $index === 0 ? 'w-8 bg-blue-500' : 'w-2.5 bg-white/30 hover:bg-white/50' }}" aria-label="Slide {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                    <script>
                        let currentHero = 0;
                        const totalHero = {{ $banners->count() }};
                        function showHeroSlide(idx) {
                            currentHero = idx;
                            document.querySelectorAll('.hero-slide').forEach((el, i) => {
                                el.classList.toggle('hidden', i !== idx);
                                el.classList.toggle('grid', i === idx);
                            });
                            document.querySelectorAll('.hero-dot').forEach((dot, i) => {
                                dot.className = i === idx
                                    ? 'hero-dot h-2.5 w-8 rounded-full bg-blue-500 transition-all'
                                    : 'hero-dot h-2.5 w-2.5 rounded-full bg-white/30 hover:bg-white/50 transition-all';
                            });
                        }
                        setInterval(() => showHeroSlide((currentHero + 1) % totalHero), 6000);
                    </script>
                @endif
            </div>
        @else
            <div class="max-w-2xl rounded-3xl border border-white/15 bg-white/5 p-8 backdrop-blur-lg">
                <span class="inline-block rounded-full bg-blue-500/20 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-300">
                    Garansi Resmi & Terpercaya
                </span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl">
                    Upgrade Smartphone Impian Anda di {{ config('store.name', 'GadgetStore ID') }}
                </h1>
                <p class="mt-4 text-base text-slate-300 sm:text-lg">
                    Pilihan lengkap smartphone flagship, gaming, hingga entry-level dengan stok varian warna dan kapasitas RAM/ROM akurat.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('catalog.index') }}" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-3 text-base font-bold text-white shadow-lg">Jelajahi Katalog HP</a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Keunggulan Layanan Toko -->
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-4 py-6 sm:grid-cols-3 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3.5 rounded-2xl p-2 transition hover:bg-slate-50">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xs font-extrabold text-blue-600">100%</div>
            <div>
                <p class="text-sm font-bold text-slate-900">Produk Original & Segel</p>
                <p class="text-xs text-slate-500">IMEI terdaftar resmi Kemenperin & garansi pabrik</p>
            </div>
        </div>
        <div class="flex items-center gap-3.5 rounded-2xl p-2 transition hover:bg-slate-50">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-600">24H</div>
            <div>
                <p class="text-sm font-bold text-slate-900">Pengiriman Cepat & Diasuransikan</p>
                <p class="text-xs text-slate-500">Packing kayu/bubble tebal ke seluruh Indonesia</p>
            </div>
        </div>
        <div class="flex items-center gap-3.5 rounded-2xl p-2 transition hover:bg-slate-50">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-xs font-extrabold text-amber-600">AMAN</div>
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
                    <a href="{{ route('catalog.index', ['brand' => $brand->slug]) }}" class="group flex flex-col items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-4 text-center shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-blue-400 hover:shadow-lg">
                        @if($brand->logo)
                            <img src="{{ \App\Services\FileUploadService::getImageUrl($brand->logo) }}" alt="{{ $brand->name }}" class="h-10 w-10 object-contain transition group-hover:scale-110">
                        @else
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-sm font-extrabold text-slate-700 transition group-hover:bg-blue-600 group-hover:text-white">
                                {{ strtoupper(substr($brand->name, 0, 2)) }}
                            </span>
                        @endif
                        <p class="mt-2.5 text-sm font-bold text-slate-900 group-hover:text-blue-600">{{ $brand->name }}</p>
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
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-500 hover:bg-blue-600 hover:text-white">
                        {{ $category->name }} <span class="ml-1 text-xs opacity-75">({{ $category->products_count }})</span>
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
