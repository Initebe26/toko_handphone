@extends('layouts.admin')

@section('title', 'Promo & Voucher')
@section('header_title', 'Manajemen Kode Promo')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.promotions.create') }}" class="btn-primary">+ Buat Kode Promo</a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Nama Promo</th>
                    <th class="px-5 py-3">Nilai Diskon</th>
                    <th class="px-5 py-3">Min. Belanja</th>
                    <th class="px-5 py-3">Periode</th>
                    <th class="px-5 py-3">Terpakai</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($promotions as $promo)
                    <tr>
                        <td class="px-5 py-4 font-mono font-bold text-blue-600">{{ $promo->code }}</td>
                        <td class="px-5 py-4 font-semibold">{{ $promo->name }}</td>
                        <td class="px-5 py-4">
                            {{ $promo->discount_type === 'percentage' ? $promo->discount_value . '%' : format_rupiah($promo->discount_value) }}
                        </td>
                        <td class="px-5 py-4">{{ format_rupiah($promo->min_purchase) }}</td>
                        <td class="px-5 py-4 text-xs text-slate-500">
                            {{ $promo->start_date->format('d/m/Y') }} - {{ $promo->end_date->format('d/m/Y') }}
                        </td>
                        <td class="px-5 py-4">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.promotions.edit', $promo) }}" class="text-xs font-semibold text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada kode promo.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-5 py-3">{{ $promotions->links() }}</div>
</div>
@endsection