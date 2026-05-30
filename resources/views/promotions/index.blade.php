@extends('layouts.app')

@section('title', 'Акции — Лапкин')

@section('content')
<div class="container py-4">
    <h1 class="fw-bold mb-4"><i class="bi bi-tags"></i> Акции и скидки</h1>

    @if($promotions->count() > 0)
        <div class="row row-cols-1 row-cols-md-2 g-4 mb-5">
            @foreach($promotions as $promo)
                @php $daysLeft = max(0, $promo->end_date->diffInDays(now())); @endphp
                <div class="col">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-pet text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="bi bi-tag"></i> {{ $promo->title }}</h5>
                            @if($promo->discount_percent)
                                <span class="badge bg-light text-dark fs-6">-{{ $promo->discount_percent }}%</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <p class="mb-3">{{ $promo->description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $promo->start_date->format('d.m.Y') }} — {{ $promo->end_date->format('d.m.Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Товары со скидкой --}}
    @if($saleProducts->count() > 0)
        <h2 class="fw-bold mb-3 mt-5"><i class="bi bi-percent"></i> Товары со скидкой</h2>
        <p class="text-muted mb-4">Специальные цены на выбранные товары. Успейте купить!</p>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 mb-4">
            @foreach($saleProducts as $product)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <div class="position-relative">
                            <a href="{{ route('product.show', $product->slug) }}">
                                <img src="{{ $product->image ? asset($product->image) : 'https://placehold.co/300x300/eee/999?text=Нет+фото' }}" class="card-img-top" alt="{{ $product->name }}">
                            </a>
                            <span class="badge bg-danger position-absolute top-0 end-0 m-2 fs-6">-{{ $product->discount_percent }}%</span>
                        </div>
                        <div class="card-body p-2">
                            <div class="text-muted small mb-1">
                                @if($product->brand)
                                    {{ $product->brand }}
                                @endif
                            </div>
                            <h6 class="card-title mb-1">
                                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none text-dark">
                                    {{ Str::limit($product->name, 30) }}
                                </a>
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-decoration-line-through text-muted small">{{ number_format($product->price, 0, '', ' ') }} ₽</span>
                                <span class="fw-bold text-danger">{{ number_format($product->discount_price, 0, '', ' ') }} ₽</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-tags text-muted" style="font-size:3rem;"></i>
            <h4 class="mt-3 text-muted">Сейчас нет активных скидок на товары</h4>
            <p class="text-muted">Следите за обновлениями!</p>
            <a href="{{ route('catalog') }}" class="btn btn-pet">Перейти в каталог</a>
        </div>
    @endif
</div>
@endsection