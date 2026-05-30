<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        return view('reviews.index');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_id' => 'nullable|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:1000',
        ]);

        $alreadyReviewed = Review::where('product_id', $request->product_id)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Вы уже оставили отзыв на этот товар.');
        }

        Review::create([
            'product_id' => $request->product_id,
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'rating' => $request->rating,
            'text' => $request->text,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Отзыв успешно отправлен!');
    }

    public function storeStore(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:1000',
        ]);

        $alreadyReviewed = Review::whereNull('product_id')
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'Вы уже оставили отзыв о магазине.');
        }

        Review::create([
            'product_id' => null,
            'user_id' => auth()->id(),
            'order_id' => null,
            'rating' => $request->rating,
            'text' => $request->text,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Отзыв о магазине успешно отправлен!');
    }
}