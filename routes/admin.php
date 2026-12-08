<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\StockController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Katalog & Produk
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('brands', BrandController::class)->except(['show']);
        Route::resource('products', ProductController::class);
        Route::delete('/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

        // Varian Produk
        if (class_exists(ProductVariantController::class)) {
            Route::post('/products/{product}/variants', [ProductVariantController::class, 'store'])->name('products.variants.store');
            Route::put('/variants/{variant}', [ProductVariantController::class, 'update'])->name('variants.update');
            Route::delete('/variants/{variant}', [ProductVariantController::class, 'destroy'])->name('variants.destroy');
        }

        // Manajemen Stok & Restock
        // Manajemen Stok & Restock
        if (class_exists(StockController::class)) {
            Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
            Route::post('/stocks', [StockController::class, 'store'])->name('stocks.store');
            Route::post('/stocks/{variant}/adjust', [StockController::class, 'adjust'])->name('stocks.adjust');
        } else {
            Route::get('/stocks', [ProductController::class, 'index'])->name('stocks.index');
        }

        // Manajemen Pesanan & Verifikasi Pembayaran
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::match(['post', 'patch'], '/orders/{order}/verify-payment', [OrderController::class, 'verifyPayment'])->name('orders.verify-payment');
        Route::match(['post', 'patch'], '/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::match(['post', 'patch'], '/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::match(['post', 'patch'], '/orders/{order}/shipment', [OrderController::class, 'updateShipment'])->name('orders.shipment');
        
        // Promo / Voucher
        Route::resource('promotions', PromotionController::class)->except(['show']);
        Route::get('/promos', [PromotionController::class, 'index'])->name('promos.index');

        // Banner Toko
        if (class_exists(BannerController::class)) {
            Route::resource('banners', BannerController::class)->except(['show']);
        } else {
            Route::get('/banners', [DashboardController::class, 'index'])->name('banners.index');
        }

        // Metode Pembayaran
        if (class_exists(PaymentMethodController::class)) {
            Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);
        } else {
            Route::get('/payment-methods', [DashboardController::class, 'index'])->name('payment-methods.index');
        }

        // Jasa Pengiriman
        Route::resource('shipping-methods', ShippingMethodController::class)->except(['show']);

        // Ulasan & Pelanggan
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/toggle', [ReviewController::class, 'toggleVisibility'])->name('reviews.toggle');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/{user}', [CustomerController::class, 'show'])->name('customers.show');
        Route::patch('/customers/{user}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::patch('/customers/{user}/toggle-active', [CustomerController::class, 'toggleActive'])->name('customers.toggle-active');

        // Laporan Penjualan & Laporan Stok
        Route::get('/reports', [ReportController::class, 'sales'])->name('reports.index');
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/sales/pdf', [ReportController::class, 'sales'])->name('reports.sales.pdf');
        Route::get('/reports/sales/excel', [ReportController::class, 'sales'])->name('reports.sales.excel');
        Route::get('/reports/stocks/pdf', [ReportController::class, 'exportStocksPdf'])->name('reports.stocks.pdf');
        Route::get('/reports/stocks/excel', [ReportController::class, 'exportStocksExcel'])->name('reports.stocks.excel');

        Route::get('/reports/stocks', [ReportController::class, 'stocks'])->name('reports.stocks');
        Route::get('/reports/export', [ReportController::class, 'exportSales'])->name('reports.export');

        // Log Aktivitas Admin
        if (class_exists(ActivityLogController::class)) {
            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        } else {
            Route::get('/activity-logs', [DashboardController::class, 'index'])->name('activity-logs.index');
        }

        // Pengaturan Toko
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });