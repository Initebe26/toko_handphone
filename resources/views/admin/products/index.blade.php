@extends('layouts.admin')

@section('title', 'Produk Handphone')
@section('header_title', 'Manajemen Produk Handphone')

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama HP / SKU..." class="form-input !w-60">
        <select name="category_id" class="form-input !w-44">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="brand_id" class="form-input !w-40">
            <option value="">Semua Merek</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Filter</button>
    </form>

    <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Tambah Produk HP</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-5 py-3">Kategori / Merek</th>
                    <th class="px-5 py-3">Harga</th>
                    <th class="px-5 py-3">Varian & Total Stok</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                    @php
                        $imgUrl = \App\Services\FileUploadService::getImageUrl($product->primaryImage?->image_path);
                        $totalStock = (int) ($product->variants_sum_stock ?? 0);
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-lg border border-slate-200 object-cover">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                    <p class="text-xs text-slate-500">SKU: {{ $product->sku }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-slate-800">{{ $product->brand?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $product->category?->name }}</p>
                        </td>
                        <td class="px-5 py-4">
                            @if($product->isDiscountActive())
                                <p class="text-xs text-slate-400 line-through">{{ format_rupiah($product->base_price) }}</p>
                                <p class="font-bold text-rose-600">{{ format_rupiah($product->discount_price) }}</p>
                            @else
                                <p class="font-bold text-slate-900">{{ format_rupiah($product->base_price) }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-xs text-slate-600">{{ $product->variants_count }} Varian</p>
                            <span class="mt-0.5 inline-block rounded-full px-2 py-0.5 text-xs font-bold {{ $totalStock <= 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                Stok: {{ $totalStock }} unit
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $product->is_active ? 'Aktif' : 'Draft' }}
                            </span>
                            @if($product->is_featured)
                                <span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">Unggulan</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2.5">
                                <a href="{{ route('admin.products.show', $product) }}" class="text-xs font-semibold text-slate-600 hover:underline">Detail</a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit & Varian</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk handphone ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada produk handphone terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-3">{{ $products->links() }}</div>
</div>
@endsection