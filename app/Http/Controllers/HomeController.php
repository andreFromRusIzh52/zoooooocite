<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Article;
use App\Models\Promotion;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $popularProducts = Product::with('category')
            ->where('is_popular', true)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $newProducts = Product::with('category')
            ->where('is_new', true)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $categories = Category::whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        $articles = Article::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $promotions = Promotion::where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->where(function ($q) {
                $q->whereDate('end_date', '>=', now())
                  ->orWhereNull('end_date');
            })
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('home', compact('popularProducts', 'newProducts', 'categories', 'articles', 'promotions'));
    }
}