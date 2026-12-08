@extends('layouts.store')

@section('title', 'Pusat Penjualan Handphone Resmi & Bergaransi')

@section('content')
<!-- Hero Banner Utama (Auto-Slide) -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 text-white">
    <div id="hero-banner-carousel" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        @if($banners->isNotEmpty())
            <div class="grid grid-cols-1">
                @foreach($banners as $index => $hero)
                    <div data-hero-slide="{{ $index }}" class="col-start-1 row-start-1 grid grid-cols-1 items-center gap-10 lg:grid-cols-2 transition-all duration-700 ease-out {{ $loop->first ? 'opacity-100 translate-x-0 z-10' : 'opacity-0 translate-x-6 pointer-events-none z-0' }}">
                        <div>
                            <span class="inline-block rounded-full bg-blue-500/20 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-blue-300 ring-1 ring-blue-400/30">
                                Garansi Resmi Indonesia • Pengiriman Aman
                            </span>
                            @if($loop->first)
                                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl">
                                    {{ $hero->title }}
                                </h1>
                            @else
                                <h2 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-5xl">
                                    {{ $hero->title }}
                                </h2>
                            @endif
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
                @endforeach
            </div>

            @if($banners->count() > 1)
                <div class="mt-8 flex items-center justify-between border-t border-white/10 pt-5">
                    <div class="flex items-center gap-2">
                        @foreach($banners as $index => $hero)
                            <button type="button" data-hero-dot="{{ $index }}" aria-label="Slide {{ $index + 1 }}" class="h-2 rounded-full transition-all duration-300 {{ $loop->first ? 'w-8 bg-blue-400' : 'w-2 bg-white/30 hover:bg-white/60' }}"></button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="hero-prev" aria-label="Banner Sebelumnya" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white transition hover:border-blue-400/50 hover:bg-blue-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                        </button>
                        <button type="button" id="hero-next" aria-label="Banner Berikutnya" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white transition hover:border-blue-400/50 hover:bg-blue-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                        </button>
                    </div>
                </div>

                <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const container = document.getElementById("hero-banner-carousel");
                    if (!container) return;
                    const slides = Array.from(container.querySelectorAll("[data-hero-slide]"));
                    const dots = Array.from(container.querySelectorAll("[data-hero-dot]"));
                    const prevBtn = document.getElementById("hero-prev");
                    const nextBtn = document.getElementById("hero-next");
                    if (slides.length <= 1) return;

                    let current = 0;
                    let timer = null;

                    function goTo(index) {
                        const total = slides.length;
                        const next = (index + total) % total;
                        if (next === current) return;

                        slides[current].classList.remove("opacity-100", "translate-x-0", "z-10");
                        slides[current].classList.add("opacity-0", "-translate-x-6", "pointer-events-none", "z-0");

                        slides[next].classList.remove("opacity-0", "translate-x-6", "-translate-x-6", "pointer-events-none", "z-0");
                        slides[next].classList.add("opacity-100", "translate-x-0", "z-10");

                        dots.forEach((dot, i) => {
                            if (i === next) {
                                dot.classList.remove("w-2", "bg-white/30", "hover:bg-white/60");
                                dot.classList.add("w-8", "bg-blue-400");
                            } else {
                                dot.classList.remove("w-8", "bg-blue-400");
                                dot.classList.add("w-2", "bg-white/30", "hover:bg-white/60");
                            }
                        });

                        current = next;
                    }

                    function startAuto() {
                        stopAuto();
                        timer = setInterval(() => goTo(current + 1), 4500);
                    }

                    function stopAuto() {
                        if (timer) clearInterval(timer);
                    }

                    dots.forEach((dot, idx) => dot.addEventListener("click", () => { goTo(idx); startAuto(); }));
                    prevBtn?.addEventListener("click", () => { goTo(current - 1); startAuto(); });
                    nextBtn?.addEventListener("click", () => { goTo(current + 1); startAuto(); });

                    container.addEventListener("mouseenter", stopAuto);
                    container.addEventListener("mouseleave", startAuto);

                    let touchStartX = 0;
                    container.addEventListener("touchstart", (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
                    container.addEventListener("touchend", (e) => {
                        const diff = e.changedTouches[0].screenX - touchStartX;
                        if (Math.abs(diff) > 40) {
                            goTo(diff < 0 ? current + 1 : current - 1);
                            startAuto();
                        }
                    }, { passive: true });

                    startAuto();
                });
                </script>
            @endif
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
    <!-- Jelajahi Brands Resmi -->
    
