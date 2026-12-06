<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = (float) Order::whereNotIn('order_status', ['cancelled', 'failed'])
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $todayRevenue = (float) Order::whereDate('created_at', today())
            ->whereNotIn('order_status', ['cancelled', 'failed'])
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        $pendingOrdersCount = Order::whereIn('order_status', ['pending_payment', 'payment_received', 'processing'])->count();
        $pendingVerificationCount = Order::where('payment_status', 'pending_verification')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();

        $lowStockVariants = ProductVariant::with('product')
            ->whereColumn('stock', '<=', 'min_stock_alert')
            ->orderBy('stock', 'asc')
            ->limit(8)
            ->get();

        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->limit(8)
            ->get();

        // Data grafik penjualan 6 bulan terakhir
        $monthlySales = Order::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('SUM(grand_total) as revenue'),
                DB::raw('COUNT(id) as total_orders')
            )
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->whereNotIn('order_status', ['cancelled', 'failed'])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'todayRevenue',
            'pendingOrdersCount',
            'pendingVerificationCount',
            'totalCustomers',
            'totalProducts',
            'lowStockVariants',
            'recentOrders',
            'monthlySales'
        ));
    }
}