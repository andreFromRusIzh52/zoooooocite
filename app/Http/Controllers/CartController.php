<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PromoCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = 0;
        $totalQty = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalQty += $item['quantity'];
        }

        $discount = 0;
        $promoCode = session('promo_code');

        if ($promoCode) {
            $promo = PromoCode::where('code', $promoCode)->first();
            if ($promo) {
                $discount = (int) ($subtotal * $promo->discount / 100);
            }
        }

        $total = $subtotal - $discount;

        // Подстановка адреса и телефона
        $defaultAddress = null;
        $userPhone = '';

        if (auth()->check()) {
            $defaultAddress = Address::where('user_id', auth()->id())->first();
            $userPhone = auth()->user()->phone ?? '';
        }

        return view('cart.index', compact('cart', 'discount', 'total', 'totalQty', 'defaultAddress', 'userPhone'));
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Товар не найден');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            if ($cart[$productId]['quantity'] < $product->stock) {
                $cart[$productId]['quantity']++;
            }
        } else {
            $cart[$productId] = [
                'name'     => $product->name,
                'price'    => $product->price,
                'image'    => $product->image,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину');
    }

    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = (int) $request->input('quantity', 1);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $product = Product::find($productId);
                if ($product && $quantity <= $product->stock) {
                    $cart[$productId]['quantity'] = $quantity;
                }
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function clear()
    {
        session()->forget('cart');
        session()->forget('promo_code');
        session()->forget('discount');

        return redirect()->route('cart.index');
    }

    public function applyPromo(Request $request)
    {
        $code = $request->input('promo_code');

        if (!$code) {
            return redirect()->route('cart.index')->with('error', 'Введите промокод');
        }

        $promo = PromoCode::where('code', $code)->first();

        if (!$promo) {
            return redirect()->route('cart.index')->with('error', 'Промокод не найден');
        }

        if ($promo->expires_at && $promo->expires_at < now()) {
            return redirect()->route('cart.index')->with('error', 'Промокод истёк');
        }

        if ($promo->max_uses && $promo->used_count >= $promo->max_uses) {
            return redirect()->route('cart.index')->with('error', 'Промокод исчерпан');
        }

        session()->put('promo_code', $code);

        return redirect()->route('cart.index')->with('success', 'Промокод применён');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $validated = $request->validate([
            'customer_phone'   => 'required|string|max:255',
            'delivery_address' => 'required|string|max:500',
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        $promoCode = session('promo_code');

        if ($promoCode) {
            $promo = PromoCode::where('code', $promoCode)->first();
            if ($promo) {
                $discount = (int) ($subtotal * $promo->discount / 100);
            }
        }

        $total = $subtotal - $discount;

        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name ?? auth()->user()->name,
            'total_price' => $total,
            'status' => 'new',
            'customer_phone' => $request->customer_phone,
            'delivery_address' => $request->delivery_address,
        ]);

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'price_at_purchase' => $product->price,
            ]);

            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        session()->forget('cart');
        session()->forget('promo_code');
        session()->forget('discount');

        return redirect()->route('order.success', $order->id);
    }
}