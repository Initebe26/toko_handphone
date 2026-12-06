<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private readonly Collection $orders
    ) {}

    public function collection(): Collection
    {
        return $this->orders;
    }

    public function headings(): array
    {
        return [
            'No. Pesanan',
            'Tanggal Transaksi',
            'Pelanggan',
            'Email',
            'Metode Pembayaran',
            'Status Pembayaran',
            'Status Pesanan',
            'Subtotal (Rp)',
            'Diskon (Rp)',
            'Ongkos Kirim (Rp)',
            'Total Bayar (Rp)',
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_number,
            $order->created_at->format('d/m/Y H:i'),
            $order->user?->name ?? '-',
            $order->user?->email ?? '-',
            $order->payment?->paymentMethod?->name ?? '-',
            payment_status_label($order->payment_status),
            order_status_label($order->order_status),
            (float) $order->subtotal,
            (float) $order->discount_amount,
            (float) $order->shipping_cost,
            (float) $order->grand_total,
        ];
    }
}