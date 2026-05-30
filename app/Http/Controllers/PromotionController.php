<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\Product;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::where('is_active', true)
            ->where('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->orderBy('end_date')
            ->get();

        $saleProducts = Product::whereNotNull('discount_percent')
            ->where('discount_percent', '>', 0)
            ->where('stock_quantity', '>', 0)
            ->with('category')
            ->get();

        return view('promotions.index', compact('promotions', 'saleProducts'));
    }
}