@extends('layouts.app')

@section('title', 'Корзина — Лапкин')

@section('content')
<div class="container py-4">
    <h1 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Корзина</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Товар</th>
                                <th class="text-center" style="width:120px;">Количество</th>
                                <th class="text-end" style="width:120px;">Цена</th>
                                <th class="text-end" style="width:120px;">Сумма</th>
                                <th style="width:50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $productId => $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $item['image'] ? asset($item['image']) : 'https://placehold.co/60x60/eee/999?text=?' }}" alt="{{ $item['name'] }}" class="rounded" style="width:60px;height:60px;object-fit:cover;">
                                            {{ $item['name'] }}
                                        </div>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update') }}" class="d-flex align-items-center justify-content-center gap-1">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $productId }}">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="999" class="form-control form-control-sm text-center" style="width:70px;" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="text-end">{{ number_format($item['price'], 0, '', ' ') }} ₽</td>
                                    <td class="text-end fw-bold">{{ number_format($item['price'] * $item['quantity'], 0, '', ' ') }} ₽</td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.remove') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $productId }}">
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Удалить">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <form method="POST" action="{{ route('cart.clear') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-trash"></i> Очистить корзину
                        </button>
                    </form>
                    <a href="{{ route('catalog') }}" class="btn btn-outline-pet btn-sm">
                        <i class="bi bi-arrow-left"></i> Продолжить покупки
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top:80px;">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Оформление заказа</h5>

                        <form method="POST" action="{{ route('cart.promo') }}" class="mb-3">
                            @csrf
                            <div class="input-group input-group-sm">
                                <input type="text" name="promo_code" class="form-control" placeholder="Промокод" value="{{ session('promo_code') ?? '' }}">
                                <button type="submit" class="btn btn-outline-pet">Применить</button>
                            </div>
                        </form>

                        @if($discount > 0)
                            <div class="alert alert-success py-1 px-2 small mb-3">
                                <i class="bi bi-tag"></i> Скидка: {{ number_format($discount, 0, '', ' ') }} ₽
                            </div>
                        @endif

                        <hr>

                        @php
                            $subtotal = 0;
                            $totalQty = 0;
                            foreach($cart as $item) {
                                $subtotal += $item['price'] * $item['quantity'];
                                $totalQty += $item['quantity'];
                            }
                        @endphp

                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Товаров:</span>
                            <span>{{ count($cart) }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Позиций (шт.):</span>
                            <span>{{ $totalQty }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Подытог:</span>
                            <span>{{ number_format($subtotal, 0, '', ' ') }} ₽</span>
                        </div>

                        @if($discount > 0)
                            <div class="d-flex justify-content-between text-success mb-1">
                                <span>Скидка:</span>
                                <span>-{{ number_format($discount, 0, '', ' ') }} ₽</span>
                            </div>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                            <span>Итого:</span>
                            <span class="text-pet">{{ number_format($total, 0, '', ' ') }} ₽</span>
                        </div>

                        @auth
                            <form method="POST" action="{{ route('cart.checkout') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="phone" class="form-label small">Телефон *</label>
                                    <input type="tel" id="phone" name="customer_phone" class="form-control form-control-sm" value="{{ auth()->user()->phone ?? old('customer_phone') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label small">Адрес доставки *</label>
                                    <textarea id="address" name="delivery_address" class="form-control form-control-sm" rows="2" required>{{ $defaultAddress ? $defaultAddress->full : old('delivery_address') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-pet w-100">
                                    <i class="bi bi-bag-check"></i> Оформить заказ
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-pet w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Войти для оформления
                            </a>
                            <p class="text-muted small text-center mt-2">Войдите или зарегистрируйтесь, чтобы оформить заказ.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size:4rem;"></i>
            <h3 class="mt-3 text-muted">Корзина пуста</h3>
            <p class="text-muted">Добавьте товары из нашего каталога.</p>
            <a href="{{ route('catalog') }}" class="btn btn-pet">
                <i class="bi bi-grid"></i> Перейти в каталог
            </a>
        </div>
    @endif
</div>
@endsection