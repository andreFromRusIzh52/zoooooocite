@extends('layouts.app')

@section('title', 'Лапкин — товары для животных')

@section('content')
{{-- Баннер --}}
<section class="hero-section position-relative overflow-hidden" style="padding:0">
    <img src="{{ asset('images/banner.avif') }}"
         alt="Лапкин — зоомагазин"
         class="w-100"
         style="max-height:450px; object-fit:cover; filter:brightness(0.65)">
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white"
         style="z-index:2; width:80%">
        <h1 class="display-4 fw-bold">Всё для ваших питомцев</h1>
        <p class="lead mt-3 opacity-75">
            Качественные товары для кошек, собак, грызунов и птиц по доступным ценам
        </p>
        <a href="{{ route('catalog') }}"
           class="btn btn-light btn-lg mt-3 rounded-pill px-4">
            <i class="bi bi-bag"></i> Перейти в каталог
        </a>
    </div>
</section>

{{-- Категории товаров --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title fs-3 mb-4">Категории товаров</h2>
        <div class="row g-3 mt-2">
            @foreach($categories as $category)
                @php
                    $iconPath = null;

                    // Иконки для верхних категорий по slug
                    switch ($category->slug) {
                        case 'korm-dlia-zivotnyx':
                            // Корм для животных
                            $iconPath = asset('images/korm-ikon.png');
                            break;

                        case 'igruski':
                            // Игрушки
                            $iconPath = asset('images/igr-ikon.png');
                            break;

                        case 'aksessuary':
                            // Аксессуары
                            $iconPath = asset('images/pet-acces.png');
                            break;

                        case 'sredstva-uxoda':
                            // Средства ухода
                            $iconPath = asset('images/icon-shampoo.png');
                            break;

                        case 'kletki-i-perenoski':
                            // Клетки и переноски
                            $iconPath = asset('images/nosilka-icon.png');
                            break;

                        default:
                            // Для подкатегорий пока ставим иконку корма
                            $iconPath = asset('images/korm-ikon.png');
                            break;
                    }
                @endphp

                <div class="col-6 col-md-4 col-lg text-center">
                    <a href="{{ route('catalog', ['category' => $category->slug]) }}"
                       class="text-decoration-none text-dark">
                        <div class="category-icon mx-auto mb-2">
                            <img src="{{ $iconPath }}"
                                 alt="{{ $category->name }}"
                                 class="img-fluid"
                                 style="max-width: 42px; max-height: 42px;">
                        </div>
                        <small class="fw-medium">{{ $category->name }}</small>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Хиты продаж --}}
