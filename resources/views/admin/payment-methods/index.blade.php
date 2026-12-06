@extends('layouts.admin')

@section('title', 'Metode Pembayaran')
@section('header_title', 'Manajemen Metode Pembayaran')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.payment-methods.create') }}" class="btn-primary">+ Tambah Metode Pembayaran</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Nama Metode</th>
                    <th class="px-5 py-3">Tipe</th>
                    <th class="px-5 py-3">No. Rekening / Akun</th>
                    <th class="px-5 py-3">Atas Nama</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($methods as $method)
                    <tr>
                        <td class="px-5 py-4 font-bold">{{ $method->name }}</td>
                        <td class="px-5 py-4 text-xs uppercase">{{ config("store.payment_types.{$method->type}", $method->type) }}</td>
                        <td class="px-5 py-4 font-mono">{{ $method->account_number ?? '-' }}</td>
                        <td class="px-5 py-4">{{ $method->account_holder ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $method->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $method->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.payment-methods.edit', $method) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-3">{{ $methods->links() }}</div>
</div>
@endsection