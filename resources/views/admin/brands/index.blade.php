@extends('layouts.admin')

@section('title', 'Merek Handphone')
@section('header_title', 'Manajemen Merek (Brand)')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-slate-600">Kelola merek smartphone resmi yang dijual di toko.</p>
    <a href="{{ route('admin.brands.create') }}" class="btn-primary">+ Tambah Merek</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-6 py-3">Merek</th>
                    <th class="px-6 py-3">Deskripsi</th>
                    <th class="px-6 py-3">Jumlah Produk</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($brands as $brand)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($brand->logo)
                                    <img src="{{ \App\Services\FileUploadService::getImageUrl($brand->logo) }}" alt="{{ $brand->name }}" class="h-9 w-9 rounded-lg object-contain border border-slate-200 p-1">
                                @endif
                                <span class="font-semibold text-slate-900">{{ $brand->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ \Illuminate\Support\Str::limit($brand->description, 60) }}</td>
                        <td class="px-6 py-4">{{ $brand->products_count }} produk</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $brand->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $brand->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" onsubmit="return confirm('Hapus merek ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data merek.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-6 py-3">{{ $brands->links() }}</div>
</div>
@endsection