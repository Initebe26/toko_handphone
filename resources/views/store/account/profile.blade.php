@extends('layouts.store')

@section('title', 'Profil Saya')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengaturan Akun</h1>
            <p class="text-sm text-slate-500">Kelola informasi pribadi dan keamanan kata sandi Anda</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('account.addresses.index') }}" class="btn-secondary">Alamat Pengiriman</a>
            <a href="{{ route('orders.index') }}" class="btn-secondary">Pesanan Saya</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Form Informasi Profil -->
        <div class="card p-6">
            <h2 class="text-lg font-bold text-slate-900">Informasi Pribadi</h2>
            <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>

                <div>
                    <label class="form-label">Email (Tidak dapat diubah)</label>
                    <input type="email" value="{{ $user->email }}" disabled class="form-input bg-slate-100 text-slate-500">
                </div>

                <div>
                    <label class="form-label">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="form-input">
                </div>

                <div>
                    <label class="form-label">Foto Profil (Opsional, Maks 2MB)</label>
                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-input">
                </div>

                <button type="submit" class="btn-primary">Simpan Perubahan Profil</button>
            </form>
        </div>

        <!-- Form Ganti Password -->
        <div class="card p-6">
            <h2 class="text-lg font-bold text-slate-900">Ubah Kata Sandi</h2>
            <form method="POST" action="{{ route('account.password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="form-label">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="form-input">
                </div>

                <div>
                    <label class="form-label">Kata Sandi Baru</label>
                    <input type="password" name="password" required class="form-input" placeholder="Minimal 8 karakter huruf & angka">
                </div>

                <div>
                    <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="form-input">
                </div>

                <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection