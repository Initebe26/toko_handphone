<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingMethodController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $shippings = ShippingMethod::latest()->paginate(15);
        return view('admin.shipping-methods.index', compact('shippings'));
    }

    public function create(): View
    {
        return view('admin.shipping-methods.form', ['shipping' => new ShippingMethod(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'courier_name' => ['required', 'string', 'max:80'],
            'service_name' => ['required', 'string', 'max:80'],
            'cost_per_kg' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $shipping = ShippingMethod::create($validated);

        $this->activityLogService->log('create', 'shipping_methods', "Menambah kurir {$shipping->full_service_name}.", $shipping);

        return redirect()->route('admin.shipping-methods.index')
            ->with('success', 'Jasa pengiriman berhasil ditambahkan.');
    }

    public function edit(ShippingMethod $shippingMethod): View
    {
        return view('admin.shipping-methods.form', ['shipping' => $shippingMethod]);
    }

    public function update(Request $request, ShippingMethod $shippingMethod): RedirectResponse
    {
        $validated = $request->validate([
            'courier_name' => ['required', 'string', 'max:80'],
            'service_name' => ['required', 'string', 'max:80'],
            'cost_per_kg' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $shippingMethod->update($validated);

        $this->activityLogService->log('update', 'shipping_methods', "Memperbarui kurir {$shippingMethod->full_service_name}.", $shippingMethod);

        return redirect()->route('admin.shipping-methods.index')
            ->with('success', 'Jasa pengiriman berhasil diperbarui.');
    }

    public function destroy(ShippingMethod $shippingMethod): RedirectResponse
    {
        $shippingMethod->delete();
        return back()->with('success', 'Jasa pengiriman berhasil dihapus.');
    }
}