@if($popularProducts->count())
<section class="py-5 bg-pet-light">
    <div class="container">
        <h2 class="section-title fs-3 mb-4">
            <i class="bi bi-fire"></i> Хиты продаж
        </h2>

        <div class="row g-3 mt-2">
            @foreach($popularProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100 position-relative">
                        <a href="{{ route('product.show', $product->slug) }}">
                            <img
                                src="{{ $product->image ? asset($product->image) : 'https://placehold.co/300x300/eee/999?text=Нет+фото' }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                            >
                        </a>

                        @if($product->is_new)
                            <span class="badge bg-info position-absolute top-0 end-0 m-2">
                                Новинка
                            </span>
                        @endif

                        @if($product->is_popular)
                            <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">
                                Хит
                            </span>
                        @endif

                        <div class="card-body p-3">
                            <a href="{{ route('product.show', $product->slug) }}"
                               class="text-decoration-none">
                                <h6 class="card-title text-dark">
                                    {{ Str::limit($product->name, 40) }}
                                </h6>
                            </a>

                            <p class="text-muted small mb-1">
                                @if($product->category)
                                    {{ $product->category->name }}
                                @endif
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    @if($product->discount_percent && $product->discount_percent > 0)
                                        <div class="text-decoration-line-through text-muted small">
                                            {{ number_format($product->price, 0, '', ' ') }} ₽
                                        </div>
                                        <div class="fw-bold text-danger">
                                            {{ number_format($product->discount_price, 0, '', ' ') }} ₽
                                        </div>
                                    @else
                                        <span class="price-badge">
                                            {{ number_format($product->price, 0, '', ' ') }} ₽
                                        </span>
                                    @endif

                                    @if($product->old_price && !$product->discount_percent)
                                        <span class="old-price ms-1">
                                            {{ number_format($product->old_price, 0, '', ' ') }} ₽
                                        </span>
                                    @endif
                                </div>

                                <form method="POST"
                                      action="{{ route('cart.add') }}"
                                      class="d-inline">
                                    @csrf
                                    <input type="hidden"
                                           name="product_id"
                                           value="{{ $product->id }}">
                                    <button type="submit"
                                            class="btn btn-pet btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Новинки --}}
@if($newProducts->count())
<section class="py-5">
    <div class="container">
        <h2 class="section-title fs-3 mb-4">
            <i class="bi bi-stars"></i> Новинки
        </h2>

        <div class="row g-3 mt-2">
            @foreach($newProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100 position-relative">
                        <a href="{{ route('product.show', $product->slug) }}">
                            <img
                                src="{{ $product->image ? asset($product->image) : 'https://placehold.co/300x300/eee/999?text=Нет+фото' }}"
                                class="card-img-top"
                                alt="{{ $product->name }}"
                            >
                        </a>

                        <span class="new-tag">Новинка</span>

                        <div class="card-body p-3">
                            <a href="{{ route('product.show', $product->slug) }}"
                               class="text-decoration-none">
                                <h6 class="card-title text-dark">
                                    {{ Str::limit($product->name, 40) }}
                                </h6>
                            </a>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price-badge">
                                    {{ number_format($product->price, 0, '', ' ') }} ₽
                                </span>

                                <form method="POST"
                                      action="{{ route('cart.add') }}"
                                      class="d-inline">
                                    @csrf
                                    <input type="hidden"
                                           name="product_id"
                                           value="{{ $product->id }}">
                                    <button type="submit"
                                            class="btn btn-pet btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Акции --}}
@if($promotions->count())
<section class="py-5 bg-pet-light">
    <div class="container">
        <h2 class="section-title fs-3 mb-4">
            <i class="bi bi-tag"></i> Акции
        </h2>

        <div class="row g-3 mt-2">
            @foreach($promotions as $promo)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body p-4">
                            <h5 class="card-title text-pet">
                                {{ $promo->title }}
                            </h5>
                            <p class="card-text text-muted small">
                                {{ Str::limit($promo->description, 120) }}
                            </p>
                            <a href="{{ route('promotions') }}"
                               class="btn btn-pet btn-sm">
                                Подробнее
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Статьи --}}
@if($articles->count())
<section class="py-5">
    <div class="container">
        <h2 class="section-title fs-3 mb-4">
            <i class="bi bi-journal-text"></i> Полезные статьи
        </h2>

        <div class="row g-3 mt-2">
            @foreach($articles as $article)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                        @if($article->image)
                            <img src="{{ $article->image }}"
                                 class="card-img-top"
                                 alt="{{ $article->title }}"
                                 style="height:180px; object-fit:cover">
                        @else
                            <div class="bg-pet-light d-flex align-items-center justify-content-center"
                                 style="height:180px">
                                <i class="bi bi-journal-text text-pet" style="font-size:2.5rem"></i>
                            </div>
                        @endif

                        <div class="card-body p-3">
                            <h6 class="card-title">
                                {{ Str::limit($article->title, 40) }}
                            </h6>
                            <p class="card-text text-muted small">
                                {{ Str::limit(strip_tags($article->content), 100) }}
                            </p>
                            <a href="{{ route('article.show', $article->slug) }}"
                               class="text-pet text-decoration-none small">
                                Читать далее <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection