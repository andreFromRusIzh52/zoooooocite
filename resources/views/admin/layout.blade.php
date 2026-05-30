<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления — Лапкин</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --pet-green: #2e7d32;
            --pet-green-light: #4caf50;
            --pet-green-dark: #1b5e20;
        }

        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            background: #2c3e50;
            min-height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.3s;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            font-size: 0.9rem;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar .sidebar-brand {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .btn-pet {
            background-color: var(--pet-green);
            color: white;
            border: none;
        }

        .btn-pet:hover {
            background-color: var(--pet-green-dark);
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">Лапкин — Админ</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Дашборд
        </a>

        <a href="{{ route('admin.products') }}"
           class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Товары
        </a>

        <a href="{{ route('admin.categories') }}"
           class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i> Категории
        </a>

        <a href="{{ route('admin.orders') }}"
           class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> Заказы
        </a>

        <a href="{{ route('admin.articles') }}"
           class="{{ request()->routeIs('admin.articles*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i> Статьи
        </a>

        <a href="{{ route('admin.promotions') }}"
           class="{{ request()->routeIs('admin.promotions*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> Акции
        </a>

        <a href="{{ route('admin.reviews') }}"
           class="{{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
            <i class="bi bi-chat-quote"></i> Отзывы
        </a>

        <a href="{{ route('admin.users') }}"
           class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Пользователи
        </a>

        <a href="{{ route('admin.promo-codes') }}"
           class="{{ request()->routeIs('admin.promo-codes*') ? 'active' : '' }}">
            <i class="bi bi-ticket-perforated"></i> Промокоды
        </a>

        <a href="{{ route('admin.settings') }}"
           class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Настройки
        </a>

        <a href="{{ route('home') }}" class="mt-3">
            <i class="bi bi-box-arrow-left"></i> На сайт
        </a>
    </div>

    <div class="main-content">
        {{-- Кнопка открытия меню на мобиле --}}
        <button class="btn btn-light d-md-none mb-3"
                onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="bi bi-list"></i> Меню
        </button>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button"
                        class="btn-close btn-close-sm"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
            @php session()->forget('error') @endphp
        @endif

        {{-- Контент страниц админки --}}
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>