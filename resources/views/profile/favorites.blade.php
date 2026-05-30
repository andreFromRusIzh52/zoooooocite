@extends('layouts.app')

@section('title', 'Избранное — Лапкин')

@section('content')
<div class="container py-4">
    <h1 class="fw-bold mb-4"><i class="bi bi-heart-fill text-danger"></i> Избранное</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($favorites as $fav)
        <div class="card border-0 shadow-sm rounded-3 mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 col-3">
                        <img src="{{ $fav->product->image ? asset($fav->product->image) : 'https://placehold.co/150x150/eee/999?text=Нет+фото' }}" 
                             class="img-fluid rounded" 
                             alt="{{ $fav->product->name }}" 
                             style="max-height: 80px; object-fit: cover;">
                    </div>
                    <div class="col-md-5 col-9">
                        <a href="{{ route('product.show', $fav->product->slug) }}" class="text-decoration-none">
                            <h6 class="mb-1 text-dark">{{ $fav->product->name }}</h6>
                        </a>
                        @if($fav->product->category)
                            <small class="text-muted">
                                <i class="bi bi-tag"></i> {{ $fav->product->category->name }}
                            </small>
                        @endif
                    </div>
                    <div class="col-md-3 col-6 mt-2 mt-md-0">
                        @if($fav->product->discount_percent && $fav->product->discount_percent > 0)
                            <div>
                                <span class="text-decoration-line-through text-muted small">{{ number_format($fav->product->price, 0, '', ' ') }} ₽</span>
                                <span class="badge bg-danger">-{{ $fav->product->discount_percent }}%</span>
                            </div>
                            <strong class="text-danger fs-5">{{ number_format($fav->product->discount_price, 0, '', ' ') }} ₽</strong>
                        @else
                            <strong class="text-pet fs-5">{{ number_format($fav->product->price, 0, '', ' ') }} ₽</strong>
                        @endif
                    </div>
                    <div class="col-md-2 col-6 text-end mt-2 mt-md-0">
                        <form method="POST" action="{{ route('favorites.toggle') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $fav->product_id }}">
                            <button type="submit" class="btn btn-outline-danger" title="Удалить из избранного">
                                <i class="bi bi-heart-fill"></i> Удалить
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-heart text-muted" style="font-size: 5rem;"></i>
            <h4 class="mt-3 text-muted">В избранном пока ничего нет</h4>
            <p class="text-muted">Добавляйте товары, чтобы не потерять их!</p>
            <a href="{{ route('catalog') }}" class="btn btn-pet mt-2">
                <i class="bi bi-grid"></i> Перейти в каталог
            </a>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $favorites->links() }}
    </div>
</div>
@endsection