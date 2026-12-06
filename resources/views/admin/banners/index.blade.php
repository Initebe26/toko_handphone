@extends('layouts.admin')

@section('title', 'Banner Toko')
@section('header_title', 'Manajemen Banner Beranda')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.banners.create') }}" class="btn-primary">+ Tambah Banner</a>
</div>

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    @foreach($banners as $banner)
        <div class="card overflow-hidden">
            <img src="{{ \App\Services\FileUploadService::getImageUrl($banner->image_path) }}" alt="{{ $banner->title }}" class="h-44 w-full object-cover">
            <div class="p-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900">{{ $banner->title }}</h3>
                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $banner->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                        Urutan #{{ $banner->sort_order }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500">{{ $banner->subtitle }}</p>
                <div class="mt-4 flex items-center gap-3">
                    <a href="{{ route('admin.banners.edit', $banner) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Hapus banner ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection