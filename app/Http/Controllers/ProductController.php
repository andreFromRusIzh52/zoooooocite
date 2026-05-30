<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'reviews');

        // Фильтр по категории
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Фильтр по типу животного
        if ($request->filled('animal_type')) {
            $query->where('animal_type', $request->animal_type);
        }

        // Фильтр по бренду
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // Фильтр по возрасту
        if ($request->filled('age_type')) {
            $query->where('age_type', $request->age_type);
        }

        // Фильтр по популярности
        if ($request->filled('popular')) {
            $query->where('is_popular', true);
        }

        // Фильтр по новинкам
        if ($request->filled('new')) {
            $query->where('is_new', true);
        }

        // Сортировка
        switch ($request->get('sort', 'default')) {
            case 'popular':
                $query->orderBy('is_popular', 'desc')->orderBy('created_at', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->appends($request->query());

        // Данные для фильтров
        $categories = Category::orderBy('name')->get();
        $brands = Product::whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand');
        $ageTypes = Product::whereNotNull('age_type')->distinct()->orderBy('age_type')->pluck('age_type');

        $ageLabels = [
            'kitten' => 'Для котят',
            'puppy' => 'Для щенков',
            'adult' => 'Для взрослых',
            'senior' => 'Для пожилых',
        ];

        return view('products.index', compact('products', 'categories', 'brands', 'ageTypes', 'ageLabels'));
    }

    public function show($slug)
    {
        $product = Product::with('category', 'reviews.user')->where('slug', $slug)->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}