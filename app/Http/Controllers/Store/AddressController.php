<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('store.account.addresses', compact('addresses'));
    }

    public function store(AddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $isDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        DB::transaction(function () use ($user, $data, $isDefault) {
            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create(array_merge($data, [
                'is_default' => $isDefault,
            ]));
        });

        return back()->with('success', 'Alamat pengiriman baru berhasil ditambahkan.');
    }

    public function update(AddressRequest $request, Address $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $data = $request->validated();
        $isDefault = $request->boolean('is_default');

        DB::transaction(function () use ($request, $address, $data, $isDefault) {
            if ($isDefault) {
                $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update(array_merge($data, [
                'is_default' => $isDefault ? true : $address->is_default,
            ]));
        });

        return back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function setDefault(Request $request, Address $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diubah.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $nextAddress = $request->user()->addresses()->first();
            $nextAddress?->update(['is_default' => true]);
        }

        return back()->with('success', 'Alamat pengiriman berhasil dihapus.');
    }
}