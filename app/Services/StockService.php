<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\StockMutation;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StockService
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    /**
     * Mencatat penambahan stok (Stok Masuk).
     */
    public function addStock(
        ProductVariant $variant,
        int $quantity,
        string $referenceType = 'ManualRestock',
        ?int $referenceId = null,
        ?string $notes = null,
        ?int $userId = null
    ): StockMutation {
        if ($quantity <= 0) {
            throw new RuntimeException('Jumlah penambahan stok harus lebih dari 0.');
        }

        return DB::transaction(function () use ($variant, $quantity, $referenceType, $referenceId, $notes, $userId) {
            $lockedVariant = ProductVariant::where('id', $variant->id)->lockForUpdate()->firstOrFail();
            $stockBefore = $lockedVariant->stock;
            $stockAfter = $stockBefore + $quantity;

            $lockedVariant->update(['stock' => $stockAfter]);

            $mutation = StockMutation::create([
                'product_variant_id' => $lockedVariant->id,
                'user_id' => $userId ?? auth()->id(),
                'type' => 'in',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $notes ?? 'Penambahan stok masuk',
            ]);

            $this->activityLogService->log(
                'stock_in',
                'inventory',
                "Stok masuk +{$quantity} unit untuk varian {$lockedVariant->sku_variant} ({$stockBefore} -> {$stockAfter}).",
                $lockedVariant,
                $userId
            );

            return $mutation;
        });
    }

    /**
     * Mengurangi stok varian secara atomik (Penjualan / Stok Keluar).
     */
    public function deductStock(
        ProductVariant $variant,
        int $quantity,
        string $referenceType = 'Order',
        ?int $referenceId = null,
        ?string $notes = null,
        ?int $userId = null
    ): StockMutation {
        if ($quantity <= 0) {
            throw new RuntimeException('Jumlah pengurangan stok harus lebih dari 0.');
        }

        return DB::transaction(function () use ($variant, $quantity, $referenceType, $referenceId, $notes, $userId) {
            $lockedVariant = ProductVariant::where('id', $variant->id)->lockForUpdate()->firstOrFail();

            if ($lockedVariant->stock < $quantity) {
                throw new RuntimeException("Stok tidak mencukupi untuk varian {$lockedVariant->full_variant_name} (tersisa {$lockedVariant->stock} unit).");
            }

            $stockBefore = $lockedVariant->stock;
            $stockAfter = $stockBefore - $quantity;

            $lockedVariant->update(['stock' => $stockAfter]);

            $mutation = StockMutation::create([
                'product_variant_id' => $lockedVariant->id,
                'user_id' => $userId ?? auth()->id(),
                'type' => 'out',
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $notes ?? 'Pengurangan stok keluar',
            ]);

            if ($referenceType !== 'Order') {
                $this->activityLogService->log(
                    'stock_out',
                    'inventory',
                    "Stok keluar -{$quantity} unit untuk varian {$lockedVariant->sku_variant} ({$stockBefore} -> {$stockAfter}).",
                    $lockedVariant,
                    $userId
                );
            }

            return $mutation;
        });
    }

    /**
     * Penyesuaian stok fisik (Stock Opname / Adjustment).
     */
    public function adjustStock(
        ProductVariant $variant,
        int $actualStock,
        ?string $notes = null,
        ?int $userId = null
    ): StockMutation {
        if ($actualStock < 0) {
            throw new RuntimeException('Stok aktual tidak boleh bernilai negatif.');
        }

        return DB::transaction(function () use ($variant, $actualStock, $notes, $userId) {
            $lockedVariant = ProductVariant::where('id', $variant->id)->lockForUpdate()->firstOrFail();
            $stockBefore = $lockedVariant->stock;
            $diff = $actualStock - $stockBefore;

            $lockedVariant->update(['stock' => $actualStock]);

            $mutation = StockMutation::create([
                'product_variant_id' => $lockedVariant->id,
                'user_id' => $userId ?? auth()->id(),
                'type' => 'adjustment',
                'quantity' => abs($diff),
                'stock_before' => $stockBefore,
                'stock_after' => $actualStock,
                'reference_type' => 'StockOpname',
                'reference_id' => null,
                'notes' => $notes ?? "Penyesuaian stok fisik ({$stockBefore} menjadi {$actualStock})",
            ]);

            $this->activityLogService->log(
                'stock_adjustment',
                'inventory',
                "Penyesuaian stok {$lockedVariant->sku_variant}: {$stockBefore} -> {$actualStock}.",
                $lockedVariant,
                $userId
            );

            return $mutation;
        });
    }
}