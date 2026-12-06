@extends('layouts.admin')

@section('title', 'Manajemen Stok')
@section('header_title', 'Manajemen Stok Masuk & Keluar')

@section('content')
<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Form Mutasi Stok -->
    <div class="card p-6">
        <h2 class="text-base font-bold text-slate-900">Catat Mutasi Stok</h2>
        <form method="POST" action="{{ route('admin.stocks.store') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <label class="form-label">Pilih Varian Handphone</label>
                <select name="product_variant_id" required class="form-input">
                    <option value="">-- Pilih Produk & Varian --</option>
                    @foreach($variants as $v)
                        <option value="{{ $v->id }}">
                            {{ $v->product?->name }} — {{ $v->full_variant_name }} (Stok: {{ $v->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label">Jenis Mutasi</label>
                <select name="type" required class="form-input">
                    <option value="in">Stok Masuk (+ Restock)</option>
                    <option value="out">Stok Keluar (- Rusak / Koreksi)</option>
                    <option value="adjustment">Penyesuaian Stok Fisik (Stock Opname)</option>
                </select>
            </div>

            <div>
                <label class="form-label">Jumlah Unit (atau Stok Aktual jika Opname)</label>
                <input type="number" name="quantity" min="0" required class="form-input" placeholder="Masukkan jumlah">
            </div>

            <div>
                <label class="form-label">Catatan / Keterangan</label>
                <input type="text" name="notes" class="form-input" placeholder="Contoh: Barang masuk dari distributor resmi">
            </div>

            <button type="submit" class="btn-primary w-full">Simpan Mutasi Stok</button>
        </form>
    </div>

    <!-- Tabel Riwayat Mutasi Stok -->
    <div class="card overflow-hidden lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Riwayat Mutasi Stok</h2>
            <form method="GET" class="flex gap-2">
                <select name="type" class="form-input !py-1.5 text-xs">
                    <option value="">Semua Jenis</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stok Masuk</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stok Keluar</option>
                    <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                </select>
                <button type="submit" class="btn-secondary !py-1.5 !px-3 text-xs">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Produk & Varian</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Qty</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($mutations as $mut)
                        <tr>
                            <td class="px-4 py-3 text-slate-500">{{ $mut->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-900">{{ $mut->variant?->product?->name }}</p>
                                <p class="text-slate-500">{{ $mut->variant?->full_variant_name }}</p>
                            </td>
                            <td class="px-4 py-3">
                                @if($mut->type === 'in')
                                    <span class="rounded bg-emerald-100 px-2 py-0.5 font-bold text-emerald-700">MASUK</span>
                                @elseif($mut->type === 'out')
                                    <span class="rounded bg-rose-100 px-2 py-0.5 font-bold text-rose-700">KELUAR</span>
                                @else
                                    <span class="rounded bg-amber-100 px-2 py-0.5 font-bold text-amber-800">OPNAME</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-bold">{{ $mut->quantity }}</td>
                            <td class="px-4 py-3">{{ $mut->stock_before }} &rarr; <span class="font-bold">{{ $mut->stock_after }}</span></td>
                            <td class="px-4 py-3 text-slate-600">{{ $mut->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $mutations->links() }}</div>
    </div>
</div>
@endsection