
<footer class="footer-pet pt-4 pb-3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="text-white mb-3">Лапкин</h5>
                <p class="small">Всё для ваших любимых питомцев. Качественные товары, доступные цены, быстрая доставка.</p>
            </div>
            <div class="col-md-2 mb-3">
                <h6 class="text-white mb-3">Меню</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('catalog') }}">Каталог</a></li>
                    <li class="mb-1"><a href="{{ route('promotions') }}">Акции</a></li>
                    <li class="mb-1"><a href="{{ route('articles') }}">Статьи</a></li>
                    <li class="mb-1"><a href="{{ route('about') }}">О нас</a></li>
                    <li class="mb-1"><a href="{{ route('contacts') }}">Контакты</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h6 class="text-white mb-3">Контакты</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><i class="bi bi-geo-alt"></i> г. Москва, ул. Пушкина, д. 10</li>
                    <li class="mb-1"><i class="bi bi-telephone"></i> +7 (800) 555-35-35</li>
                    <li class="mb-1"><i class="bi bi-envelope"></i> info@lapkin.ru</li>
                    <li class="mb-1"><i class="bi bi-clock"></i> Пн-Вс: 9:00 — 21:00</li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h6 class="text-white mb-3">Каталог</h6>
                @php $cats = \App\Models\Category::whereNull('parent_id')->take(5)->get(); @endphp
                <ul class="list-unstyled small">
                    @foreach($cats as $cat)
                        <li class="mb-1"><a href="{{ route('catalog', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
    </div>
</footer>