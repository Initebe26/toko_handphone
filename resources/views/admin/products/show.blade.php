@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('header_title', 'Detail Produk Handphone')

@section('content')
<div class="card p-6">
    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <span class="text-xs font-bold uppercase text-blue-600">{{ $product->brand?->name }} • {{ $product->category?->name }}</span>
            <h2 class="mt-1 text-2xl font-extrabold text-slate-900">{{ $product->name }}</h2>
            <p class="text-xs text-slate-500">SKU Induk: {{ $product->sku }} | Berat: {{ format_weight($product->weight_grams) }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn-primary">Edit Produk</a>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div>
            <img src="{{ \App\Services\FileUploadService::getImageUrl($product->primaryImage?->image_path) }}" class="w-full rounded-xl border border-slate-200 object-cover">
        </div>
        <div class="space-y-4 lg:col-span-2">
            <div>
                <h3 class="text-sm font-bold text-slate-700">Deskripsi & Spesifikasi</h3>
                <p class="mt-1 whitespace-pre-line text-sm text-slate-600">{{ $product->description }}</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-700">Daftar Varian & Stok</h3>
                <div class="mt-2 overflow-x-auto rounded-lg border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200 text-xs">
                        <thead class="bg-slate-50 font-semibold text-slate-600">
                            <tr>
                                <th class="px-3 py-2 text-left">SKU</th>
                                <th class="px-3 py-2 text-left">Varian</th>
                                <th class="px-3 py-2 text-left">Harga Jual</th>
                                <th class="px-3 py-2 text-left">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($product->variants as $v)
                                <tr>
                                    <td class="px-3 py-2 font-mono">{{ $v->sku_variant }}</td>
                                    <td class="px-3 py-2">{{ $v->full_variant_name }}</td>
                                    <td class="px-3 py-2 font-bold">{{ format_rupiah($v->final_price) }}</td>
                                    <td class="px-3 py-2">{{ $v->stock }} unit</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection