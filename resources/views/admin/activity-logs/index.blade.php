@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('header_title', 'Audit Log Aktivitas Sistem')

@section('content')
<div class="mb-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari deskripsi aktivitas..." class="form-input !w-72">
        <select name="module" class="form-input !w-44">
            <option value="">Semua Modul</option>
            <option value="auth" {{ request('module') === 'auth' ? 'selected' : '' }}>Autentikasi</option>
            <option value="products" {{ request('module') === 'products' ? 'selected' : '' }}>Produk</option>
            <option value="inventory" {{ request('module') === 'inventory' ? 'selected' : '' }}>Stok</option>
            <option value="orders" {{ request('module') === 'orders' ? 'selected' : '' }}>Pesanan</option>
            <option value="payments" {{ request('module') === 'payments' ? 'selected' : '' }}>Pembayaran</option>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50 text-left font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Modul</th>
                    <th class="px-4 py-3">Aktivitas</th>
                    <th class="px-4 py-3">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td class="px-4 py-3 uppercase font-mono text-blue-600">{{ $log->module }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                        <td class="px-4 py-3 font-mono text-slate-500">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada log aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-4 py-3">{{ $logs->links() }}</div>
</div>
@endsection