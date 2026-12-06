@extends('layouts.auth')

@section('title', 'Buat Kata Sandi Baru')
@section('heading', 'Buat Kata Sandi Baru')

@section('content')
<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div>
        <label for="email" class="form-label">Alamat Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="form-input">
    </div>

    <div>
        <label for="password" class="form-label">Kata Sandi Baru</label>
        <input id="password" type="password" name="password" required autofocus class="form-input" placeholder="Minimal 8 karakter huruf & angka">
    </div>

    <div>
        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required class="form-input">
    </div>

    <button type="submit" class="btn-primary w-full">Simpan Kata Sandi Baru</button>
</form>
@endsection