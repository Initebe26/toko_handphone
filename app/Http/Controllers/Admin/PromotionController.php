<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Promotion;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $promotions = Promotion::latest()->paginate(15);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        return view('admin.promotions.form', ['promotion' => new Promotion(['is_active' => true])]);
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $promotion = Promotion::create($validated);
        $this->activityLogService->log('create', 'promotions', "Membuat kode promo {$promotion->code}.", $promotion);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Kode promo berhasil dibuat.');
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $validated = $request->validated();
        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active');

        $promotion->update($validated);
        $this->activityLogService->log('update', 'promotions', "Memperbarui kode promo {$promotion->code}.", $promotion);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Kode promo berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $promotion->delete();
        return back()->with('success', 'Kode promo berhasil dihapus.');
    }
}