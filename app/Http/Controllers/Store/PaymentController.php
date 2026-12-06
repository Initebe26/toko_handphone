<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function show(Order $order): View
    {
        abort_if($order->user_id !== auth()->id(), 403);

        $order->load(['payment.paymentMethod', 'items']);
        return view('store.payment.show', compact('order'));
    }

    public function submitProof(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->user_id !== auth()->id(), 403);

        $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'transaction_reference' => ['nullable', 'string', 'max:120'],
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'proof_image.required' => 'Silakan unggah foto/screenshot bukti transfer pembayaran.',
        ]);

        try {
            $this->paymentService->submitManualProof(
                $order,
                $request->file('proof_image'),
                $request->string('sender_name'),
                $request->input('transaction_reference')
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Admin akan segera memverifikasi pembayaran Anda.');
    }
}