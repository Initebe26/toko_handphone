@extends('layouts.auth')

@section('title', 'Masuk ke Akun')
@section('heading', 'Masuk ke Akun Anda')
@section('subheading', 'Kelola pesanan dan temukan smartphone resmi terbaik')

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-5">
    @csrf

    <div>
        <label for="email" class="form-label">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-input" placeholder="nama@email.com">
    </div>

    <div>
        <div class="flex items-center justify-between">
            <label for="password" class="form-label">Kata Sandi</label>
            <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 hover:underline">Lupa kata sandi?</a>
        </div>
        <input id="password" type="password" name="password" required autocomplete="current-password" class="form-input" placeholder="••••••••">
    </div>

    <div class="flex items-center justify-between">
        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <span>Ingat saya</span>
        </label>
    </div>

    <button type="submit" class="btn-primary w-full">Masuk Sekarang</button>
</form>

<p class="mt-6 text-center text-sm text-slate-600">
    Belum punya akun?
    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar Pelanggan Baru</a>
</p>
@endsection