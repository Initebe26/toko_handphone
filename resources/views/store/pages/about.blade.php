@extends('layouts.store')

@section('title', 'Tentang Kami')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="card p-8 sm:p-10">
        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">Profil Perusahaan</span>
        <h1 class="mt-3 text-3xl font-extrabold text-slate-900">Tentang {{ $settings['store_name'] ?? config('store.name') }}</h1>
        <p class="mt-2 text-sm font-medium text-blue-600">{{ $settings['store_tagline'] ?? 'Pusat Penjualan Handphone Resmi, Original, & Bergaransi' }}</p>

        <div class="mt-6 space-y-4 text-sm leading-relaxed text-slate-600">
            <p>
                <strong>{{ $settings['store_name'] ?? config('store.name') }}</strong> adalah platform penjualan handphone dan perangkat seluler terpercaya yang menghadirkan unit 100% baru, tersegel resmi, dan memiliki IMEI terdaftar resmi di Kementerian Perindustrian Republik Indonesia.
            </p>
            <p>
                Kami berkomitmen memberikan pengalaman belanja smartphone yang aman, transparan, dan akurat—mulai dari ketersediaan stok per varian warna dan kapasitas RAM/ROM secara real-time, proses verifikasi pembayaran cepat, hingga pengemasan berasuransi ke seluruh wilayah Indonesia.
            </p>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-4 border-t border-slate-200 pt-6 sm:grid-cols-2 text-sm">
            <div>
                <p class="text-xs font-bold uppercase text-slate-400">Alamat Toko & Pusat Distribusi</p>
                <p class="mt-1 font-medium text-slate-800">{{ $settings['store_address'] ?? 'Jl. Gatot Subroto No. 88, Medan, Sumatera Utara' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase text-slate-400">Jam Operasional</p>
                <p class="mt-1 font-medium text-slate-800">{{ $settings['operational_hours'] ?? 'Senin - Minggu, 09.00 - 21.00 WIB' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection