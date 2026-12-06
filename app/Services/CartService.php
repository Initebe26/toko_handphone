<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CartService
{
    /**
     * Mengambil atau membuat keranjang aktif milik pelanggan.
     */
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    /**
     * Menambahkan varian handphone ke keranjang belanja.
     */
    public function addItem(User $user, ProductVariant $variant, int $quantity = 1): CartItem
    {
        if (!$variant->is_active || !$variant->product?->is_active) {
            throw new RuntimeException('Produk atau varian handphone ini sedang tidak tersedia.');
        }

        if ($quantity <= 0) {
            throw new RuntimeException('Jumlah pembelian minimal 1 unit.');
        }

        return DB::transaction(function () use ($user, $variant, $quantity) {
            $cart = $this->getOrCreateCart($user);
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_variant_id', $variant->id)
                ->first();

            $newQty = ($existingItem ? $existingItem->quantity : 0) + $quantity;

            if ($variant->stock < $newQty) {
                throw new RuntimeException("Stok tidak mencukupi. Maksimal tersedia {$variant->stock} unit untuk varian {$variant->full_variant_name}.");
            }

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $newQty,
                    'price_snapshot' => $variant->final_price,
                ]);
                return $existingItem->fresh();
            }

            return CartItem::create([
                'cart_id' => $cart->id,
                'product_variant_id' => $variant->id,
                'quantity' => $newQty,
                'price_snapshot' => $variant->final_price,
            ]);
        });
    }

    /**
     * Memperbarui jumlah unit item di keranjang.
     */
    public function updateItemQuantity(User $user, CartItem $item, int $quantity): void
    {
        abort_if($item->cart?->user_id !== $user->id, 403);

        if ($quantity <= 0) {
            $item->delete();
            return;
        }

        $variant = $item->variant;
        if (!$variant || $variant->stock < $quantity) {
            $avail = $variant?->stock ?? 0;
            throw new RuntimeException("Stok tersedia hanya {$avail} unit.");
        }

        $item->update([
            'quantity' => $quantity,
            'price_snapshot' => $variant->final_price,
        ]);
    }

    /**
     * Menghapus item dari keranjang.
     */
    public function removeItem(User $user, CartItem $item): void
    {
        abort_if($item->cart?->user_id !== $user->id, 403);
        $item->delete();
    }

    /**
     * Mengambil ringkasan isi keranjang beserta sinkronisasi harga terbaru.
     */
    public function getCartSummary(User $user): array
    {
        $cart = $this->getOrCreateCart($user);
        $items = $cart->items()
            ->with(['variant.product.primaryImage', 'variant.product.brand'])
            ->get();

        $subtotal = 0;
        $totalWeightGrams = 0;
        $totalItems = 0;

        foreach ($items as $item) {
            if ($item->variant && $item->variant->product) {
                $currentPrice = $item->variant->final_price;
                if ((float) $item->price_snapshot !== $currentPrice) {
                    $item->update(['price_snapshot' => $currentPrice]);
                }
                $subtotal += $currentPrice * $item->quantity;
                $totalWeightGrams += ($item->variant->product->weight_grams ?? 500) * $item->quantity;
                $totalItems += $item->quantity;
            }
        }

        return [
            'cart' => $cart,
            'items' => $items,
            'subtotal' => $subtotal,
            'total_weight_grams' => $totalWeightGrams,
            'total_items' => $totalItems,
        ];
    }
    /**
     * Menggabungkan keranjang sesi tamu (guest) ke keranjang akun pelanggan setelah login.
     */
    public function mergeGuestCartToUser(string $guestSessionId, int $userId): void
    {
        $guestCart = Cart::where('session_id', $guestSessionId)
            ->whereNull('user_id')
            ->with('items.variant')
            ->first();

        if (!$guestCart || $guestCart->items->isEmpty()) {
            return;
        }

        $user = User::find($userId);
        if (!$user) {
            return;
        }

        DB::transaction(function () use ($guestCart, $user) {
            foreach ($guestCart->items as $guestItem) {
                if ($guestItem->variant && $guestItem->variant->stock > 0) {
                    $qty = min($guestItem->quantity, $guestItem->variant->stock);
                    $this->addItem($user, $guestItem->variant, $qty);
                }
            }

            $guestCart->items()->delete();
            $guestCart->delete();
        });
    }
}