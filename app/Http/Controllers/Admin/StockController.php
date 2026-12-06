<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockMutationRequest;
use App\Models\ProductVariant;
use App\Models\StockMutation;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class StockController extends Controller
{
    public function __construct(
        private readonly StockService $stockService
    ) {}

    public function index(Request $request): View
    {
        $variants = ProductVariant::with('product')
            ->orderBy('stock', 'asc')
            ->get();

        $mutationsQuery = StockMutation::with(['variant.product', 'user'])->latest();

        if ($request->filled('type')) {
            $mutationsQuery->where('type', $request->string('type'));
        }

        if ($request->filled('variant_id')) {
            $mutationsQuery->where('product_variant_id', $request->integer('variant_id'));
        }

        $mutations = $mutationsQuery->paginate(15)->withQueryString();

        return view('admin.stocks.index', compact('variants', 'mutations'));
    }

    public function store(StockMutationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $variant = ProductVariant::findOrFail($validated['product_variant_id']);
        $quantity = (int) $validated['quantity'];
        $notes = $validated['notes'] ?? null;

        try {
            match ($validated['type']) {
                'in' => $this->stockService->addStock($variant, $quantity, 'ManualRestock', null, $notes),
                'out' => $this->stockService->deductStock($variant, $quantity, 'ManualOut', null, $notes),
                'adjustment' => $this->stockService->adjustStock($variant, $quantity, $notes),
            };
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Mutasi stok berhasil dicatat.');
    }
}