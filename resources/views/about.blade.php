@extends('layouts.app')

@section('title', 'О нас — Лапкин')

@section('content')
<div class="bg-light py-5 border-bottom">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="fw-bold mb-3">
                    <i class="bi bi-heart-pulse text-pet"></i> О зоомагазине «Лапкин»
                </h1>
                <p class="lead text-muted mb-3">
                    «Лапкин» — это не просто интернет‑магазин, а место, где о питомцах заботятся так же, как о членах семьи.
                </p>
                <p class="text-muted mb-4">
                    Мы подбираем корма, игрушки и аксессуары так, как выбирали бы для своих животных: внимательно, честно и без компромиссов по качеству.
                </p>
                <a href="{{ route('catalog') }}" class="btn btn-pet btn-lg">
                    Перейти в каталог
                </a>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-geo-alt text-pet"></i> Где нас найти
                        </h5>
                        <p class="mb-2"><strong>Адрес:</strong> {{ $settings['address'] ?? 'г. Москва, ул. Пушкина, д. 10' }}</p>
                        <p class="mb-2"><strong>Телефон:</strong> {{ $settings['phone'] ?? '+7 (800) 555‑35‑35' }}</p>
                        <p class="mb-2"><strong>E‑mail:</strong> {{ $settings['email'] ?? 'info@lapkin.ru' }}</p>
                        <p class="mb-0"><strong>Время работы:</strong> {{ $settings['working_hours'] ?? 'Пн‑Вс: 9:00 — 21:00' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">

    {{-- Миссия и ценности --}}
    <div class="row align-items-start mb-5 g-4">
        <div class="col-lg-6">
            <h2 class="fw-bold mb-3">
                <i class="bi bi-bullseye text-pet"></i> Наша миссия
            </h2>
            <p class="text-muted">
                Наша миссия — сделать заботу о питомцах простой, понятной и доступной каждому хозяину.
                Мы верим, что здоровый и счастливый питомец — это спокойный и счастливый человек.
            </p>
            <p class="text-muted mb-0">
                Поэтому мы собрали в одном месте качественные корма, полезные аксессуары и честные советы,
                основанные на опыте и любви к животным.
            </p>
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-3">
                <i class="bi bi-stars text-pet"></i> Наши ценности
            </h2>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold mb-2"><i class="bi bi-shield-check text-pet"></i> Качество</h6>
                            <p class="text-muted small mb-0">
                                Мы работаем только с проверенными брендами и поставщиками и внимательно следим за ассортиментом.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold mb-2"><i class="bi bi-emoji-smile text-pet"></i> Забота</h6>
                            <p class="text-muted small mb-0">
                                Относимся к каждому заказу так, будто он для нашего собственного питомца.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold mb-2"><i class="bi bi-truck text-pet"></i> Удобство</h6>
                            <p class="text-muted small mb-0">
                                Продуманная доставка, понятный сайт и поддержка — чтобы покупать для питомцев было легко.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h6 class="fw-bold mb-2"><i class="bi bi-people text-pet"></i> Открытость</h6>
                            <p class="text-muted small mb-0">
                                Честно рассказываем о товарах, прислушиваемся к отзывам и постоянно улучшаем сервис.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- История магазина --}}
    <div class="row mb-5 g-4">
        <div class="col-lg-5">
            <h2 class="fw-bold mb-3">
                <i class="bi bi-journal-richtext text-pet"></i> История «Лапкина»
            </h2>
            <p class="text-muted">
                «Лапкин» появился как небольшой семейный зоомагазин, где всё начиналось с желания
                найти для своих питомцев действительно хорошие корма и аксессуары.
            </p>
            <p class="text-muted mb-0">
                Со временем к нам присоединились единомышленники, мы вышли в онлайн и начали доставлять заказы
                по всему городу. Сегодня «Лапкин» — это команда людей, которые каждый день делают жизнь питомцев
                чуть комфортнее и радостнее.
            </p>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-uppercase text-muted small mb-3">
                        Как мы работаем каждый день
                    </h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-pet me-2"></i>
                            Отбираем в каталог только надёжные бренды и продукты с понятным составом.
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-pet me-2"></i>
                            Следим за наличием на складе, чтобы популярные позиции были «в наличии», а не только «на картинке».
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-pet me-2"></i>
                            Упаковываем заказы аккуратно, чтобы корм и игрушки приезжали к вам в идеальном состоянии.
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-pet me-2"></i>
                            Слушаем обратную связь — отзывы помогают нам улучшать ассортимент и сервис.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Наша команда --}}
    <div class="mb-5">
        <h2 class="fw-bold mb-4 text-center">
            <i class="bi bi-people text-pet"></i> Команда «Лапкина»
        </h2>
        <p class="text-muted text-center mb-4">
            За каждым заказом стоит живая команда: менеджеры, логисты, контент‑специалисты и, конечно, владельцы питомцев,
            которые понимают, что важно для ваших хвостиков.
        </p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Анна</h5>
                        <p class="text-muted small mb-2">Руководитель магазина</p>
                        <p class="text-muted small mb-0">
                            Следит за тем, чтобы сервис оставался тёплым и дружелюбным, а в каталоге появлялись
                            только достойные бренды.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Иван</h5>
                        <p class="text-muted small mb-2">Специалист по ассортименту</p>
                        <p class="text-muted small mb-0">
                            Изучает новинки рынка, общается с поставщиками и помогает подобрать корма для питомцев с особыми потребностями.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Мария</h5>
                        <p class="text-muted small mb-2">Служба поддержки</p>
                        <p class="text-muted small mb-0">
                            Отвечает на вопросы в мессенджерах и по телефону, помогает с заказом и всегда рада фото довольных питомцев.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Почему выбирают нас --}}
    <div class="mb-5">
        <h2 class="fw-bold mb-4 text-center">
            <i class="bi bi-star-half text-pet"></i> Почему хозяева выбирают «Лапкин»
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="bi bi-box-seam text-pet"></i> Продуманный ассортимент</h6>
                        <p class="text-muted small mb-0">
                            От повседневного корма до специальных диет — всё, что нужно для здоровой и активной жизни питомца.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="bi bi-clock-history text-pet"></i> Быстрая доставка</h6>
                        <p class="text-muted small mb-0">
                            Доставляем заказы максимально оперативно, чтобы миска питомца не успела опустеть.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="bi bi-chat-dots text-pet"></i> Живая поддержка</h6>
                        <p class="text-muted small mb-0">
                            Помогаем подобрать корм и аксессуары, делимся рекомендациями и не оставляем без ответа ни один вопрос.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Call-to-action --}}
    <div class="text-center py-5 bg-light rounded-4">
        <h3 class="fw-bold mb-3">Давайте позаботимся о ваших питомцах вместе</h3>
        <p class="text-muted mb-4">
            Загляните в каталог или напишите нам — поможем подобрать корм, игрушки и аксессуары именно под вашего хвостика.
        </p>
        <a href="{{ route('catalog') }}" class="btn btn-pet btn-lg me-2">
            В каталог товаров
        </a>
        <a href="{{ route('contacts') }}" class="btn btn-outline-secondary btn-lg">
            Связаться с нами
        </a>
    </div>

</div>
@endsection