@extends('layouts.admin')

@section('title', 'Jasa Pengiriman')
@section('header_title', 'Manajemen Jasa & Tarif Pengiriman')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.shipping-methods.create') }}" class="btn-primary">+ Tambah Kurir</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Kurir</th>
                    <th class="px-5 py-3">Layanan</th>
                    <th class="px-5 py-3">Tarif per Kg</th>
                    <th class="px-5 py-3">Estimasi</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($shippings as $ship)
                    <tr>
                        <td class="px-5 py-4 font-bold">{{ $ship->courier_name }}</td>
                        <td class="px-5 py-4">{{ $ship->service_name }}</td>
                        <td class="px-5 py-4 font-semibold">{{ format_rupiah($ship->cost_per_kg) }}</td>
                        <td class="px-5 py-4">{{ $ship->estimated_days }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $ship->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $ship->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.shipping-methods.edit', $ship) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-3">{{ $shippings->links() }}</div>
</div>
@endsection