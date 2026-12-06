<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\ProductVariant;
use App\Models\Promotion;
use App\Models\Shipment;
use App\Models\ShippingMethod;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly StockService $stockService,
        private readonly ActivityLogService $activityLogService
    ) {}

    /**
     * Validasi dan hitung potongan kode promo.
     */
    public function evaluatePromo(?string $promoCode, float $subtotal): array
    {
        if (empty(trim((string) $promoCode))) {
            return ['promotion' => null, 'discount' => 0.0];
        }

        $promotion = Promotion::where('code', strtoupper(trim($promoCode)))->first();

        if (!$promotion || !$promotion->isValidFor($subtotal)) {
            throw new RuntimeException('Kode promo tidak valid, sudah kedaluwarsa, atau belum memenuhi minimum belanja.');
        }

        return [
            'promotion' => $promotion,
            'discount' => $promotion->calculateDiscount($subtotal),
        ];
    }

    /**
     * Memproses pesanan baru dari keranjang belanja pelanggan.
     */
    public function placeOrder(User $user, array $data): Order
    {
        $summary = $this->cartService->getCartSummary($user);
        if ($summary['items']->isEmpty()) {
            throw new RuntimeException('Keranjang belanja Anda masih kosong.');
        }

        $address = Address::where('id', $data['address_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        $shippingMethod = ShippingMethod::where('id', $data['shipping_method_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $paymentMethod = PaymentMethod::where('id', $data['payment_method_id'])
            ->where('is_active', true)
            ->firstOrFail();

        return DB::transaction(function () use ($user, $summary, $address, $shippingMethod, $paymentMethod, $data) {
            $subtotal = (float) $summary['subtotal'];
            $totalWeight = max(1, (int) $summary['total_weight_grams']);
            $shippingCost = $shippingMethod->calculateCost($totalWeight);

            $promoResult = $this->evaluatePromo($data['promo_code'] ?? null, $subtotal);
            /** @var Promotion|null $promotion */
            $promotion = $promoResult['promotion'];
            $discountAmount = (float) $promoResult['discount'];

            $grandTotal = max(0, ($subtotal - $discountAmount) + $shippingCost);
            $orderNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'promotion_id' => $promotion?->id,
                'shipping_address_snapshot' => [
                    'label' => $address->label,
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'province' => $address->province,
                    'city' => $address->city,
                    'district' => $address->district,
                    'postal_code' => $address->postal_code,
                    'full_address' => $address->full_address,
                ],
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'total_weight_grams' => $totalWeight,
                'order_status' => 'pending_payment',
                'payment_status' => 'unpaid',
                'customer_notes' => $data['customer_notes'] ?? null,
            ]);

            foreach ($summary['items'] as $cartItem) {
                $variant = ProductVariant::where('id', $cartItem->product_variant_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($variant->stock < $cartItem->quantity) {
                    throw new RuntimeException("Stok untuk {$variant->product?->name} ({$variant->full_variant_name}) tidak mencukupi.");
                }

                $unitPrice = $variant->final_price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name_snapshot' => $variant->product?->name ?? 'Handphone',
                    'variant_name_snapshot' => $variant->full_variant_name,
                    'sku_snapshot' => $variant->sku_variant,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $unitPrice * $cartItem->quantity,
                ]);

                // Kurangi stok secara otomatis & catat di stock_mutations
                $this->stockService->deductStock(
                    $variant,
                    $cartItem->quantity,
                    'Order',
                    $order->id,
                    "Penjualan pesanan {$order->order_number}",
                    $user->id
                );
            }

            if ($promotion) {
                $promotion->increment('used_count');
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method_id' => $paymentMethod->id,
                'amount' => $grandTotal,
                'status' => 'pending',
                'expired_at' => now()->addHours(24),
            ]);

            Shipment::create([
                 'order_id' => $order->id,
                   'shipping_method_id' => $shippingMethod->id,
                 'shipping_cost' => $order->shipping_cost,
                  'status' => 'preparing',
            ]);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $user->id,
                'status_from' => null,
                'status_to' => 'pending_payment',
                'notes' => 'Pesanan berhasil dibuat oleh pelanggan. Menunggu pembayaran.',
            ]);

            // Kosongkan keranjang belanja
            $summary['cart']->items()->delete();

            $this->activityLogService->log(
                'create_order',
                'orders',
                "Pelanggan {$user->name} membuat pesanan baru {$order->order_number} senilai " . format_rupiah($grandTotal) . ".",
                $order,
                $user->id
            );

            return $order;
        });
    }
}