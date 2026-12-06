<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ActivityLogService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly PaymentService $paymentService,
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $query = Order::with(['user', 'payment.paymentMethod', 'shipment.shippingMethod']);

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->string('order_status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status'));
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'user',
            'promotion',
            'items.product.primaryImage',
            'statusHistories.changer',
            'payment.paymentMethod',
            'payment.verifier',
            'shipment.shippingMethod',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'order_status' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            if ($request->filled('admin_notes')) {
                $order->update(['admin_notes' => $request->input('admin_notes')]);
            }

            $this->orderService->transitionStatus(
                $order,
                $request->string('order_status'),
                $request->input('notes')
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:decision,reject', 'nullable', 'string', 'max:300'],
        ], [
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi jika bukti pembayaran ditolak.',
        ]);

        try {
            $this->paymentService->verifyByAdmin(
                $order,
                $request->string('decision'),
                $request->input('rejection_reason')
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $msg = $request->input('decision') === 'approve'
            ? 'Pembayaran berhasil diverifikasi dan status pesanan diperbarui.'
            : 'Bukti pembayaran ditolak. Pelanggan dapat mengunggah ulang bukti baru.';

        return back()->with('success', $msg);
    }

    public function updateShipment(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'tracking_number' => ['required', 'string', 'max:100'],
            'shipment_status' => ['required', 'in:preparing,shipped,in_transit,delivered'],
        ]);

        $shipment = $order->shipment;
        if (!$shipment) {
            return back()->with('error', 'Data pengiriman pesanan tidak ditemukan.');
        }

        $shipmentStatus = $request->string('shipment_status');
        $updateData = [
            'tracking_number' => strtoupper($request->string('tracking_number')->trim()),
            'status' => $shipmentStatus,
        ];

        if ($shipmentStatus === 'shipped' && is_null($shipment->shipped_at)) {
            $updateData['shipped_at'] = now();
        }
        if ($shipmentStatus === 'delivered' && is_null($shipment->delivered_at)) {
            $updateData['delivered_at'] = now();
        }

        $shipment->update($updateData);

        // Otomatis ubah status pesanan menjadi 'shipped' jika masih diproses/dikemas
        if (in_array($shipmentStatus, ['shipped', 'in_transit'], true)
            && in_array($order->order_status, ['payment_received', 'processing', 'packed'], true)) {
            $this->orderService->transitionStatus(
                $order,
                'shipped',
                "Paket dikirim dengan nomor resi: {$updateData['tracking_number']}"
            );
        }

        $this->activityLogService->log(
            'update_shipment',
            'shipments',
            "Memperbarui pengiriman pesanan {$order->order_number} (Resi: {$updateData['tracking_number']}).",
            $order
        );

        return back()->with('success', 'Nomor resi dan status pengiriman berhasil disimpan.');
    }
}