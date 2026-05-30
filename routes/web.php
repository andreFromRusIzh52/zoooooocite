<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Главная
Route::get('/', [HomeController::class, 'index'])->name('home');

// Войти
Route::get('/login', [ProfileController::class, 'login'])->name('login');

// О нас
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Контакты
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');

// Каталог товаров
Route::get('/catalog', [ProductController::class, 'index'])->name('catalog');
Route::get('/catalog/{slug}', [ProductController::class, 'show'])->name('product.show');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/promo', [CartController::class, 'applyPromo'])->name('cart.promo');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

// Заказы
Route::get('/order/{id}/success', [OrderController::class, 'success'])->name('order.success');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index')->middleware('auth');
Route::post('/order/{id}/repeat', [OrderController::class, 'repeat'])->name('order.repeat')->middleware('auth');

// Отзывы
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
Route::post('/reviews/product', [ReviewController::class, 'storeProduct'])->name('reviews.product.store')->middleware('auth');
Route::post('/reviews/store', [ReviewController::class, 'storeStore'])->name('reviews.store.store')->middleware('auth');

// Статьи
Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('article.show');

// Акции
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions');

// Поиск
Route::get('/search', [SearchController::class, 'search'])->name('search');

// Личный кабинет
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/addresses', [ProfileController::class, 'addresses'])->name('profile.addresses');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::delete('/profile/addresses/{id}', [ProfileController::class, 'deleteAddress'])->name('profile.addresses.delete');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

// Админка
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Дашборд
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Товары
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/{id}/edit-data', [AdminController::class, 'productEditData'])->name('products.edit-data');
    Route::post('/products', [AdminController::class, 'productStore'])->name('products.store');
    Route::put('/products/{id}', [AdminController::class, 'productUpdate'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'productDelete'])->name('products.delete');

    // Категории
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'categoryStore'])->name('categories.store');
    Route::put('/categories/{id}', [AdminController::class, 'categoryUpdate'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'categoryDelete'])->name('categories.delete');

    // Заказы
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{id}', [AdminController::class, 'orderUpdate'])->name('orders.update');

    // Статьи
    Route::get('/articles', [AdminController::class, 'articles'])->name('articles');
    Route::get('/articles/{id}/edit-data', [AdminController::class, 'articleEditData'])->name('articles.edit-data');
    Route::post('/articles', [AdminController::class, 'articleStore'])->name('articles.store');
    Route::put('/articles/{id}', [AdminController::class, 'articleUpdate'])->name('articles.update');
    Route::delete('/articles/{id}', [AdminController::class, 'articleDelete'])->name('articles.delete');

    // Акции
    Route::get('/promotions', [AdminController::class, 'promotions'])->name('promotions');
    Route::post('/promotions', [AdminController::class, 'promotionStore'])->name('promotions.store');
    Route::put('/promotions/{id}', [AdminController::class, 'promotionUpdate'])->name('promotions.update');
    Route::delete('/promotions/{id}', [AdminController::class, 'promotionDelete'])->name('promotions.delete');

    // Теги
    Route::post('/tags', [AdminController::class, 'tagStore'])->name('tags.store');
    Route::delete('/tags/{id}', [AdminController::class, 'tagDelete'])->name('tags.delete');

    // Отзывы
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::put('/reviews/{id}/approve', [AdminController::class, 'reviewApprove'])->name('reviews.approve');
    Route::put('/reviews/{id}/reject', [AdminController::class, 'reviewReject'])->name('reviews.reject');
    Route::delete('/reviews/{id}', [AdminController::class, 'reviewDelete'])->name('reviews.delete');

    // Пользователи
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{id}/block', [AdminController::class, 'userBlock'])->name('users.block');
    Route::put('/users/{id}/unblock', [AdminController::class, 'userUnblock'])->name('users.unblock');

    // Промокоды
    Route::get('/promo-codes', [AdminController::class, 'promoCodes'])->name('promo-codes');
    Route::post('/promo-codes', [AdminController::class, 'promoCodeStore'])->name('promo-codes.store');
    Route::delete('/promo-codes/{id}', [AdminController::class, 'promoCodeDelete'])->name('promo-codes.delete');

    // Настройки
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
});

// /admin → /admin/dashboard
Route::get('/admin', function () {
    return redirect('/admin/dashboard');
})->middleware(['auth', 'admin']);

require __DIR__.'/auth.php';