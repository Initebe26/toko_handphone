<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Menyelesaikan rentang tanggal berdasarkan preset periode atau tanggal kustom.
     */
    public function resolveDateRange(array $filters): array
    {
        $period = $filters['period'] ?? 'monthly';
        $now = Carbon::now();

        return match ($period) {
            'daily' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'weekly' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'monthly' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'yearly' => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'custom' => [
                !empty($filters['start_date']) ? Carbon::parse($filters['start_date'])->startOfDay() : $now->copy()->startOfMonth(),
                !empty($filters['end_date']) ? Carbon::parse($filters['end_date'])->endOfDay() : $now->copy()->endOfDay(),
            ],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        };
    }

    /**
     * Query dasar pesanan terfilter untuk laporan penjualan.
     */
    public function buildSalesQuery(array $filters): Builder
    {
        [$startDate, $endDate] = $this->resolveDateRange($filters);

        $query = Order::with(['user', 'payment.paymentMethod', 'items.product'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if (!empty($filters['order_status'])) {
            $query->where('order_status', $filters['order_status']);
        }

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (!empty($filters['payment_method_id'])) {
            $query->whereHas('payment', function (Builder $q) use ($filters) {
                $q->where('payment_method_id', $filters['payment_method_id']);
            });
        }

        if (!empty($filters['customer_id'])) {
            $query->where('user_id', $filters['customer_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->whereHas('items.product', function (Builder $q) use ($filters) {
                $q->where('category_id', $filters['category_id']);
            });
        }

        if (!empty($filters['product_id'])) {
            $query->whereHas('items', function (Builder $q) use ($filters) {
                $q->where('product_id', $filters['product_id']);
            });
        }

        return $query->latest();
    }

    /**
     * Mengambil ringkasan finansial & analitik terlaris berdasarkan filter aktif.
     */
    public function getSalesSummary(array $filters): array
    {
        [$startDate, $endDate] = $this->resolveDateRange($filters);
        $baseQuery = $this->buildSalesQuery($filters);

        // Pesanan valid (tidak termasuk cancelled & failed untuk omzet bersih)
        $validOrdersQuery = (clone $baseQuery)->whereNotIn('order_status', ['cancelled', 'failed']);

        $grossRevenue = (float) (clone $validOrdersQuery)->sum('subtotal');
        $totalDiscount = (float) (clone $validOrdersQuery)->sum('discount_amount');
        $totalShipping = (float) (clone $validOrdersQuery)->sum('shipping_cost');
        $netRevenue = (float) (clone $validOrdersQuery)->sum('grand_total');
        $totalTransactions = (int) (clone $baseQuery)->count();
        $cancelledCount = (int) (clone $baseQuery)->whereIn('order_status', ['cancelled', 'failed'])->count();

        // Top 5 Produk Terlaris
        $topProducts = OrderItem::select(
                'product_id',
                'product_name_snapshot',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->whereHas('order', function (Builder $q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                  ->whereNotIn('order_status', ['cancelled', 'failed']);
            })
            ->groupBy('product_id', 'product_name_snapshot')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Top 5 Kategori Terlaris
        $topCategories = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereNotIn('orders.order_status', ['cancelled', 'failed'])
            ->select(
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_sales')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Top 5 Pelanggan dengan Transaksi Terbanyak
        $topCustomers = Order::join('users', 'orders.user_id', '=', 'users.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereNotIn('orders.order_status', ['cancelled', 'failed'])
            ->select(
                'users.id',
                'users.name',
                'users.email',
                DB::raw('COUNT(orders.id) as order_count'),
                DB::raw('SUM(orders.grand_total) as total_spent')
            )
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'gross_revenue' => $grossRevenue,
            'total_discount' => $totalDiscount,
            'total_shipping' => $totalShipping,
            'net_revenue' => $netRevenue,
            'total_transactions' => $totalTransactions,
            'cancelled_count' => $cancelledCount,
            'top_products' => $topProducts,
            'top_categories' => $topCategories,
            'top_customers' => $topCustomers,
        ];
    }

    /**
     * Query laporan inventaris / stok varian handphone.
     */
    public function buildStockQuery(array $filters): Builder
    {
        $query = ProductVariant::with(['product.category', 'product.brand']);

        if (!empty($filters['category_id'])) {
            $query->whereHas('product', fn (Builder $q) => $q->where('category_id', $filters['category_id']));
        }

        if (!empty($filters['brand_id'])) {
            $query->whereHas('product', fn (Builder $q) => $q->where('brand_id', $filters['brand_id']));
        }

        if (!empty($filters['stock_status'])) {
            if ($filters['stock_status'] === 'out') {
                $query->where('stock', '<=', 0);
            } elseif ($filters['stock_status'] === 'low') {
                $query->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock_alert');
            } elseif ($filters['stock_status'] === 'available') {
                $query->whereColumn('stock', '>', 'min_stock_alert');
            }
        }

        return $query->orderBy('stock', 'asc');
    }
}