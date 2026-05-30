@extends('layouts.app')

@section('title', 'Заказ успешно оформлен — Лапкин')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
        </div>
        <h2 class="fw-bold">Заказ успешно оформлен!</h2>
        <p class="text-muted">Спасибо за покупку! Номер вашего заказа: <strong>#{{ $order->id }}</strong></p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-pet text-white">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Информация о заказе</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-6">
                            <p class="mb-1"><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                            <p class="mb-1"><strong>Телефон:</strong> {{ $order->customer_phone }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-1"><strong>Статус:</strong>
                                <span class="badge bg-secondary">Ожидает</span>
                            </p>
                            <p class="mb-1"><strong>Доставка:</strong> {{ $order->delivery_address }}</p>
                        </div>
                    </div>

                    @if($order->promo_code)
                        <p class="mb-2"><strong>Промокод:</strong> <span class="badge bg-info">{{ $order->promo_code }}</span>
                            (скидка: {{ number_format($order->discount_amount, 0, '', ' ') }} ₽)
                        </p>
                    @endif

                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr class="border-bottom">
                                <th>Товар</th>
                                <th class="text-center">Кол-во</th>
                                <th class="text-end">Цена</th>
                                <th class="text-end">Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Товар удалён' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->price_at_purchase ?? $item->price, 0, '', ' ') }} ₽</td>
                                    <td class="text-end fw-bold">{{ number_format(($item->price_at_purchase ?? $item->price) * $item->quantity, 0, '', ' ') }} ₽</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-top">
                                <td colspan="3" class="text-end"><strong>Итого:</strong></td>
                                <td class="text-end"><strong class="text-pet fs-5">{{ number_format($order->total_price, 0, '', ' ') }} ₽</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @auth
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="bi bi-star"></i> Оставьте отзыв на покупку</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Расскажите о товарах, которые вы приобрели. Ваше мнение важно для других покупателей!</p>

                    @foreach($order->items as $item)
                        @if($item->product)
                            @php
                                $alreadyReviewed = \App\Models\Review::where('product_id', $item->product->id)
                                    ->where('user_id', auth()->id())->exists();
                            @endphp

                            @if(!$alreadyReviewed)
                                <div class="mb-4 pb-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <h6 class="fw-bold mb-2">
                                        {{ $item->product->name }}
                                        <span class="text-muted fw-normal">x {{ $item->quantity }}</span>
                                    </h6>
                                    <form method="POST" action="{{ route('reviews.product.store') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <div class="mb-2">
                                            <label class="form-label small">Ваша оценка:</label>
                                            <div class="d-flex gap-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <input type="radio" class="btn-check" name="rating" id="success-star-{{ $item->product->id }}-{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-warning btn-sm" for="success-star-{{ $item->product->id }}-{{ $i }}">{{ $i }}</label>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <textarea name="text" class="form-control form-control-sm" rows="2" placeholder="Ваш отзыв..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-pet btn-sm">
                                            <i class="bi bi-send"></i> Отправить отзыв
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <h6 class="fw-bold mb-1">
                                        {{ $item->product->name }}
                                        <span class="text-muted fw-normal">x {{ $item->quantity }}</span>
                                    </h6>
                                    <p class="text-success small mb-0"><i class="bi bi-check-circle"></i> Отзыв уже оставлен</p>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>
            @endauth

            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="{{ route('home') }}" class="btn btn-pet">
                    <i class="bi bi-house"></i> На главную
                </a>
                <a href="{{ route('catalog') }}" class="btn btn-outline-pet">
                    <i class="bi bi-grid"></i> Продолжить покупки
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-list-ol"></i> Мои заказы
                </a>
            </div>
        </div>
    </div>
</div>
@endsection