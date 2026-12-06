@extends('layouts.store')

@section('title', 'Pembayaran Pesanan ' . $order->order_number)

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-xl font-extrabold text-slate-900">Instruksi Pembayaran</h1>
        <a href="{{ route('orders.show', $order) }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Detail Pesanan &rarr;</a>
    </div>

    <div class="card p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-4">
            <div>
                <p class="text-xs text-slate-500">Nomor Invoice</p>
                <p class="text-lg font-extrabold text-slate-900">{{ $order->order_number }}</p>
            </div>
            <x-status-badge type="payment" :status="$order->payment_status" />
        </div>

        <!-- Nominal & Rekening Tujuan -->
        <div class="mt-6 rounded-xl bg-blue-50 p-5 text-blue-950">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-700">Total Tagihan yang Harus Dibayar</p>
            <p class="mt-1 text-3xl font-extrabold text-blue-700">{{ format_rupiah($order->grand_total) }}</p>

            @if($order->payment?->paymentMethod)
                @php $pm = $order->payment->paymentMethod; @endphp
                <div class="mt-4 border-t border-blue-200 pt-4 text-sm">
                    <p class="font-bold">{{ $pm->name }}</p>
                    @if($pm->account_number)
                        <p class="mt-1">Nomor Rekening / Tujuan: <span class="rounded bg-white px-2 py-0.5 font-mono text-base font-extrabold text-slate-900">{{ $pm->account_number }}</span></p>
                        <p class="mt-0.5 text-xs">Atas Nama: <strong>{{ $pm->account_holder }}</strong></p>
                    @endif
                    @if($pm->instructions)
                        <p class="mt-2 text-xs text-blue-900">{{ $pm->instructions }}</p>
                    @endif
                </div>
            @endif
        </div>

        @if($order->payment?->status === 'rejected' && $order->payment?->rejection_reason)
            <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800">
                <p class="font-bold">Bukti Pembayaran Sebelumnya Ditolak:</p>
                <p class="mt-1">{{ $order->payment->rejection_reason }}</p>
            </div>
        @endif

        <!-- Form Unggah Bukti Transfer -->
        @if(in_array($order->payment_status, ['unpaid', 'failed']))
            <form method="POST" action="{{ route('payment.proof', $order) }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                <h2 class="text-base font-bold text-slate-900">Konfirmasi & Unggah Bukti Pembayaran</h2>

                <div>
                    <label class="form-label">Nama Pemilik Rekening / Akun Pengirim</label>
                    <input type="text" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" required class="form-input" placeholder="Nama pengirim transfer">
                </div>

                <div>
                    <label class="form-label">Nomor Referensi / Berita Transfer (Opsional)</label>
                    <input type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" class="form-input" placeholder="Contoh: TRF-20261206">
                </div>

                <div>
                    <label class="form-label">Foto / Screenshot Bukti Transfer (JPG, PNG, WEBP, Maks 2MB)</label>
                    <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" required class="form-input">
                </div>

                <button type="submit" class="btn-primary w-full !py-3">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        @else
            <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">
                Bukti pembayaran telah diterima. Status pembayaran Anda saat ini: <strong>{{ payment_status_label($order->payment_status) }}</strong>.
            </div>
        @endif
    </div>
</div>
@endsection