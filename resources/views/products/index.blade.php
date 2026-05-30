@extends('layouts.app')

@section('title', 'Каталог — Лапкин')

@section('content')
<div class="container py-4">
    <h1 class="fw-bold mb-4">
        <i class="bi bi-grid"></i> Каталог товаров
    </h1>

    <div class="row">
        {{-- Боковая панель фильтров --}}
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-pet text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-funnel"></i> Фильтры
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('catalog') }}" id="filterForm">
                        {{-- Категория --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Категория</label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="">Все категории</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Тип животного --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Животное</label>
                            <select name="animal_type" class="form-select form-select-sm">
                                <option value="">Все</option>
                                <option value="cat" {{ request('animal_type') == 'cat' ? 'selected' : '' }}>Кошки</option>
                                <option value="dog" {{ request('animal_type') == 'dog' ? 'selected' : '' }}>Собаки</option>
                                <option value="rodent" {{ request('animal_type') == 'rodent' ? 'selected' : '' }}>Грызуны</option>
                                <option value="other" {{ request('animal_type') == 'other' ? 'selected' : '' }}>Другое</option>
                            </select>
                        </div>

                        {{-- Бренд --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Бренд</label>
                            <select name="brand" class="form-select form-select-sm">
                                <option value="">Все бренды</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                                        {{ $brand }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Возраст --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Возраст животного</label>
                            <select name="age_type" class="form-select form-select-sm">
                                <option value="">Все возраста</option>
                                @foreach($ageTypes as $age)
                                    <option value="{{ $age }}" {{ request('age_type') == $age ? 'selected' : '' }}>
                                        {{ $ageLabels[$age] ?? $age }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Популярные --}}
                        <div class="mb-3">
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="popular"
                                    value="1"
                                    id="filterPopular"
                                    {{ request('popular') ? 'checked' : '' }}
                                >
                                <label class="form-check-label small" for="filterPopular">
                                    Только популярные
                                </label>
                            </div>
                        </div>

                        {{-- Новинки --}}
                        <div class="mb-3">
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="new"
                                    value="1"
                                    id="filterNew"
                                    {{ request('new') ? 'checked' : '' }}
                                >
                                <label class="form-check-label small" for="filterNew">
                                    Только новинки
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-pet btn-sm">
                                <i class="bi bi-funnel"></i> Применить
                            </button>
                            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-x-lg"></i> Сбросить
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Товары --}}
        <div class="col-lg-9">
            {{-- Сортировка и кол-во --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="text-muted small">
                    Найдено: {{ $products->total() }}
                    {{ $products->total() == 1 ? 'товар' : 'товаров' }}
                </div>
                <div>
                    <select
                        name="sort"
                        class="form-select form-select-sm d-inline-block"
                        style="width: auto;"
                        onchange="updateSort(this.value)"
                    >
                        <option value="default" {{ request('sort') == 'default' || !request('sort') ? 'selected' : '' }}>По умолчанию</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>По популярности</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Цена: по возрастанию</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Цена: по убыванию</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Новинки</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>По названию</option>
                    </select>
                </div>
            </div>

            @if($products->count() > 0)
                <div class="row row-cols-2 row-cols-md-3 g-3">
                    @foreach($products as $product)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm product-card position-relative">
                                <a href="{{ route('product.show', $product->slug) }}">
                                    <img
                                        src="{{ $product->image ? asset($product->image) : 'https://placehold.co/300x300/eee/999?text=Нет+фото' }}"
                                        class="card-img-top"
                                        alt="{{ $product->name }}"
                                    >
                                </a>

                                @if($product->is_new)
                                    <span class="badge bg-info position-absolute top-0 end-0 m-2">Новинка</span>
                                @endif

                                @if($product->is_popular)
                                    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">Хит</span>
                                @endif

                                <div class="card-body p-2">
                                    <div class="text-muted small mb-1">
                                        @if($product->brand)
                                            {{ $product->brand }}
                                        @endif
                                    </div>
                                    <h6 class="card-title mb-1">
                                        <a
                                            href="{{ route('product.show', $product->slug) }}"
                                            class="text-decoration-none text-dark"
                                        >
                                            {{ Str::limit($product->name, 35) }}
                                        </a>
                                    </h6>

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
                                                <div class="fw-bold text-pet">
                                                    {{ number_format($product->price, 0, '', ' ') }} ₽
                                                </div>
                                            @endif
                                        </div>

                                        @auth
                                            <form method="POST" action="{{ route('favorites.toggle') }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="В избранное"
                                                >
                                                    <i class="bi bi-heart"></i>
                                                </button>
                                            </form>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-search text-muted" style="font-size:3rem;"></i>
                    <h4 class="mt-3 text-muted">Товары не найдены</h4>
                    <p class="text-muted">Попробуйте изменить параметры фильтрации.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-pet">Сбросить фильтры</a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function updateSort(sort) {
    const url = new URL(window.location.href);
    if (sort === 'default') {
        url.searchParams.delete('sort');
    } else {
        url.searchParams.set('sort', sort);
    }
    window.location.href = url.toString();
}
</script>
@endsection