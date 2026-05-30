<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('product.category')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('profile.favorites', compact('favorites'));
    }

    public function toggle(Request $request)
    {
        $productId = $request->product_id;

        $existing = Favorite::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            return redirect()->back()->with('success', 'Товар удалён из избранного');
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
            ]);
            return redirect()->back()->with('success', 'Товар добавлен в избранное');
        }
    }
}