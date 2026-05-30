<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function success($id)
    {
        $order = Order::with('items.product', 'user')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('orders.success', compact('order'));
    }

    public function index()
    {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function repeat($id)
    {
        $order = Order::with('items.product')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $cart = session()->get('cart', []);

        foreach ($order->items as $item) {
            $productId = $item->product_id;
            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] += $item->quantity;
            } else {
                $cart[$productId] = [
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'image' => $item->product->image,
                ];
            }
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Товары из заказа добавлены в корзину');
    }
}