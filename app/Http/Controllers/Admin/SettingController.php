<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $settings = StoreSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'store_tagline' => ['nullable', 'string', 'max:200'],
            'store_email' => ['required', 'email', 'max:150'],
            'store_phone' => ['required', 'string', 'max:30'],
            'store_whatsapp' => ['required', 'string', 'max:30'],
            'store_address' => ['required', 'string', 'max:500'],
            'operational_hours' => ['required', 'string', 'max:120'],
        ]);

        foreach ($validated as $key => $value) {
            StoreSetting::setValue($key, $value, in_array($key, ['store_name', 'store_tagline']) ? 'general' : 'contact');
        }

        $this->activityLogService->log('update_settings', 'settings', 'Memperbarui konfigurasi informasi toko.');

        return back()->with('success', 'Konfigurasi toko berhasil disimpan.');
    }
}