@extends('layouts.admin')

@section('title', 'Edit Produk Handphone')
@section('header_title', 'Edit Produk: ' . $product->name)

@section('content')
<div class="space-y-6">
    <!-- Form Update Informasi Produk -->
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="card p-6">
        @csrf
        @method('PUT')

        <h2 class="text-base font-bold text-slate-900">Informasi Utama & Harga</h2>
        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="form-label">Nama Produk Handphone</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">SKU Induk</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" required class="form-input">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Merek</label>
                <select name="brand_id" required class="form-input">
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Harga Normal (Rp)</label>
                <input type="number" name="base_price" value="{{ old('base_price', (int) $product->base_price) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Harga Diskon (Rp)</label>
                <input type="number" name="discount_price" value="{{ old('discount_price', $product->discount_price ? (int) $product->discount_price : '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Mulai Promo</label>
                <input type="datetime-local" name="discount_start" value="{{ old('discount_start', $product->discount_start?->format('Y-m-d\TH:i')) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Akhir Promo</label>
                <input type="datetime-local" name="discount_end" value="{{ old('discount_end', $product->discount_end?->format('Y-m-d\TH:i')) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Berat (Gram)</label>
                <input type="number" name="weight_grams" value="{{ old('weight_grams', $product->weight_grams) }}" required class="form-input">
            </div>
            <div class="flex items-end gap-6 pb-2">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                    <span>Aktif di Katalog</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                    <span>Produk Unggulan</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Deskripsi Singkat</label>
                <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-input">
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Deskripsi Lengkap</label>
                <textarea name="description" rows="4" required class="form-input">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Tambah Foto Baru (Opsional)</label>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="form-input">
            </div>
        </div>

        <div class="mt-5 flex items-center gap-3">
            <button type="submit" class="btn-primary">Simpan Perubahan Produk</button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">Kembali ke Daftar</a>
        </div>
    </form>

    <!-- Galeri Foto Terpasang -->
    @if($product->images->isNotEmpty())
        <div class="card p-6">
            <h2 class="text-base font-bold text-slate-900">Galeri Foto Produk</h2>
            <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4 md:grid-cols-6">
                @foreach($product->images as $image)
                    <div class="relative rounded-xl border border-slate-200 p-2">
                        <img src="{{ \App\Services\FileUploadService::getImageUrl($image->image_path) }}" class="aspect-square w-full rounded-lg object-cover">
                        @if($image->is_primary)
                            <span class="mt-1.5 block text-center text-[11px] font-bold text-blue-600">Foto Utama</span>
                        @endif
                        <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" class="mt-1.5 text-center" onsubmit="return confirm('Hapus foto ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Manajemen Varian Warna & Kapasitas RAM/ROM -->
    <div class="card p-6">
        <h2 class="text-base font-bold text-slate-900">Varian Warna & Kapasitas RAM/ROM</h2>
        <p class="text-xs text-slate-500">Untuk menambah atau mengurangi stok varian secara tercatat, gunakan menu <a href="{{ route('admin.stocks.index') }}" class="font-semibold text-blue-600 underline">Manajemen Stok</a>.</p>

        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-2.5">SKU Varian</th>
                        <th class="px-4 py-2.5">Warna</th>
                        <th class="px-4 py-2.5">RAM/ROM</th>
                        <th class="px-4 py-2.5">Selisih Harga</th>
                        <th class="px-4 py-2.5">Harga Final</th>
                        <th class="px-4 py-2.5">Stok</th>
                        <th class="px-4 py-2.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($product->variants as $variant)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $variant->sku_variant }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block h-3 w-3 rounded-full border border-slate-300 align-middle" style="background-color: {{ $variant->color_hex }}"></span>
                                <span class="ml-1">{{ $variant->color_name }}</span>
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $variant->size_or_capacity }}</td>
                            <td class="px-4 py-3">{{ format_rupiah($variant->price_adjustment) }}</td>
                            <td class="px-4 py-3 font-bold text-slate-900">{{ format_rupiah($variant->final_price) }}</td>
                            <td class="px-4 py-3 font-bold {{ $variant->stock <= $variant->min_stock_alert ? 'text-rose-600' : 'text-emerald-600' }}">{{ $variant->stock }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.variants.destroy', $variant) }}" onsubmit="return confirm('Hapus varian ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Tambah Varian Baru -->
        <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
            @csrf
            <h3 class="text-sm font-bold text-slate-800">+ Tambah Varian Baru</h3>
            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-6">
                <div>
                    <label class="form-label text-xs">SKU Varian</label>
                    <input type="text" name="sku_variant" required class="form-input text-xs" placeholder="SKU-BLU-512">
                </div>
                <div>
                    <label class="form-label text-xs">Nama Warna</label>
                    <input type="text" name="color_name" required class="form-input text-xs" placeholder="Biru Titanium">
                </div>
                <div>
                    <label class="form-label text-xs">Kapasitas RAM/ROM</label>
                    <input type="text" name="size_or_capacity" required class="form-input text-xs" placeholder="12GB/512GB">
                </div>
                <div>
                    <label class="form-label text-xs">Selisih Harga (Rp)</label>
                    <input type="number" name="price_adjustment" value="0" class="form-input text-xs">
                </div>
                <div>
                    <label class="form-label text-xs">Stok Awal</label>
                    <input type="number" name="stock" value="5" min="0" required class="form-input text-xs">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full !py-2 text-xs">Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection