@extends('admin.layout')

@section('title', 'Настройки сайта')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Настройки сайта</h2>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <strong>Основные</strong>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Название сайта</label>
                <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $settings['site_name'] ?? 'Лапкин') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Описание сайта</label>
                <textarea name="site_description" class="form-control" rows="2">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <strong>Контактные данные</strong>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Телефон (отображаемый)</label>
                <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}">
                <small class="text-muted">Как выглядит на сайте, например: +7 (800) 555-35-35</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Телефон для кнопки «Позвонить»</label>
                <input type="text" name="contact_phone_raw" class="form-control" value="{{ old('contact_phone_raw', $settings['contact_phone_raw'] ?? '') }}" placeholder="+78005553535">
                <small class="text-muted">Чистый номер без скобок и пробелов, для ссылки tel:. Пример: +78005553535</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Адрес</label>
                <input type="text" name="contact_address" class="form-control" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Режим работы</label>
                <input type="text" name="contact_working_hours" class="form-control" value="{{ old('contact_working_hours', $settings['contact_working_hours'] ?? '') }}">
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <strong>Социальные сети</strong>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">ВКонтакте</label>
                <input type="text" name="social_vk" class="form-control" value="{{ old('social_vk', $settings['social_vk'] ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Telegram</label>
                <input type="text" name="social_tg" class="form-control" value="{{ old('social_tg', $settings['social_tg'] ?? '') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Instagram</label>
                <input type="text" name="social_instagram" class="form-control" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Сохранить настройки
    </button>
</form>
@endsection