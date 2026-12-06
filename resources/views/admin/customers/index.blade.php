@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('header_title', 'Manajemen Pelanggan')

@section('content')
<div class="mb-5">
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor HP..." class="form-input !w-72">
        <button type="submit" class="btn-primary">Cari</button>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Pelanggan</th>
                    <th class="px-5 py-3">No. Telepon</th>
                    <th class="px-5 py-3">Total Pesanan</th>
                    <th class="px-5 py-3">Total Belanja</th>
                    <th class="px-5 py-3">Status Akun</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($customers as $customer)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $customer->name }}</p>
                            <p class="text-xs text-slate-500">{{ $customer->email }}</p>
                        </td>
                        <td class="px-5 py-4">{{ $customer->phone ?? '-' }}</td>
                        <td class="px-5 py-4">{{ $customer->orders_count }} transaksi</td>
                        <td class="px-5 py-4 font-bold text-slate-900">{{ format_rupiah($customer->total_spent ?? 0) }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $customer->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="text-xs font-semibold text-blue-600 hover:underline">Detail</a>
                                <form method="POST" action="{{ route('admin.customers.toggle-status', $customer) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold {{ $customer->is_active ? 'text-rose-600' : 'text-emerald-600' }} hover:underline">
                                        {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-3">{{ $customers->links() }}</div>
</div>
@endsection