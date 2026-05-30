<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderBy('created_at', 'desc')->get();

        return view('profile.index', compact('user', 'addresses'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return redirect()->route('profile')->with('success', 'Профиль обновлён');
    }

    public function addresses()
    {
        $addresses = Auth::user()->addresses()->orderBy('created_at', 'desc')->get();

        return view('profile.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'city'      => 'required|string|max:100',
            'street'    => 'required|string|max:255',
            'house'     => 'required|string|max:20',
            'apartment' => 'nullable|string|max:20',
        ]);

        $validated['user_id'] = Auth::id();

        Address::create($validated);

        return redirect()->route('profile.addresses')->with('success', 'Адрес добавлен');
    }

    public function deleteAddress($id)
    {
        Address::where('user_id', Auth::id())->findOrFail($id)->delete();

        return redirect()->route('profile.addresses')->with('success', 'Адрес удалён');
    }

    public function login()
    {
        return redirect()->route('login');
    }
}