<!-- Banner Promo Spesial 12.12 -->
<section id="promo-1212-banner" class="py-4 sm:py-6">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-blue-900 to-blue-700 p-6 shadow-xl shadow-blue-950/15 sm:p-10 lg:p-12">
            <!-- Dekorasi Cahaya Latar -->
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-sky-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 left-1/3 h-64 w-64 rounded-full bg-blue-500/20 blur-3xl"></div>

            <div class="relative z-10 flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <!-- Konten Kiri -->
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-sky-300/30 bg-white/10 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-sky-200 backdrop-blur-sm">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-sky-400"></span>
                        Mega Sale 12.12 • 12 Desember 2026
                    </div>

                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">
                        Harbolnas 12.12 Spesial Smartphone Impian!
                    </h2>

                    <p class="mt-2.5 text-sm leading-relaxed text-blue-100/90 sm:text-base">
                        Nikmati potongan harga hingga <span class="font-bold text-white">Rp 1.500.000</span> + <span class="font-bold text-white">Gratis Ongkir Berasuransi</span> untuk seluruh smartphone resmi bergaransi di KKPhone.
                    </p>

                    <!-- Kode Voucher & Tombol Belanja -->
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-blue-900 shadow-lg shadow-slate-950/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-sky-50">
                            <span>Belanja Promo 12.12</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>

                        <button type="button" onclick="navigator.clipboard.writeText('KKPHONE1212'); this.querySelector('.copy-label').textContent='Tersalin!'; setTimeout(() => this.querySelector('.copy-label').textContent='Salin Kode', 2000);" class="group inline-flex items-center gap-3 rounded-xl border border-dashed border-sky-300/60 bg-white/10 px-4 py-2.5 text-left text-white backdrop-blur-sm transition hover:bg-white/15">
                            <div>
                                <span class="block text-[10px] font-medium uppercase tracking-wider text-sky-200">Kode Voucher</span>
                                <span class="font-mono text-sm font-extrabold tracking-widest text-white">KKPHONE1212</span>
                            </div>
                            <span class="copy-label rounded-lg bg-sky-400/20 px-2.5 py-1 text-[11px] font-bold text-sky-200 transition group-hover:bg-sky-400 group-hover:text-slate-950">Salin Kode</span>
                        </button>
                    </div>
                </div>

                <!-- Countdown Timer Kanan -->
                <div class="shrink-0 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-md sm:p-6">
                    <p class="text-center text-xs font-semibold uppercase tracking-widest text-sky-200">Berakhir Dalam</p>
                    <div class="mt-3 grid grid-cols-4 gap-2.5 text-center sm:gap-3">
                        <div class="min-w-[60px] rounded-xl bg-slate-950/40 px-3 py-2.5 ring-1 ring-white/10">
                            <span id="cd-days" class="block text-xl font-extrabold text-white sm:text-2xl">04</span>
                            <span class="mt-0.5 block text-[10px] font-medium uppercase text-slate-300">Hari</span>
                        </div>
                        <div class="min-w-[60px] rounded-xl bg-slate-950/40 px-3 py-2.5 ring-1 ring-white/10">
                            <span id="cd-hours" class="block text-xl font-extrabold text-white sm:text-2xl">00</span>
                            <span class="mt-0.5 block text-[10px] font-medium uppercase text-slate-300">Jam</span>
                        </div>
                        <div class="min-w-[60px] rounded-xl bg-slate-950/40 px-3 py-2.5 ring-1 ring-white/10">
                            <span id="cd-mins" class="block text-xl font-extrabold text-white sm:text-2xl">00</span>
                            <span class="mt-0.5 block text-[10px] font-medium uppercase text-slate-300">Menit</span>
                        </div>
                        <div class="min-w-[60px] rounded-xl bg-slate-950/40 px-3 py-2.5 ring-1 ring-white/10">
                            <span id="cd-secs" class="block text-xl font-extrabold text-sky-300 sm:text-2xl">00</span>
                            <span class="mt-0.5 block text-[10px] font-medium uppercase text-slate-300">Detik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const target = new Date("2026-12-12T23:59:59+07:00").getTime();
    function updateCountdown() {
        const now = Date.now();
        const diff = Math.max(0, target - now);
        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const m = Math.floor((diff / (1000 * 60)) % 60);
        const s = Math.floor((diff / 1000) % 60);
        const elD = document.getElementById("cd-days");
        if (!elD) return;
        elD.textContent = String(d).padStart(2, "0");
        document.getElementById("cd-hours").textContent = String(h).padStart(2, "0");
        document.getElementById("cd-mins").textContent = String(m).padStart(2, "0");
        document.getElementById("cd-secs").textContent = String(s).padStart(2, "0");
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
})();
</script>

