<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Article;
use App\Models\Promotion;
use App\Models\Tag;
use App\Models\Review;
use App\Models\User;
use App\Models\PromoCode;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
   public function dashboard()
{
    $stats = [
        'products'   => Product::count(),
        'categories' => Category::count(),
        'orders'     => Order::count(),
        'users'      => User::where('role', 'user')->count(),
        'reviews'    => Review::where('is_approved', false)->count(),
    ];

    $recentOrders  = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();
    $recentReviews = Review::with('user', 'product')->orderBy('created_at', 'desc')->take(5)->get();

    return view('admin.dashboard', compact('stats', 'recentOrders', 'recentReviews'));
}

    // ========== ТОВАРЫ ==========

    public function products()
    {
        $products   = Product::with('category')->orderBy('created_at', 'desc')->paginate(20);
        $categories = Category::orderBy('name')->get();

        return view('admin.products', compact('products', 'categories'));
    }

    public function productStore(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'slug'            => 'nullable|string|max:255|unique:products,slug',
            'category_id'     => 'required|exists:categories,id',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'image'           => 'nullable|string|max:255',
            'brand'           => 'nullable|string|max:255',
            'animal_type'     => 'nullable|string|max:255',
            'age_type'        => 'nullable|string|max:255',
            'discount_percent'=> 'nullable|integer|min:0|max:100',
            'is_popular'      => 'nullable',
            'is_new'          => 'nullable',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        $validated['is_popular'] = $request->boolean('is_popular', false);
        $validated['is_new']     = $request->boolean('is_new', false);

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Товар добавлен');
    }

    public function productEditData($id)
    {
        $product = Product::findOrFail($id);

        return response()->json([
            'name'             => $product->name,
            'slug'             => $product->slug,
            'category_id'      => $product->category_id,
            'price'            => $product->price,
            'stock'            => $product->stock,
            'brand'            => $product->brand,
            'animal_type'      => $product->animal_type,
            'age_type'         => $product->age_type,
            'discount_percent' => $product->discount_percent ?? 0,
            'is_popular'       => $product->is_popular,
            'is_new'           => $product->is_new,
            'image'            => $product->image,
            'description'      => $product->description,
        ]);
    }

    public function productUpdate(Request $request, $id)
    {
        $product   = Product::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'slug'            => 'nullable|string|max:255|unique:products,slug,' . $id,
            'category_id'     => 'required|exists:categories,id',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'image'           => 'nullable|string|max:255',
            'brand'           => 'nullable|string|max:255',
            'animal_type'     => 'nullable|string|max:255',
            'age_type'        => 'nullable|string|max:255',
            'discount_percent'=> 'nullable|integer|min:0|max:100',
            'is_popular'      => 'nullable',
            'is_new'          => 'nullable',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        $validated['is_popular'] = $request->boolean('is_popular', false);
        $validated['is_new']     = $request->boolean('is_new', false);

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Товар обновлён');
    }

    public function productDelete($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('admin.products')->with('success', 'Товар удалён');
    }

    // ========== КАТЕГОРИИ ==========

    public function categories()
    {
        $categories    = Category::withCount('products')->orderBy('name')->get();
        $allCategories = Category::orderBy('name')->get();

        return view('admin.categories', compact('categories', 'allCategories'));
    }

    public function categoryStore(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id',
            'image'     => 'nullable|string|max:255',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        Category::create($validated);

        return redirect()->route('admin.categories')->with('success', 'Категория добавлена');
    }

    public function categoryUpdate(Request $request, $id)
    {
        $category  = Category::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'slug'      => 'nullable|string|max:255|unique:categories,slug,' . $id,
            'parent_id' => 'nullable|exists:categories,id',
            'image'     => 'nullable|string|max:255',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . time();
        }

        $category->update($validated);

        return redirect()->route('admin.categories')->with('success', 'Категория обновлена');
    }

    public function categoryDelete($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()->route('admin.categories')->with('success', 'Категория удалена');
    }

    // ========== ЗАКАЗЫ ==========

    public function orders()
    {
        $orders = Order::with('user', 'items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.orders', compact('orders'));
    }

    public function orderUpdate(Request $request, $id)
    {
        $order = Order::findOrFail($id);
    
        $validated = $request->validate([
            'status' => 'required|in:new,pending,processing,shipped,completed,cancelled,refunded',
        ]);
    
        $order->status = $validated['status'];
        $order->save();
    
        return redirect()->route('admin.orders')->with('success', 'Статус заказа #' . $id . ' обновлён');
    }

    // ========== СТАТЬИ ==========

    public function articles()
    {
        $articles = Article::orderBy('created_at', 'desc')->paginate(15);
        $tags     = Tag::orderBy('name')->get();

        return view('admin.articles', compact('articles', 'tags'));
    }

    public function articleStore(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:articles,slug',
            'content' => 'required|string',
            'image'   => 'nullable|string|max:255',
            'tags'    => 'nullable|array',
            'tags.*'  => 'exists:tags,id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $article = Article::create($validated);

        if (!empty($validated['tags'])) {
            $article->tags()->attach($validated['tags']);
        }

        return redirect()->route('admin.articles')->with('success', 'Статья добавлена');
    }

    public function articleEditData($id)
    {
        $article = Article::findOrFail($id);

        return response()->json([
            'content' => $article->content,
            'image'   => $article->image,
            'tag_ids' => $article->tags->pluck('id')->toArray(),
        ]);
    }

    public function articleUpdate(Request $request, $id)
    {
        $article  = Article::findOrFail($id);

        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:articles,slug,' . $id,
            'content' => 'required|string',
            'image'   => 'nullable|string|max:255',
            'tags'    => 'nullable|array',
            'tags.*'  => 'exists:tags,id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $article->update($validated);

        if (!empty($validated['tags'])) {
            $article->tags()->sync($validated['tags']);
        } else {
            $article->tags()->detach();
        }

        return redirect()->route('admin.articles')->with('success', 'Статья обновлена');
    }

    public function articleDelete($id)
    {
        Article::findOrFail($id)->delete();

        return redirect()->route('admin.articles')->with('success', 'Статья удалена');
    }

    // ========== АКЦИИ ==========

    public function promotions()
    {
        $promotions = Promotion::orderBy('created_at', 'desc')->paginate(15);
        $tags       = Tag::orderBy('name')->get();

        return view('admin.promotions', compact('promotions', 'tags'));
    }

    public function promotionStore(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'slug'       => 'nullable|string|max:255|unique:promotions,slug',
            'content'    => 'required|string',
            'image'      => 'nullable|string|max:255',
            'discount'   => 'nullable|integer|min:0|max:100',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'tags'       => 'nullable|array',
            'tags.*'     => 'exists:tags,id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $promotion = Promotion::create($validated);

        if (!empty($validated['tags'])) {
            $promotion->tags()->attach($validated['tags']);
        }

        return redirect()->route('admin.promotions')->with('success', 'Акция добавлена');
    }

    public function promotionUpdate(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'slug'       => 'nullable|string|max:255|unique:promotions,slug,' . $id,
            'content'    => 'required|string',
            'image'      => 'nullable|string|max:255',
            'discount'   => 'nullable|integer|min:0|max:100',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date',
            'tags'       => 'nullable|array',
            'tags.*'     => 'exists:tags,id',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        $promotion->update($validated);

        if (!empty($validated['tags'])) {
            $promotion->tags()->sync($validated['tags']);
        } else {
            $promotion->tags()->detach();
        }

        return redirect()->route('admin.promotions')->with('success', 'Акция обновлена');
    }

    public function promotionDelete($id)
    {
        Promotion::findOrFail($id)->delete();

        return redirect()->route('admin.promotions')->with('success', 'Акция удалена');
    }

    // ========== ТЕГИ ==========

    public function tagStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);

        Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->back()->with('success', 'Тег добавлен');
    }

    public function tagDelete($id)
    {
        Tag::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Тег удалён');
    }

    // ========== ОТЗЫВЫ ==========

    public function reviews()
    {
        $reviews = Review::with('user', 'product')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.reviews', compact('reviews'));
    }

    public function reviewApprove($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews')->with('success', 'Отзыв опубликован');
    }

    public function reviewReject($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => false]);

        return redirect()->route('admin.reviews')->with('success', 'Отзыв отклонён');
    }

    public function reviewDelete($id)
    {
        Review::findOrFail($id)->delete();

        return redirect()->route('admin.reviews')->with('success', 'Отзыв удалён');
    }

    // ========== ПОЛЬЗОВАТЕЛИ ==========

    public function users()
    {
        $users = User::where('role', '!=', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function userBlock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'blocked']);

        return redirect()->route('admin.users')->with('success', 'Пользователь заблокирован');
    }

    public function userUnblock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'user']);

        return redirect()->route('admin.users')->with('success', 'Пользователь разблокирован');
    }

    // ========== ПРОМОКОДЫ ==========

    public function promoCodes()
    {
        $promoCodes = PromoCode::orderBy('created_at', 'desc')->paginate(15);

        return view('admin.promo-codes', compact('promoCodes'));
    }

    public function promoCodeStore(Request $request)
    {
        $validated = $request->validate([
            'code'       => 'required|string|max:255|unique:promo_codes,code',
            'discount'   => 'required|integer|min:1|max:100',
            'max_uses'   => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        PromoCode::create($validated);

        return redirect()->route('admin.promo-codes')->with('success', 'Промокод добавлен');
    }

    public function promoCodeDelete($id)
    {
        PromoCode::findOrFail($id)->delete();

        return redirect()->route('admin.promo-codes')->with('success', 'Промокод удалён');
    }

    // ========== НАСТРОЙКИ ==========

    public function settings()
    {
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $fields = [
            'site_name',
            'site_description',
            'contact_phone',
            'contact_phone_raw',
            'contact_email',
            'contact_address',
            'contact_working_hours',
            'social_vk',
            'social_tg',
            'social_instagram',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                SiteSetting::set($field, $request->input($field));
            }
        }

        return redirect()->route('admin.settings')->with('success', 'Настройки сохранены');
    }
}