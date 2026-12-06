@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi')
@section('heading', 'Reset Kata Sandi')
@section('subheading', 'Masukkan email terdaftar Anda untuk menerima tautan reset')

@section('content')
<form method="POST" action="{{ route('password.email') }}" class="space-y-5">
    @csrf

    <div>
        <label for="email" class="form-label">Alamat Email Terdaftar</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input" placeholder="nama@email.com">
    </div>

    <button type="submit" class="btn-primary w-full">Kirim Tautan Reset</button>
</form>

<p class="mt-6 text-center text-sm text-slate-600">
    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">&larr; Kembali ke halaman Masuk</a>
</p>
@endsection