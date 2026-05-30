@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <h1 class="section-title fs-2 mb-4">Контакты</h1>

        <div class="row mt-4 g-4">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-3 p-4 mb-3">
                    <h5 class="text-pet mb-3">
                        <i class="bi bi-geo-alt-fill"></i> Адрес
                    </h5>
                    <p>{{ $settings['contact_address'] }}</p>
                </div>

                <div class="card border-0 shadow-sm rounded-3 p-4 mb-3">
                    <h5 class="text-pet mb-3">
                        <i class="bi bi-telephone-fill"></i> Телефон
                    </h5>
                    <p>{{ $settings['contact_phone'] }}</p>
                </div>

                <div class="card border-0 shadow-sm rounded-3 p-4 mb-3">
                    <h5 class="text-pet mb-3">
                        <i class="bi bi-envelope-fill"></i> Email
                    </h5>
                    <p>{{ $settings['contact_email'] }}</p>
                </div>

                <div class="card border-0 shadow-sm rounded-3 p-4 mb-3">
                    <h5 class="text-pet mb-3">
                        <i class="bi bi-clock-fill"></i> График
                    </h5>
                    <p>{{ $settings['contact_working_hours'] }}</p>
                </div>

                @if($settings['social_vk'] || $settings['social_tg'] || $settings['social_instagram'])
                <div class="card border-0 shadow-sm rounded-3 p-4">
                    <h5 class="text-pet mb-3">
                        <i class="bi bi-share-fill"></i> Социальные сети
                    </h5>
                    <div class="d-flex gap-3">
                        @if($settings['social_vk'])
                            <a href="{{ $settings['social_vk'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-vk"></i> ВКонтакте
                            </a>
                        @endif
                        @if($settings['social_tg'])
                            <a href="{{ $settings['social_tg'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-telegram"></i> Telegram
                            </a>
                        @endif
                        @if($settings['social_instagram'])
                            <a href="{{ $settings['social_instagram'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-instagram"></i> Instagram
                            </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div style="width: 100%; height: 400px;">
                        <iframe
                            src="https://yandex.ru/map-widget/v1/?um=constructor%3A8a2b8b7a8f93c5e8c2c46a4a29e5f5a2f3f0f9f1be3b0e9d0b7d5f20b1b1f3b7&amp;source=constructor"
                            width="100%"
                            height="400"
                            frameborder="0"
                            style="border:0;"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection