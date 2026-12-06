@extends('layouts.admin')

@section('title', $brand->exists ? 'Edit Merek' : 'Tambah Merek')
@section('header_title', $brand->exists ? 'Edit Merek' : 'Tambah Merek Baru')

@section('content')
<div class="card max-w-2xl p-6">
    <form method="POST" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($brand->exists)
            @method('PUT')
        @endif

        <div>
            <label class="form-label">Nama Merek</label>
            <input type="text" name="name" value="{{ old('name', $brand->name) }}" required class="form-input" placeholder="Contoh: Samsung, Apple, Xiaomi">
        </div>

        <div>
            <label class="form-label">Logo Merek (Opsional)</label>
            <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="form-input">
        </div>

        <div>
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-input">{{ old('description', $brand->description) }}</textarea>
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span>Merek Aktif</span>
            </label>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan Merek</button>
            <a href="{{ route('admin.brands.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection