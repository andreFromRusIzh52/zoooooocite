@extends('layouts.app')

@section('title', $product->name . ' — Лапкин')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Каталог</a></li>
            @if($product->category)
                <li class="breadcrumb-item">{{ $product->category->name }}</li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/500x500/eee/999?text=Нет+фото' }}" class="card-img-top" alt="{{ $product->name }}">
            </div>
        </div>

        <div class="col-md-7">
            <h1 class="h3 fw-bold mb-2">{{ $product->name }}</h1>

            @if($product->category)
                <span class="badge bg-pet mb-3">{{ $product->category->name }}</span>
            @endif

            @if($product->discount_percent && $product->discount_percent > 0)
                <div class="mb-3">
                    <span class="text-decoration-line-through text-muted fs-5">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                    <span class="badge bg-danger ms-2">-{{ $product->discount_percent }}%</span>
                    <div class="fs-3 fw-bold text-danger">{{ number_format($product->discount_price, 0, '', ' ') }} ₽</div>
                </div>
            @else
                <div class="fs-3 fw-bold text-pet mb-3">{{ number_format($product->price, 0, '', ' ') }} ₽</div>
            @endif

            <p class="text-muted mb-4">{{ $product->description }}</p>

            <div class="mb-3">
                <small class="text-muted">
                    @if($product->stock_quantity > 10)
                        <span class="text-success"><i class="bi bi-check-circle"></i> В наличии</span>
                    @elseif($product->stock_quantity > 0)
                        <span class="text-warning"><i class="bi bi-exclamation-triangle"></i> Осталось мало: {{ $product->stock_quantity }} шт.</span>
                    @else
                        <span class="text-danger"><i class="bi bi-x-circle"></i> Нет в наличии</span>
                    @endif
                </small>
            </div>

            @if($product->stock_quantity > 0)
                <form method="POST" action="{{ route('cart.add') }}" class="mb-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="row align-items-end g-2">
                        <div class="col-auto">
                            <label for="quantity" class="form-label">Количество:</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="form-control" style="width: 100px;">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-pet btn-lg">
                                <i class="bi bi-cart-plus"></i> В корзину
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <button class="btn btn-secondary btn-lg" disabled>Нет в наличии</button>
            @endif

            @auth
                @php
                    $alreadyReviewed = \App\Models\Review::where('product_id', $product->id)
                        ->where('user_id', auth()->id())->exists();
                @endphp
                @if($alreadyReviewed)
                    <hr>
                    <p class="text-muted small"><i class="bi bi-check-circle text-success"></i> Вы уже оставили отзыв на этот товар.</p>
                @endif
            @endif

        </div>
    </div>

    {{-- Отзывы о товаре --}}
    <div class="row mt-5">
        <div class="col-12">
            <h4 class="fw-bold mb-3"><i class="bi bi-chat-left-quote"></i> Отзывы покупателей</h4>
            @if($product->reviews && $product->reviews->count() > 0)
                @foreach($product->reviews->where('is_approved', true) as $review)
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $review->user->name ?? 'Аноним' }}</strong>
                                <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                            </div>
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @else
                                        <i class="bi bi-star text-muted"></i>
                                    @endif
                                @endfor
                            </div>
                            <p class="mb-0">{{ $review->text }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted">Пока нет отзывов на этот товар.</p>
            @endif
        </div>
    </div>

    {{-- Похожие товары --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="fw-bold mb-3">Похожие товары</h4>
                <div class="row row-cols-2 row-cols-md-4 g-3">
                    @foreach($relatedProducts as $rp)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <a href="{{ route('product.show', $rp->slug) }}">
                                    <img src="{{ $rp->image ? asset($rp->image) : 'https://placehold.co/300x300/eee/999?text=Нет+фото' }}" class="card-img-top" alt="{{ $rp->name }}">
                                </a>
                                <div class="card-body p-2">
                                    <h6 class="card-title mb-1"><a href="{{ route('product.show', $rp->slug) }}" class="text-decoration-none text-dark">{{ Str::limit($rp->name, 30) }}</a></h6>
                                    <div class="fw-bold text-pet">{{ number_format($rp->price, 0, '', ' ') }} ₽</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection