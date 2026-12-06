@extends('layouts.admin')

@section('title', 'Pengaturan Toko')
@section('header_title', 'Konfigurasi Informasi Toko')

@section('content')
<div class="card max-w-3xl p-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        @csrf
        @method('PUT')

        <div>
            <label class="form-label">Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name', $settings['store_name'] ?? 'GadgetStore ID') }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Tagline Toko</label>
            <input type="text" name="store_tagline" value="{{ old('store_tagline', $settings['store_tagline'] ?? '') }}" class="form-input">
        </div>
        <div>
            <label class="form-label">Email Layanan Pelanggan</label>
            <input type="email" name="store_email" value="{{ old('store_email', $settings['store_email'] ?? '') }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Nomor Telepon Toko</label>
            <input type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone'] ?? '') }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Nomor WhatsApp (Format 628xxx)</label>
            <input type="text" name="store_whatsapp" value="{{ old('store_whatsapp', $settings['store_whatsapp'] ?? '') }}" required class="form-input">
        </div>
        <div>
            <label class="form-label">Jam Operasional</label>
            <input type="text" name="operational_hours" value="{{ old('operational_hours', $settings['operational_hours'] ?? '') }}" required class="form-input">
        </div>
        <div class="sm:col-span-2">
            <label class="form-label">Alamat Fisik Toko / Gudang</label>
            <textarea name="store_address" rows="3" required class="form-input">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="btn-primary">Simpan Pengaturan Toko</button>
        </div>
    </form>
</div>
@endsection