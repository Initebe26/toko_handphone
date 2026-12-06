@extends('layouts.auth')

@section('title', 'Daftar Akun Baru')
@section('heading', 'Buat Akun Pelanggan')
@section('subheading', 'Nikmati kemudahan belanja & pelacakan pesanan handphone')

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="form-label">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-input" placeholder="Contoh: Budi Santoso">
    </div>

    <div>
        <label for="email" class="form-label">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-input" placeholder="nama@email.com">
    </div>

    <div>
        <label for="phone" class="form-label">Nomor WhatsApp / HP</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required class="form-input" placeholder="081234567890">
    </div>

    <div>
        <label for="password" class="form-label">Kata Sandi</label>
        <input id="password" type="password" name="password" required class="form-input" placeholder="Minimal 8 karakter huruf & angka">
    </div>

    <div>
        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input" placeholder="Ulangi kata sandi">
    </div>

    <button type="submit" class="btn-primary w-full">Daftar Sekarang</button>
</form>

<p class="mt-6 text-center text-sm text-slate-600">
    Sudah memiliki akun?
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Masuk di sini</a>
</p>
@endsection