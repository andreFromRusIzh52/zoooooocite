<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $meta_description ?? 'Лапкин — зоомагазин товаров для животных' }}">
    <title>{{ $meta_title ?? 'Лапкин — Зоомагазин' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --pet-green: #2e7d32;
            --pet-green-light: #4caf50;
            --pet-green-dark: #1b5e20;
            --pet-beige: #f5f0e8;
            --pet-blue: #1565c0;
            --pet-orange: #ef6c00;
            --pet-red: #c62828;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #fafafa;
        }

        .navbar-pet {
            background: linear-gradient(135deg, var(--pet-green), var(--pet-green-light));
        }

        .text-pet { color: var(--pet-green); }
        .bg-pet { background-color: var(--pet-green); }
        .bg-pet-light { background-color: var(--pet-beige); }

        .btn-pet {
            background-color: var(--pet-green);
            color: white;
            border: none;
        }

        .btn-pet:hover {
            background-color: var(--pet-green-dark);
            color: white;
        }

        .btn-pet-outline {
            border: 2px solid var(--pet-green);
            color: var(--pet-green);
            background: transparent;
        }

        .btn-pet-outline:hover {
            background-color: var(--pet-green);
            color: white;
        }

        .section-title {
            color: var(--pet-green);
            border-bottom: 3px solid var(--pet-green);
            padding-bottom: 8px;
            display: inline-block;
        }

        .product-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        /* Исправлено: картинка полностью видна, без сильного зума */
        .product-card img {
            width: 100%;
            height: 200px;              /* можешь поменять на 220–240, если нужно выше */
            object-fit: contain;        /* показываем всю картинку без обрезки */
            object-position: center;    /* центрируем изображение */
            background-color: #f5f5f5;  /* светлый фон вокруг, если картинка уже блока */
            padding: 8px;               /* небольшие отступы, чтобы не прилипала к краям */
        }

        .price-badge {
            color: var(--pet-red);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 0.9rem;
        }

        .discount-tag {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--pet-red);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .new-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: var(--pet-blue);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .footer-pet {
            background: #333;
            color: #ccc;
        }

        .footer-pet a {
            color: #aaa;
            text-decoration: none;
        }

        .footer-pet a:hover {
            color: white;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--pet-green), var(--pet-blue));
            color: white;
            padding: 60px 0;
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--pet-beige);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .star-rating {
            color: #ffc107;
        }

        .alert-pet {
            border-left: 4px solid var(--pet-green);
        }

        .badge-pet {
            background-color: var(--pet-green);
        }

        /* Плавающая кнопка телефона (только иконка) */
        .floating-phone {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .floating-phone-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            background: var(--pet-green);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(46,125,50,0.4);
            transition: transform 0.2s, box-shadow 0.2s;
            font-size: 1.4rem;
        }

        .floating-phone-btn:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 6px 18px rgba(46,125,50,0.5);
        }
    </style>
</head>
<body>
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="floating-phone">
        <a href="tel:{{ \App\Models\SiteSetting::get('contact_phone_raw', '+78005553535') }}"
           class="floating-phone-btn"
           title="Позвонить">
            <i class="bi bi-telephone-fill"></i>
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>