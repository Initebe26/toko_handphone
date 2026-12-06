<?php

use Illuminate\Support\Str;

if (!function_exists('format_rupiah')) {
    function format_rupiah(float|int|string|null $amount, bool $withPrefix = true): string
    {
        $numeric = (float) ($amount ?? 0);
        $formatted = number_format($numeric, 0, ',', '.');
        return $withPrefix ? 'Rp ' . $formatted : $formatted;
    }
}

if (!function_exists('format_weight')) {
    function format_weight(int|float|null $grams): string
    {
        $grams = (int) ($grams ?? 0);
        if ($grams >= 1000) {
            $kg = $grams / 1000;
            return number_format($kg, $grams % 1000 === 0 ? 0 : 2, ',', '.') . ' kg';
        }
        return $grams . ' gram';
    }
}

if (!function_exists('calculate_shipping_weight_kg')) {
    function calculate_shipping_weight_kg(int $totalGrams): int
    {
        if ($totalGrams <= 0) {
            return 1;
        }
        return (int) ceil($totalGrams / 1000);
    }
}

if (!function_exists('order_status_label')) {
    function order_status_label(string $status): string
    {
        return config("store.order_statuses.{$status}", ucfirst(str_replace('_', ' ', $status)));
    }
}

if (!function_exists('payment_status_label')) {
    function payment_status_label(string $status): string
    {
        return config("store.payment_statuses.{$status}", ucfirst(str_replace('_', ' ', $status)));
    }
}

if (!function_exists('order_status_badge_class')) {
    function order_status_badge_class(string $status): string
    {
        return match ($status) {
            'pending_payment' => 'bg-amber-100 text-amber-800 border-amber-200',
            'payment_received' => 'bg-sky-100 text-sky-800 border-sky-200',
            'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
            'packed' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            'shipped' => 'bg-purple-100 text-purple-800 border-purple-200',
            'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
            'failed' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}

if (!function_exists('payment_status_badge_class')) {
    function payment_status_badge_class(string $status): string
    {
        return match ($status) {
            'unpaid' => 'bg-amber-100 text-amber-800 border-amber-200',
            'pending_verification' => 'bg-blue-100 text-blue-800 border-blue-200',
            'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'failed' => 'bg-rose-100 text-rose-800 border-rose-200',
            'refunded' => 'bg-purple-100 text-purple-800 border-purple-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }
}

if (!function_exists('generate_order_number')) {
    function generate_order_number(): string
    {
        $prefix = config('store.invoice_prefix', 'INV');
        $date = now()->format('Ymd');
        $random = strtoupper(Str::random(6));
        return "{$prefix}-{$date}-{$random}";
    }
}