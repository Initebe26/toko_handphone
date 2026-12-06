@extends('layouts.store')

@section('title', 'Kontak & Layanan Pelanggan')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-5">
        <div class="card p-6 lg:col-span-2">
            <h1 class="text-xl font-extrabold text-slate-900">Hubungi Kami</h1>
            <p class="mt-2 text-xs text-slate-500">Tim Customer Service kami siap membantu pertanyaan seputar spesifikasi handphone, stok varian, maupun status pengiriman pesanan Anda.</p>

            <div class="mt-6 space-y-4 text-sm">
                <div>
                    <p class="text-xs font-bold uppercase text-slate-400">Email Resmi</p>
                    <p class="font-semibold text-slate-900">{{ $settings['store_email'] ?? 'cs@gadgetstore.id' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase text-slate-400">Telepon / WhatsApp</p>
                    <p class="font-semibold text-slate-900">{{ $settings['store_phone'] ?? '021-5550199' }} / {{ $settings['store_whatsapp'] ?? '6281234567890' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase text-slate-400">Alamat Toko</p>
                    <p class="text-slate-700">{{ $settings['store_address'] ?? 'Jl. Gatot Subroto No. 88, Medan' }}</p>
                </div>
            </div>
        </div>

        <div class="card p-6 lg:col-span-3">
            <h2 class="text-lg font-bold text-slate-900">Kirim Pesan Langsung</h2>
            <form method="POST" action="{{ route('contact.send') }}" class="mt-4 space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="form-input">
                    </div>
                </div>
                <div>
                    <label class="form-label">Subjek Pertanyaan</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required class="form-input" placeholder="Contoh: Ketersediaan stok varian 512GB">
                </div>
                <div>
                    <label class="form-label">Isi Pesan</label>
                    <textarea name="message" rows="4" required class="form-input" placeholder="Tuliskan pertanyaan Anda secara detail...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn-primary">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection