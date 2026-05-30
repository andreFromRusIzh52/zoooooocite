
<nav class="navbar navbar-expand-lg navbar-pet navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="{{ route('home') }}">
            Лапкин
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Главная</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('catalog') ? 'active' : '' }}" href="{{ route('catalog') }}">Каталог</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('promotions') ? 'active' : '' }}" href="{{ route('promotions') }}">Акции</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('articles') ? 'active' : '' }}" href="{{ route('articles') }}">Статьи</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('reviews') ? 'active' : '' }}" href="{{ route('reviews') }}">Отзывы</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">О нас</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}" href="{{ route('contacts') }}">Контакты</a></li>
            </ul>

            <div class="position-relative me-3" style="min-width: 200px;">
                <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Поиск товаров..." autocomplete="off">
                <div id="searchResults" class="position-absolute bg-white shadow rounded w-100 d-none" style="z-index:1050; max-height:300px; overflow-y:auto;"></div>
            </div>

            <ul class="navbar-nav">
                <li class="nav-item me-2">
                    <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3 fs-5"></i>
                        @php $cartCount = count(session()->get('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                @if(auth()->check())
                    <li class="nav-item me-2">
                        <a class="nav-link" href="{{ route('favorites') }}" title="Избранное"><i class="bi bi-heart fs-5"></i></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">Профиль</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">Мои заказы</a></li>
                            <li><a class="dropdown-item" href="{{ route('favorites') }}">Избранное</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Панель управления</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Войти</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('searchInput');
    const results = document.getElementById('searchResults');
    input.addEventListener('input', function() {
        const q = this.value.trim();
        if (q.length < 2) { results.classList.add('d-none'); return; }
        fetch('/search?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then(data => {
                if (data.length === 0) {
                    results.innerHTML = '<div class="p-2 text-muted small">Ничего не найдено</div>';
                } else {
                    results.innerHTML = data.map(p => `
                        <a href="/catalog/${p.slug}" class="d-flex align-items-center p-2 text-decoration-none text-dark border-bottom">
                            <span class="me-2 text-pet fw-bold">${p.price} &#8381;</span>
                            <span class="small">${p.name}</span>
                        </a>
                    `).join('');
                }
                results.classList.remove('d-none');
            });
    });
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !results.contains(e.target)) results.classList.add('d-none');
    });
});
</script>