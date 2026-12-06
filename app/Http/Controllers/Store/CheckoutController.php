<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\CheckoutRequest;
use App\Models\PaymentMethod;
use App\Models\ShippingMethod;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService
    ) {}

    public function index(): View|RedirectResponse
    {
        $user = auth()->user();
        $summary = $this->cartService->getCartSummary($user);

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda kosong. Silakan pilih produk terlebih dahulu.');
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->get();
        $shippingMethods = ShippingMethod::active()->orderBy('cost_per_kg')->get();
        $paymentMethods = PaymentMethod::active()->get();

        return view('store.checkout.index', array_merge($summary, compact(
            'addresses',
            'shippingMethods',
            'paymentMethods'
        )));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->checkoutService->placeOrder(
                auth()->user(),
                $request->validated()
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('payment.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat! Silakan selesaikan pembayaran.");
    }
}