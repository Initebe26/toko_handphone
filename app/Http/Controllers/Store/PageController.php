<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $settings = StoreSetting::pluck('value', 'key')->toArray();
        return view('store.pages.about', compact('settings'));
    }

    public function contact(): View
    {
        $settings = StoreSetting::pluck('value', 'key')->toArray();
        return view('store.pages.contact', compact('settings'));
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        return back()->with('success', 'Pesan Anda telah kami terima. Tim Customer Service akan segera menghubungi Anda.');
    }
}