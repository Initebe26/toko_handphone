<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - {{ config('store.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800" x-data="{ sidebarOpen: false }">

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="no-print fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="no-print fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-slate-300 transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex h-16 items-center justify-between border-b border-slate-800 px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-white">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 font-bold">HP</span>
                    <span class="font-bold tracking-tight">Admin Panel</span>
                </a>
                <button @click="sidebarOpen = false" class="text-slate-400 hover:text-white lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Katalog & Stok</p>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.products.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Produk Handphone
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Kategori
                </a>
                <a href="{{ route('admin.brands.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.brands.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Merek (Brand)
                </a>
                <a href="{{ route('admin.stocks.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.stocks.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Manajemen Stok
                </a>

                <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Transaksi</p>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.orders.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Pesanan & Pembayaran
                </a>
                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.customers.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Data Pelanggan
                </a>

                <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Pemasaran & Operasional</p>
                <a href="{{ route('admin.promotions.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.promotions.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Promo & Voucher
                </a>
                <a href="{{ route('admin.banners.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.banners.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Banner Toko
                </a>
                <a href="{{ route('admin.payment-methods.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.payment-methods.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Metode Pembayaran
                </a>
                <a href="{{ route('admin.shipping-methods.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.shipping-methods.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Jasa Pengiriman
                </a>

                <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Laporan & Sistem</p>
                <a href="{{ route('admin.reports.sales') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.reports.sales') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Laporan Penjualan
                </a>
                <a href="{{ route('admin.reports.stocks') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.reports.stocks') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Laporan Stok
                </a>
                <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.activity-logs.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Log Aktivitas
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    Pengaturan Toko
                </a>
            </nav>
        </aside>

        <!-- Content Area -->
        <div class="flex flex-1 flex-col overflow-x-hidden">
            <header class="no-print flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-bold text-slate-800">@yield('header_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" target="_blank" class="text-xs font-medium text-blue-600 hover:underline">Lihat Toko &rarr;</a>
                    <span class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-100">Logout</button>
                    </form>
                </div>
            </header>

            <main class="print-full-width flex-1 p-4 sm:p-6">
                @include('components.alert')
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>