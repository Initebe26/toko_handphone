<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('store.name')) - Toko Handphone Resmi & Terpercaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800" x-data="{ mobileMenuOpen: false }">

    <!-- Top Info Bar -->
    <div class="no-print bg-slate-900 px-4 py-2 text-xs text-slate-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between">
            <p class="truncate">Garansi Resmi 100% Original • Pengiriman Aman Berasuransi ke Seluruh Indonesia</p>
            <div class="hidden items-center gap-4 sm:flex">
                <a href="{{ route('contact') }}" class="hover:text-white">Hubungi Kami</a>
                <span>|</span>
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-white">Lacak Pesanan</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-white">Masuk</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Sticky Navbar -->
    <header class="no-print sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <!-- Brand & Mobile Hamburger -->
            <div class="flex items-center gap-3">
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka Menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 font-bold text-white shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900">{{ config('store.name') }}</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 lg:flex">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'font-semibold text-emerald-600' : 'hover:text-emerald-600' }}">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'font-semibold text-emerald-600' : 'hover:text-emerald-600' }}">Katalog HP</a>
                <a href="{{ route('catalog.index', ['sort' => 'discount']) }}" class="hover:text-emerald-600">Promo Spesial</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'font-semibold text-emerald-600' : 'hover:text-emerald-600' }}">Kontak</a>
            </nav>

            <!-- Search Bar (Desktop) -->
            <form action="{{ route('catalog.index') }}" method="GET" class="hidden max-w-md flex-1 md:block">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari iPhone, Samsung, Xiaomi, RAM 12GB..." class="w-full rounded-full border-slate-300 bg-slate-100 py-2 pl-4 pr-10 text-sm focus:border-emerald-500 focus:bg-white focus:ring-blue-500">
                    <button type="submit" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 hover:text-emerald-600" aria-label="Cari">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Action Icons -->
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('wishlist.index') }}" class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100 hover:text-rose-600" title="Wishlist">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </a>
                    @endif
                @endauth

                <a href="{{ route('cart.index') }}" class="relative rounded-lg p-2 text-slate-600 hover:bg-slate-100 hover:text-emerald-600" title="Keranjang Belanja">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    @php
                        $cartBadgeCount = $globalCartCount ?? 0;
                    @endphp
                    @if($cartBadgeCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-[20px] items-center justify-center rounded-full bg-emerald-600 px-1 text-[11px] font-bold text-white">
                            {{ $cartBadgeCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" type="button" class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                            <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-52 origin-top-right rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg">
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-semibold text-emerald-600 hover:bg-slate-50">Dashboard Admin</a>
                            @else
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Pesanan Saya</a>
                                <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Wishlist</a>
                                <a href="{{ route('account.profile') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Profil & Keamanan</a>
                                <a href="{{ route('account.addresses.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Alamat Pengiriman</a>
                            @endif
                            <div class="my-1 border-t border-slate-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary !py-1.5 !px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary hidden !py-1.5 !px-3 sm:inline-flex">Daftar</a>
                @endauth
            </div>
        </div>

        <!-- Mobile Search & Drawer -->
        <div x-show="mobileMenuOpen" x-cloak class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
            <form action="{{ route('catalog.index') }}" method="GET" class="mb-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari handphone impianmu..." class="form-input">
            </form>
            <nav class="flex flex-col space-y-2 text-sm font-medium">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Katalog Handphone</a>
                <a href="{{ route('catalog.index', ['sort' => 'discount']) }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Promo Spesial</a>
                <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Hubungi Kami</a>
            </nav>
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
        @include('components.alert')
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="no-print mt-16 border-t border-slate-200 bg-slate-900 text-slate-300">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div>
                <h3 class="text-base font-bold text-white">{{ config('store.name') }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-400">
                    Pusat penjualan smartphone resmi dengan garansi pabrik, pilihan kapasitas RAM/ROM lengkap, dan pengiriman cepat ke seluruh Indonesia.
                </p>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white">Belanja</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-white">Semua Handphone</a></li>
                    <li><a href="{{ route('catalog.index', ['featured' => 1]) }}" class="hover:text-white">Produk Unggulan</a></li>
                    <li><a href="{{ route('catalog.index', ['sort' => 'discount']) }}" class="hover:text-white">Promo & Diskon</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white">Layanan Pelanggan</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Bantuan & Kontak Toko</a></li>
                    @auth
                        <li><a href="{{ route('orders.index') }}" class="hover:text-white">Riwayat Pesanan</a></li>
                        <li><a href="{{ route('account.addresses.index') }}" class="hover:text-white">Kelola Alamat</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-white">Jaminan Keamanan</h4>
                <p class="mt-3 text-sm text-slate-400">
                    Transaksi terverifikasi, IMEI terdaftar resmi Kemenperin, dan dukungan layanan purna jual terpercaya.
                </p>
            </div>
        </div>
        <div class="border-t border-slate-800 py-5 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ config('store.name') }}. Hak Cipta Dilindungi Undang-Undang.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>