@extends('layouts.store')

@section('title', 'Wishlist Saya')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-extrabold text-slate-900">Handphone Favorit (Wishlist)</h1>

    @if($wishlists->isEmpty())
        <div class="card mt-6 p-12 text-center">
            <p class="text-base font-bold text-slate-800">Daftar favorit Anda masih kosong</p>
            <p class="mt-1 text-xs text-slate-500">Simpan smartphone incaran Anda agar mudah ditemukan kembali.</p>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-4 text-xs">Jelajahi Katalog</a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($wishlists as $wish)
                @if($wish->product)
                    <x-product-card :product="$wish->product" />
                @endif
            @endforeach
        </div>
        <div class="mt-6">{{ $wishlists->links() }}</div>
    @endif
</div>
@endsection