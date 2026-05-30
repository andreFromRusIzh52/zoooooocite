@extends('layouts.app')

@section('title', 'Отзывы — Лапкин')

@section('content')
<div class="container py-4">
    <h1 class="fw-bold mb-4"><i class="bi bi-chat-left-quote"></i> Отзывы</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-pet text-white">
                    <h5 class="mb-0"><i class="bi bi-shop"></i> Отзыв о магазине</h5>
                </div>
                <div class="card-body">
                    @auth
                        @php
                            $alreadyStoreReviewed = \App\Models\Review::where('product_id', null)
                                ->where('user_id', auth()->id())->exists();
                        @endphp

                        @if(!$alreadyStoreReviewed)
                            <form method="POST" action="{{ route('reviews.store.store') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Оценка магазина:</label>
                                    <div class="d-flex gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <input type="radio" class="btn-check" name="rating" id="store-star-{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                            <label class="btn btn-outline-warning btn-sm" for="store-star-{{ $i }}">{{ $i }}</label>
                                        @endfor
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <textarea name="text" class="form-control" rows="3" placeholder="Ваше впечатление от магазина..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-pet w-100">
                                    <i class="bi bi-send"></i> Отправить
                                </button>
                            </form>
                        @else
                            <p class="text-success mb-0"><i class="bi bi-check-circle"></i> Вы уже оставили отзыв о магазине.</p>
                        @endif
                    @else
                        <p class="text-muted mb-0"><a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Статистика отзывов</h5>
                    @php
                        $allReviews = \App\Models\Review::where('is_approved', true)->get();
                        $avgRating = $allReviews->avg('rating');
                        $totalReviews = $allReviews->count();
                        $storeReviews = $allReviews->whereNull('product_id')->count();
                        $productReviews = $allReviews->whereNotNull('product_id')->count();
                    @endphp
                    <div class="row text-center">
                        <div class="col-3">
                            <div class="fs-2 fw-bold text-pet">{{ number_format($avgRating, 1) }}</div>
                            <small class="text-muted">Средняя оценка</small>
                        </div>
                        <div class="col-3">
                            <div class="fs-2 fw-bold">{{ $totalReviews }}</div>
                            <small class="text-muted">Всего отзывов</small>
                        </div>
                        <div class="col-3">
                            <div class="fs-2 fw-bold text-success">{{ $storeReviews }}</div>
                            <small class="text-muted">О магазине</small>
                        </div>
                        <div class="col-3">
                            <div class="fs-2 fw-bold text-info">{{ $productReviews }}</div>
                            <small class="text-muted">О товарах</small>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $storeReviewList = \App\Models\Review::where('product_id', null)
                    ->where('is_approved', true)
                    ->latest()
                    ->get();
            @endphp

            @if($storeReviewList->count() > 0)
                <h5 class="fw-bold mb-3"><i class="bi bi-shop"></i> Отзывы о магазине</h5>
                @foreach($storeReviewList as $review)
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
            @endif

            @php
                $productReviewList = \App\Models\Review::whereNotNull('product_id')
                    ->where('is_approved', true)
                    ->with(['product', 'user'])
                    ->latest()
                    ->get();
            @endphp

            @if($productReviewList->count() > 0)
                <h5 class="fw-bold mb-3 mt-4"><i class="bi bi-box-seam"></i> Отзывы о товарах</h5>
                @foreach($productReviewList as $review)
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>{{ $review->user->name ?? 'Аноним' }}</strong>
                                <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                            </div>
                            @if($review->product)
                                <div class="mb-1">
                                    <a href="{{ route('product.show', $review->product->slug) }}" class="text-decoration-none small text-pet">
                                        <i class="bi bi-tag"></i> {{ $review->product->name }}
                                    </a>
                                </div>
                            @endif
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
            @endif

            @if($totalReviews == 0)
                <div class="text-center py-5">
                    <i class="bi bi-chat-left text-muted" style="font-size:3rem;"></i>
                    <h4 class="mt-3 text-muted">Отзывов пока нет</h4>
                    <p class="text-muted">Будьте первым, кто оставит отзыв!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection