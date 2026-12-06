@extends('layouts.store')

@section('title', 'Katalog Handphone')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Katalog Handphone</h1>
            <p class="text-xs text-slate-500">Menampilkan {{ $products->total() }} model smartphone tersedia</p>
        </div>

        <!-- Urutkan -->
        <form method="GET" action="{{ route('catalog.index') }}" class="flex items-center gap-2">
            @foreach(request()->except(['sort', 'page']) as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <label for="sort" class="text-xs font-semibold text-slate-600">Urutkan:</label>
            <select id="sort" name="sort" onchange="this.form.submit()" class="form-input !w-48 !py-1.5 text-xs">
                <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Paling Populer</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        <!-- Sidebar Filter -->
        <aside class="lg:col-span-1">
            <form method="GET" action="{{ route('catalog.index') }}" class="card space-y-5 p-5">
                <div>
                    <label class="form-label text-xs">Pencarian</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama HP atau SKU..." class="form-input text-xs">
                </div>

                <div>
                    <label class="form-label text-xs">Kategori</label>
                    <select name="category" class="form-input text-xs">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label text-xs">Merek (Brand)</label>
                    <select name="brand" class="form-input text-xs">
                        <option value="">Semua Merek</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->slug }}" {{ request('brand') === $brand->slug ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="form-label text-xs">Rentang Harga (Rp)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="form-input text-xs">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Maks" class="form-input text-xs">
                    </div>
                </div>

                <div>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                        <span>Hanya yang Ready Stock</span>
                    </label>
                </div>

                <div class="flex flex-col gap-2 pt-1">
                    <button type="submit" class="btn-primary w-full !py-2 text-xs">Terapkan Filter</button>
                    <a href="{{ route('catalog.index') }}" class="btn-secondary w-full !py-2 text-xs">Reset Filter</a>
                </div>
            </form>
        </aside>

        <!-- Grid Produk -->
        <div class="lg:col-span-3">
            @if($products->isEmpty())
                <div class="card p-12 text-center">
                    <p class="text-base font-bold text-slate-800">Handphone tidak ditemukan</p>
                    <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci pencarian atau reset filter di sebelah kiri.</p>
                    <a href="{{ route('catalog.index') }}" class="btn-primary mt-4 !py-2 text-xs">Lihat Semua Produk</a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection