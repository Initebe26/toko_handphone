@extends('layouts.admin')

@section('title', 'Tambah Produk Handphone')
@section('header_title', 'Tambah Produk Handphone Baru')

@section('content')
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6"
      x-data="{
          variants: [
              { sku_variant: '', color_name: 'Hitam', color_hex: '#1e293b', size_or_capacity: '8GB/256GB', price_adjustment: 0, stock: 10, min_stock_alert: 5 }
          ],
          addVariant() {
              this.variants.push({ sku_variant: '', color_name: '', color_hex: '#1e293b', size_or_capacity: '12GB/512GB', price_adjustment: 0, stock: 5, min_stock_alert: 5 });
          },
          removeVariant(index) {
              if (this.variants.length > 1) this.variants.splice(index, 1);
          }
      }">
    @csrf

    <!-- Informasi Utama Produk -->
    <div class="card p-6">
        <h2 class="text-base font-bold text-slate-900">1. Informasi Dasar Handphone</h2>
        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="form-label">Nama Produk Handphone</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="Contoh: Samsung Galaxy S24 Ultra 5G">
            </div>
            <div>
                <label class="form-label">Kode SKU Induk</label>
                <input type="text" name="sku" value="{{ old('sku') }}" required class="form-input" placeholder="Contoh: SM-S928B-ID">
            </div>
            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" required class="form-input">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Merek (Brand)</label>
                <select name="brand_id" required class="form-input">
                    <option value="">-- Pilih Merek --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Berat Paket (Gram)</label>
                <input type="number" name="weight_grams" value="{{ old('weight_grams', 500) }}" min="1" required class="form-input">
            </div>
            <div class="flex items-end gap-6 pb-2">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600">
                    <span>Aktif di Katalog</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-slate-300 text-blue-600">
                    <span>Produk Unggulan</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Deskripsi Singkat</label>
                <input type="text" name="short_description" value="{{ old('short_description') }}" maxlength="300" class="form-input" placeholder="Ringkasan chipset, layar, kamera, dan baterai...">
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Spesifikasi & Deskripsi Lengkap</label>
                <textarea name="description" rows="5" required class="form-input" placeholder="Tuliskan spesifikasi lengkap prosesor, layar, kamera, kapasitas baterai, kelengkapan kotak, dan garansi...">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>

    <!-- Harga & Promosi -->
    <div class="card p-6">
        <h2 class="text-base font-bold text-slate-900">2. Harga & Jadwal Promo</h2>
        <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label class="form-label">Harga Normal (Rp)</label>
                <input type="number" name="base_price" value="{{ old('base_price') }}" min="1000" required class="form-input" placeholder="15000000">
            </div>
            <div>
                <label class="form-label">Harga Diskon (Opsional)</label>
                <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0" class="form-input" placeholder="14250000">
            </div>
            <div>
                <label class="form-label">Mulai Promo</label>
                <input type="datetime-local" name="discount_start" value="{{ old('discount_start') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Akhir Promo</label>
                <input type="datetime-local" name="discount_end" value="{{ old('discount_end') }}" class="form-input">
            </div>
        </div>
    </div>

    <!-- Galeri Foto -->
    <div class="card p-6">
        <h2 class="text-base font-bold text-slate-900">3. Galeri Gambar Produk</h2>
        <p class="mt-1 text-xs text-slate-500">Pilih hingga 6 foto (JPG, PNG, WEBP, maks 2MB per foto). Foto pertama otomatis menjadi gambar utama.</p>
        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="form-input mt-3">
    </div>

    <!-- Varian Warna & Kapasitas RAM/ROM -->
    <div class="card p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">4. Varian Warna & Kapasitas RAM/ROM</h2>
                <p class="text-xs text-slate-500">Setiap kombinasi warna dan kapasitas RAM/ROM memiliki stok terpisah.</p>
            </div>
            <button @click="addVariant()" type="button" class="btn-secondary !py-1.5 !px-3 text-xs">+ Tambah Varian</button>
        </div>

        <div class="mt-4 space-y-4">
            <template x-for="(variant, index) in variants" :key="index">
                <div class="grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-12">
                    <div class="md:col-span-2">
                        <label class="form-label text-xs">SKU Varian</label>
                        <input type="text" :name="`variants[${index}][sku_variant]`" x-model="variant.sku_variant" required class="form-input text-xs" placeholder="SKU-BLK-256">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label text-xs">Nama Warna</label>
                        <input type="text" :name="`variants[${index}][color_name]`" x-model="variant.color_name" required class="form-input text-xs" placeholder="Hitam Titanium">
                    </div>
                    <div class="md:col-span-1">
                        <label class="form-label text-xs">Hex</label>
                        <input type="color" :name="`variants[${index}][color_hex]`" x-model="variant.color_hex" class="h-9 w-full cursor-pointer rounded border border-slate-300 bg-white p-1">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label text-xs">Kapasitas RAM/ROM</label>
                        <input type="text" :name="`variants[${index}][size_or_capacity]`" x-model="variant.size_or_capacity" required class="form-input text-xs" placeholder="8GB/256GB">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label text-xs">Selisih Harga (+/- Rp)</label>
                        <input type="number" :name="`variants[${index}][price_adjustment]`" x-model="variant.price_adjustment" class="form-input text-xs">
                    </div>
                    <div class="md:col-span-1">
                        <label class="form-label text-xs">Stok Awal</label>
                        <input type="number" :name="`variants[${index}][stock]`" x-model="variant.stock" min="0" required class="form-input text-xs">
                    </div>
                    <div class="md:col-span-1">
                        <label class="form-label text-xs">Min Alert</label>
                        <input type="number" :name="`variants[${index}][min_stock_alert]`" x-model="variant.min_stock_alert" min="0" class="form-input text-xs">
                    </div>
                    <div class="flex items-end justify-end md:col-span-1">
                        <button @click="removeVariant(index)" x-show="variants.length > 1" type="button" class="rounded-lg bg-rose-100 px-2.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-200">Hapus</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary">Simpan Produk & Varian</button>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary">Batal</a>
    </div>
</form>
@endsection