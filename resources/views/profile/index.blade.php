
@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="section-title fs-2 mb-4">Личный кабинет</h1>
    @if(session('success'))<div class="alert alert-success alert-pet">{{ session('success') }}</div>@endif
    <div class="row g-4">
        <div class="col-md-3">
            <div class="list-group">
                <a href="{{ route('profile') }}" class="list-group-item list-group-item-action active">Профиль</a>
                <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action">Мои заказы</a>
                <a href="{{ route('favorites') }}" class="list-group-item list-group-item-action">Избранное</a>
                <a href="{{ route('profile.addresses') }}" class="list-group-item list-group-item-action">Адреса доставки</a>
            </div>
        </div>
        <div class="col-md-9"><div class="card border-0 shadow-sm rounded-3 p-4">
            <h5 class="text-pet mb-3">Данные профиля</h5>
            <form method="POST" action="{{ route('profile.update') }}">@csrf
                <div class="mb-3"><label class="form-label">Имя</label><input type="text" name="name" value="{{ $user->name }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ $user->email }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Телефон</label><input type="tel" name="phone" value="{{ $user->phone }}" class="form-control"></div>
                <button type="submit" class="btn btn-pet">Сохранить</button>
            </form>
        </div></div>
    </div>
</div>
@endsection