<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddToCartRequest;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    public function index(): View
    {
        $summary = $this->cartService->getCartSummary(auth()->user());
        return view('store.cart.index', $summary);
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $variant = ProductVariant::with('product')->findOrFail($request->integer('product_variant_id'));

        try {
            $this->cartService->addItem(
                auth()->user(),
                $variant,
                $request->integer('quantity', 1)
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', 'Handphone berhasil ditambahkan ke keranjang belanja.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:20']]);

        try {
            $this->cartService->updateItemQuantity(
                auth()->user(),
                $item,
                $request->integer('quantity')
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Jumlah item keranjang diperbarui.');
    }

    public function destroy(CartItem $item): RedirectResponse
    {
        $this->cartService->removeItem(auth()->user(), $item);
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}