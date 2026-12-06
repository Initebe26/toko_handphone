<?php

return [
    'name' => env('APP_NAME', 'GadgetStore ID'),
    'invoice_prefix' => env('STORE_INVOICE_PREFIX', 'INV'),
    'currency' => env('STORE_CURRENCY', 'IDR'),
    'max_upload_kb' => (int) env('STORE_MAX_UPLOAD_KB', 2048),
    'allowed_image_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
    'payment_expiry_hours' => 24,
    'low_stock_default_threshold' => 5,

    'order_statuses' => [
        'pending_payment' => 'Menunggu Pembayaran',
        'payment_received' => 'Pembayaran Diterima',
        'processing' => 'Diproses',
        'packed' => 'Dikemas',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'failed' => 'Gagal',
    ],

    'payment_statuses' => [
        'unpaid' => 'Belum Dibayar',
        'pending_verification' => 'Menunggu Verifikasi',
        'paid' => 'Lunas',
        'failed' => 'Gagal / Ditolak',
        'refunded' => 'Dikembalikan',
    ],

    'payment_types' => [
        'bank_transfer' => 'Transfer Bank',
        'ewallet' => 'E-Wallet',
        'virtual_account' => 'Virtual Account',
        'gateway' => 'Payment Gateway',
    ],
];