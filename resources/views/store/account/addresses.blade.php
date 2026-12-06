@extends('layouts.store')

@section('title', 'Alamat Pengiriman')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ showAddForm: {{ $addresses->isEmpty() ? 'true' : 'false' }} }">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Buku Alamat Pengiriman</h1>
            <p class="text-sm text-slate-500">Simpan beberapa alamat pengiriman untuk mempercepat proses checkout</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('account.profile') }}" class="btn-secondary">Profil Saya</a>
            <button @click="showAddForm = !showAddForm" type="button" class="btn-primary">+ Tambah Alamat Baru</button>
        </div>
    </div>

    <!-- Form Tambah Alamat -->
    <div x-show="showAddForm" x-cloak class="card mb-8 p-6">
        <h2 class="text-lg font-bold text-slate-900">Tambah Alamat Baru</h2>
        <form method="POST" action="{{ route('account.addresses.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="form-label">Label Alamat</label>
                <input type="text" name="label" value="{{ old('label') }}" required class="form-input" placeholder="Rumah / Kantor / Kos">
            </div>
            <div>
                <label class="form-label">Nama Penerima</label>
                <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Nomor Telepon Penerima</label>
                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required class="form-input">
            </div>
            <div>
                <label class="form-label">Provinsi</label>
                <input type="text" name="province" value="{{ old('province') }}" required class="form-input" placeholder="Contoh: Sumatera Utara">
            </div>
            <div>
                <label class="form-label">Kota / Kabupaten</label>
                <input type="text" name="city" value="{{ old('city') }}" required class="form-input" placeholder="Contoh: Kota Medan">
            </div>
            <div>
                <label class="form-label">Kecamatan</label>
                <input type="text" name="district" value="{{ old('district') }}" required class="form-input" placeholder="Contoh: Medan Baru">
            </div>
            <div>
                <label class="form-label">Kode Pos</label>
                <input type="text" name="postal_code" value="{{ old('postal_code') }}" required class="form-input" placeholder="20154">
            </div>
            <div class="flex items-end">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_default" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Jadikan sebagai alamat utama</span>
                </label>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label">Alamat Lengkap (Nama Jalan, No. Rumah, Patokan)</label>
                <textarea name="full_address" rows="3" required class="form-input" placeholder="Jl. Contoh No. 123, Kelurahan...">{{ old('full_address') }}</textarea>
            </div>
            <div class="flex justify-end gap-2 sm:col-span-2">
                <button @click="showAddForm = false" type="button" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan Alamat</button>
            </div>
        </form>
    </div>

    <!-- Daftar Alamat -->
    @if($addresses->isEmpty())
        <div class="card p-10 text-center">
            <p class="text-slate-500">Anda belum memiliki alamat pengiriman tersimpan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach($addresses as $address)
                <div class="card flex flex-col justify-between p-5 {{ $address->is_default ? 'border-blue-500 ring-1 ring-blue-500' : '' }}">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900">{{ $address->label }}</span>
                            @if($address->is_default)
                                <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Alamat Utama</span>
                            @endif
                        </div>
                        <p class="mt-2 text-sm font-semibold text-slate-800">{{ $address->recipient_name }} ({{ $address->phone }})</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $address->formatted_address }}</p>
                    </div>

                    <div class="mt-4 flex items-center gap-3 border-t border-slate-100 pt-3 text-xs font-semibold">
                        @if(!$address->is_default)
                            <form method="POST" action="{{ route('account.addresses.default', $address) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-blue-600 hover:underline">Jadikan Utama</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection