@extends('layouts.admin')

@section('title', $promotion->exists ? 'Edit Promo' : 'Buat Promo')
@section('header_title', $promotion->exists ? 'Edit Kode Promo' : 'Buat Kode Promo Baru')

@section('content')
<div class="card max-w-2xl p-6">
    <form method="POST" action="{{ $promotion->exists ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        @csrf
        @if($promotion->exists) @method('PUT') @endif

        <div>
            <label class="form-label">Kode Voucher</label>
            <input type="text" name="code" value="{{ old('code', $promotion->code) }}" required class="form-input uppercase" placeholder="PROMOHP500">
        </div>
        <div>
            <label class="form-label">Nama Promo</label>
            <input type="text" name="name" value="{{ old('name', $promotion->name) }}" required class="form-input" placeholder="Diskon Akhir Pekan">
        </div>
        <div>
            <label class="form-label">Tipe Diskon</label>
            <select name="discount_type" class="form-input">
                <option value="fixed" {{ old('discount_type', $promotion->discount_type) === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                <option value="percentage" {{ old('discount_type', $promotion->discount_type) === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
            </select>
        </div>
        <div>
            <label class="form-label">Nilai Diskon</label>
            <input type="number" name="discount_value" value="{{ old('discount_value', $promotion->discount_value) }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Minimum Belanja (Rp)</label>
            <input type="number" name="min_purchase" value="{{ old('min_purchase', $promotion->min_purchase ?? 0) }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Maksimal Potongan (Opsional)</label>
            <input type="number" name="max_discount" value="{{ old('max_discount', $promotion->max_discount) }}" class="form-input">
        </div>
        <div>
            <label class="form-label">Tanggal Mulai</label>
            <input type="datetime-local" name="start_date" value="{{ old('start_date', $promotion->start_date?->format('Y-m-d\TH:i')) }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Tanggal Berakhir</label>
            <input type="datetime-local" name="end_date" value="{{ old('end_date', $promotion->end_date?->format('Y-m-d\TH:i')) }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Batas Kuota Pemakaian (Opsional)</label>
            <input type="number" name="usage_limit" value="{{ old('usage_limit', $promotion->usage_limit) }}" class="form-input">
        </div>
        <div class="flex items-end pb-2">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promotion->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                <span>Promo Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2 sm:col-span-2">
            <button type="submit" class="btn-primary">Simpan Promo</button>
            <a href="{{ route('admin.promotions.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection