@extends('layouts.admin')

@section('title', $method->exists ? 'Edit Metode Pembayaran' : 'Tambah Metode Pembayaran')
@section('header_title', $method->exists ? 'Edit Metode Pembayaran' : 'Tambah Metode Pembayaran')

@section('content')
<div class="card max-w-2xl p-6">
    <form method="POST" action="{{ $method->exists ? route('admin.payment-methods.update', $method) : route('admin.payment-methods.store') }}" class="space-y-4">
        @csrf
        @if($method->exists) @method('PUT') @endif

        <div>
            <label class="form-label">Nama Metode Pembayaran</label>
            <input type="text" name="name" value="{{ old('name', $method->name) }}" required class="form-input" placeholder="Contoh: Transfer Bank BCA">
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="form-label">Kode Unik</label>
                <input type="text" name="code" value="{{ old('code', $method->code) }}" required class="form-input uppercase" placeholder="TRANSFER_BCA">
            </div>
            <div>
                <label class="form-label">Jenis Pembayaran</label>
                <select name="type" class="form-input">
                    @foreach(config('store.payment_types') as $key => $label)
                        <option value="{{ $key }}" {{ old('type', $method->type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="form-label">Nomor Rekening / VA / E-Wallet</label>
                <input type="text" name="account_number" value="{{ old('account_number', $method->account_number) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Atas Nama Pemilik Rekening</label>
                <input type="text" name="account_holder" value="{{ old('account_holder', $method->account_holder) }}" class="form-input">
            </div>
        </div>
        <div>
            <label class="form-label">Instruksi Pembayaran</label>
            <textarea name="instructions" rows="3" class="form-input">{{ old('instructions', $method->instructions) }}</textarea>
        </div>
        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $method->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                <span>Metode Aktif</span>
            </label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.payment-methods.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection