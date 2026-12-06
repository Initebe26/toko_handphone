@extends('layouts.admin')

@section('title', $shipping->exists ? 'Edit Jasa Pengiriman' : 'Tambah Jasa Pengiriman')
@section('header_title', $shipping->exists ? 'Edit Jasa Pengiriman' : 'Tambah Jasa Pengiriman')

@section('content')
<div class="card max-w-xl p-6">
    <form method="POST" action="{{ $shipping->exists ? route('admin.shipping-methods.update', $shipping) : route('admin.shipping-methods.store') }}" class="space-y-4">
        @csrf
        @if($shipping->exists) @method('PUT') @endif

        <div>
            <label class="form-label">Nama Ekspedisi / Kurir</label>
            <input type="text" name="courier_name" value="{{ old('courier_name', $shipping->courier_name) }}" required class="form-input" placeholder="JNE, J&T Express, SiCepat">
        </div>
        <div>
            <label class="form-label">Nama Layanan</label>
            <input type="text" name="service_name" value="{{ old('service_name', $shipping->service_name) }}" required class="form-input" placeholder="REG, YES, BEST">
        </div>
        <div>
            <label class="form-label">Biaya Pengiriman per Kg (Rp)</label>
            <input type="number" name="cost_per_kg" value="{{ old('cost_per_kg', $shipping->cost_per_kg) }}" min="0" required class="form-input">
        </div>
        <div>
            <label class="form-label">Estimasi Waktu Tiba</label>
            <input type="text" name="estimated_days" value="{{ old('estimated_days', $shipping->estimated_days) }}" required class="form-input" placeholder="1-2 Hari">
        </div>
        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shipping->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                <span>Layanan Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.shipping-methods.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection