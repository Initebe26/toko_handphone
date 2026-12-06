@extends('layouts.admin')

@section('title', 'Laporan Stok')
@section('header_title', 'Laporan Inventaris & Stok Varian')

@section('content')
<div class="no-print card mb-6 p-5">
    <form method="GET" action="{{ route('admin.reports.stocks') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="form-label text-xs">Kondisi Stok</label>
            <select name="stock_status" class="form-input !w-44 text-xs">
                <option value="">Semua Kondisi</option>
                <option value="available" {{ ($filters['stock_status'] ?? '') === 'available' ? 'selected' : '' }}>Stok Aman</option>
                <option value="low" {{ ($filters['stock_status'] ?? '') === 'low' ? 'selected' : '' }}>Hampir Habis</option>
                <option value="out" {{ ($filters['stock_status'] ?? '') === 'out' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Kategori</label>
            <select name="category_id" class="form-input !w-44 text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Merek</label>
            <select name="brand_id" class="form-input !w-40 text-xs">
                <option value="">Semua Merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ ($filters['brand_id'] ?? '') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary !py-2 text-xs">Filter</button>
        <div class="ml-auto flex gap-2">
            <button type="button" onclick="window.print()" class="btn-secondary !py-2 text-xs">Cetak</button>
            <a href="{{ route('admin.reports.stocks.pdf', request()->query()) }}" class="btn-danger !py-2 text-xs">Ekspor PDF</a>
            <a href="{{ route('admin.reports.stocks.excel', request()->query()) }}" class="btn-primary !bg-emerald-600 hover:!bg-emerald-700 !py-2 text-xs">Ekspor Excel</a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">SKU Varian</th>
                    <th class="px-4 py-3">Handphone</th>
                    <th class="px-4 py-3">Merek / Kategori</th>
                    <th class="px-4 py-3">Warna & RAM/ROM</th>
                    <th class="px-4 py-3">Harga Jual</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($variants as $v)
                    <tr>
                        <td class="px-4 py-3 font-mono">{{ $v->sku_variant }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900">{{ $v->product?->name }}</td>
                        <td class="px-4 py-3">{{ $v->product?->brand?->name }} / {{ $v->product?->category?->name }}</td>
                        <td class="px-4 py-3">{{ $v->full_variant_name }}</td>
                        <td class="px-4 py-3 font-semibold">{{ format_rupiah($v->final_price) }}</td>
                        <td class="px-4 py-3 font-bold">{{ $v->stock }} unit</td>
                        <td class="px-4 py-3">
                            @if($v->stock <= 0)
                                <span class="rounded-full bg-rose-100 px-2.5 py-0.5 font-bold text-rose-700">Stok Habis</span>
                            @elseif($v->stock <= $v->min_stock_alert)
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 font-bold text-amber-800">Hampir Habis</span>
                            @else
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 font-bold text-emerald-700">Aman</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="no-print border-t border-slate-100 px-4 py-3">{{ $variants->links() }}</div>
</div>
@endsection