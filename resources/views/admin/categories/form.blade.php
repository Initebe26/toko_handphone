@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('header_title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori Baru')

@section('content')
<div class="card max-w-2xl p-6">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="space-y-4">
        @csrf
        @if($category->exists)
            @method('PUT')
        @endif

        <div>
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="form-input" placeholder="Contoh: Flagship Smartphone">
        </div>

        <div>
            <label class="form-label">Deskripsi Singkat</label>
            <textarea name="description" rows="3" class="form-input">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span>Kategori Aktif (Tampil di katalog)</span>
            </label>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection