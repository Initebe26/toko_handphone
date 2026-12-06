<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProductVariantController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function store(VariantRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $existsCombo = $product->variants()
            ->where('color_name', $validated['color_name'])
            ->where('size_or_capacity', $validated['size_or_capacity'])
            ->exists();

        if ($existsCombo) {
            return back()->with('error', 'Kombinasi Warna dan Kapasitas RAM/ROM tersebut sudah ada pada produk ini.');
        }

        DB::transaction(function () use ($product, $validated) {
            $initialStock = (int) ($validated['stock'] ?? 0);

            $variant = $product->variants()->create([
                'sku_variant' => strtoupper($validated['sku_variant']),
                'color_name' => $validated['color_name'],
                'color_hex' => $validated['color_hex'] ?? '#1e293b',
                'size_or_capacity' => $validated['size_or_capacity'],
                'price_adjustment' => $validated['price_adjustment'] ?? 0,
                'stock' => $initialStock,
                'min_stock_alert' => $validated['min_stock_alert'] ?? 5,
                'is_active' => true,
            ]);

            if ($initialStock > 0) {
                StockMutation::create([
                    'product_variant_id' => $variant->id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,
                    'reference_type' => 'InitialVariantStock',
                    'notes' => 'Stok awal varian baru',
                ]);
            }

            $this->activityLogService->log('create_variant', 'products', "Menambah varian {$variant->full_variant_name} pada {$product->name}.", $variant);
        });

        return back()->with('success', 'Varian baru berhasil ditambahkan.');
    }

    public function update(VariantRequest $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validated();

        $variant->update([
            'sku_variant' => strtoupper($validated['sku_variant']),
            'color_name' => $validated['color_name'],
            'color_hex' => $validated['color_hex'] ?? $variant->color_hex,
            'size_or_capacity' => $validated['size_or_capacity'],
            'price_adjustment' => $validated['price_adjustment'] ?? 0,
            'min_stock_alert' => $validated['min_stock_alert'] ?? $variant->min_stock_alert,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->activityLogService->log('update_variant', 'products', "Memperbarui varian {$variant->sku_variant}.", $variant);

        return back()->with('success', 'Data varian berhasil diperbarui.');
    }

    public function destroy(ProductVariant $variant): RedirectResponse
    {
        if ($variant->product->variants()->count() <= 1) {
            return back()->with('error', 'Produk minimal harus memiliki 1 varian aktif.');
        }

        $sku = $variant->sku_variant;
        $variant->delete();

        $this->activityLogService->log('delete_variant', 'products', "Menghapus varian {$sku}.");

        return back()->with('success', 'Varian berhasil dihapus.');
    }
}