@if($brands->isNotEmpty())
        <section class="relative py-10 sm:py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-blue-600 ring-1 ring-inset ring-blue-600/15">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                    Official Partner
                </span>
                <h2 class="mt-2.5 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Brands Smartphone Pilihan</h2>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">Jelajahi koleksi smartphone resmi dari berbagai brand ternama</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="group inline-flex items-center gap-1.5 self-start rounded-full border border-slate-200/90 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition-all duration-300 hover:border-blue-200 hover:bg-blue-50/60 hover:text-blue-600 sm:self-auto">
                <span>Lihat Semua Brands</span>
                <svg class="h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3.5 sm:grid-cols-3 sm:gap-4 md:grid-cols-4 lg:grid-cols-6">
            @foreach($brands as $brand)
                <a href="{{ route('catalog.index', ['brand' => $brand->slug]) }}" class="group relative flex flex-col items-center overflow-hidden rounded-2xl border border-slate-200/80 bg-white/95 p-5 text-center shadow-sm shadow-slate-900/[0.03] transition-all duration-300 ease-out hover:-translate-y-1.5 hover:border-blue-300/90 hover:bg-gradient-to-b hover:from-white hover:to-blue-50/40 hover:shadow-xl hover:shadow-blue-950/[0.08]">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50/90 ring-1 ring-slate-200/70 transition-all duration-300 group-hover:scale-105 group-hover:bg-blue-50/80 group-hover:ring-blue-200">
                        @if($brand->logo)
                            <img src="{{ \App\Services\FileUploadService::getImageUrl($brand->logo) }}" alt="{{ $brand->name }}" class="h-9 w-9 object-contain transition-transform duration-300 group-hover:scale-105">
                        @else
                            <span class="bg-gradient-to-br from-blue-600 to-sky-500 bg-clip-text text-base font-extrabold tracking-tight text-transparent">
                                {{ strtoupper(mb_substr($brand->name, 0, 2)) }}
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-3.5 line-clamp-1 text-sm font-bold text-slate-800 transition-colors duration-300 group-hover:text-blue-600">
                        {{ $brand->name }}
                    </h3>

                    @if(isset($brand->products_count))
                        <span class="mt-1.5 inline-flex items-center rounded-full bg-slate-100/90 px-2.5 py-0.5 text-[11px] font-medium text-slate-500 transition-colors duration-300 group-hover:bg-blue-100/70 group-hover:text-blue-700">
                            {{ $brand->products_count }} Produk
                        </span>
                    @else
                        <span class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-medium text-slate-400 transition-colors duration-300 group-hover:text-blue-600">
                            <span>Lihat koleksi</span>
                            <span class="transition-transform duration-300 group-hover:translate-x-0.5">&rarr;</span>
                        </span>
                    @endif

                    <span class="absolute inset-x-6 bottom-0 h-0.5 scale-x-0 rounded-full bg-gradient-to-r from-blue-600 to-sky-400 transition-transform duration-300 group-hover:scale-x-100"></span>
                </a>
            @endforeach
        </div>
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