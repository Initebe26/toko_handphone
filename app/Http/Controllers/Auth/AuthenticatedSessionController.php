<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\ActivityLogService;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $guestSessionId = $request->session()->getId();

        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();

        if ($user->isAdmin()) {
            $this->activityLogService->log(
                'login',
                'auth',
                "Admin {$user->name} berhasil masuk ke sistem.",
                $user,
                $user->id
            );

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        // Sinkronisasi keranjang tamu ke keranjang akun pelanggan jika CartService sudah tersedia
        if (class_exists(CartService::class)) {
            app(CartService::class)->mergeGuestCartToUser($guestSessionId, $user->id);
        }

        return redirect()->intended(route('home'))
            ->with('success', "Selamat datang, {$user->name}!");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && $user->isAdmin()) {
            $this->activityLogService->log(
                'logout',
                'auth',
                "Admin {$user->name} keluar dari sistem.",
                $user,
                $user->id
            );
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}