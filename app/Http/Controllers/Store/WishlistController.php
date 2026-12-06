<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlists = auth()->user()
            ->wishlists()
            ->with(['product.brand', 'product.category', 'product.primaryImage', 'product.variants'])
            ->latest()
            ->paginate(12);

        return view('store.account.wishlist', compact('wishlists'));
    }

    public function toggle(Product $product): RedirectResponse
    {
        $user = auth()->user();
        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Produk dihapus dari daftar favorit.');
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk ditambahkan ke daftar favorit.');
    }
}