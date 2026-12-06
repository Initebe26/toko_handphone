@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit Banner' : 'Tambah Banner')
@section('header_title', $banner->exists ? 'Edit Banner Beranda' : 'Tambah Banner Baru')

@section('content')
<div class="card max-w-2xl p-6">
    <form method="POST" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($banner->exists) @method('PUT') @endif

        <div>
            <label class="form-label">Judul Banner</label>
            <input type="text" name="title" value="{{ old('title', $banner->title) }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Subjudul / Keterangan</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="form-input">
        </div>
        <div>
            <label class="form-label">Gambar Banner {{ $banner->exists ? '(Kosongkan jika tidak diganti)' : '' }}</label>
            <input type="file" name="image" {{ $banner->exists ? '' : 'required' }} accept="image/jpeg,image/png,image/webp" class="form-input">
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="form-label">URL Tujuan (Opsional)</label>
                <input type="text" name="link_url" value="{{ old('link_url', $banner->link_url) }}" class="form-input" placeholder="/products">
            </div>
            <div>
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 1) }}" min="0" required class="form-input">
            </div>
        </div>
        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                <span>Banner Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan Banner</button>
            <a href="{{ route('admin.banners.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection