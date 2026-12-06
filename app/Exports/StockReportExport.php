<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        private readonly Collection $variants
    ) {}

    public function collection(): Collection
    {
        return $this->variants;
    }

    public function headings(): array
    {
        return [
            'SKU Varian',
            'Nama Handphone',
            'Merek',
            'Kategori',
            'Warna',
            'Kapasitas RAM/ROM',
            'Harga Jual (Rp)',
            'Stok Tersedia',
            'Batas Minimum',
            'Status Stok',
        ];
    }

    public function map($variant): array
    {
        $status = 'Aman';
        if ($variant->stock <= 0) {
            $status = 'Habis';
        } elseif ($variant->stock <= $variant->min_stock_alert) {
            $status = 'Hampir Habis';
        }

        return [
            $variant->sku_variant,
            $variant->product?->name ?? '-',
            $variant->product?->brand?->name ?? '-',
            $variant->product?->category?->name ?? '-',
            $variant->color_name,
            $variant->size_or_capacity,
            $variant->final_price,
            $variant->stock,
            $variant->min_stock_alert,
            $status,
        ];
    }
}