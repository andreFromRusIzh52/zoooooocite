@extends('layouts.app')

@section('content')
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('profile') }}">Личный кабинет</a></li>
                <li class="breadcrumb-item active">Адреса доставки</li>
            </ol>
        </nav>

        <h1 class="section-title fs-2 mb-4">Адреса доставки</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row mt-4">
            <div class="col-lg-7">
                @forelse($addresses as $address)
                    <div class="card border-0 shadow-sm rounded-3 mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <p class="mb-0">
                                <i class="bi bi-geo-alt text-pet"></i>
                                <strong>{{ $address->full }}</strong>
                            </p>
                            <form action="{{ route('profile.addresses.delete', $address->id) }}" method="POST" onsubmit="return confirm('Удалить адрес?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Удалить
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="card border-0 shadow-sm rounded-3 p-4 text-center text-muted">
                        <i class="bi bi-geo-alt" style="font-size:2rem"></i>
                        <p class="mt-2">Адресов пока нет. Добавьте первый.</p>
                    </div>
                @endforelse
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-pet text-white">
                        <strong><i class="bi bi-plus-circle"></i> Новый адрес</strong>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.addresses.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Город *</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Улица *</label>
                                <input type="text" name="street" class="form-control" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Дом *</label>
                                    <input type="text" name="house" class="form-control" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Квартира</label>
                                    <input type="text" name="apartment" class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pet w-100">
                                <i class="bi bi-plus-lg"></i> Добавить адрес
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('profile') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left"></i> Назад в профиль
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection