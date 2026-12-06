<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['items.variant.product.primaryImage', 'payment', 'shipment'])
            ->latest()
            ->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $relations = ['items.variant.product.primaryImage'];

        if (method_exists($order, 'paymentMethod')) {
            $relations[] = 'paymentMethod';
        }
        if (method_exists($order, 'payment')) {
            $relations[] = method_exists(Payment::class, 'paymentMethod')
                ? 'payment.paymentMethod'
                : 'payment';
        }
        if (method_exists($order, 'shipment')) {
            $relations[] = 'shipment.shippingMethod';
        }
        if (method_exists($order, 'statusLogs')) {
            $relations[] = 'statusLogs';
        }
        if (method_exists(OrderItem::class, 'review') && Schema::hasColumn('reviews', 'order_item_id')) {
            $relations[] = 'items.review';
        }

        $order->load($relations);

        return view('store.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        try {
            $this->orderService->cancelOrder($order, $request->user(), $request->input('reason', 'Dibatalkan oleh pelanggan'));
            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        try {
            $this->orderService->updateStatus($order, 'completed', $request->user(), 'Pesanan dikonfirmasi diterima oleh pelanggan');
            return back()->with('success', 'Terima kasih! Pesanan telah selesai.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}