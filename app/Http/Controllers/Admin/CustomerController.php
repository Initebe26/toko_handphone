<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $query = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => function ($q) {
                $q->whereNotIn('order_status', ['cancelled', 'failed']);
            }], 'grand_total');

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        abort_if($customer->role !== 'customer', 404);

        $customer->load(['addresses', 'orders' => fn ($q) => $q->latest()]);

        return view('admin.customers.show', compact('customer'));
    }

    public function toggleStatus(User $customer): RedirectResponse
    {
        abort_if($customer->role !== 'customer', 403);

        $customer->update(['is_active' => !$customer->is_active]);
        $statusText = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        $this->activityLogService->log(
            'toggle_customer_status',
            'customers',
            "Akun pelanggan {$customer->email} telah {$statusText}.",
            $customer
        );

        return back()->with('success', "Status akun pelanggan berhasil {$statusText}.");
    }
}