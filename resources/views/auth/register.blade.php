@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <!-- убираем smailk иконку -->
                        <h4 class="mt-2">Регистрация</h4>
                        <p class="text-muted" style="margin-top:4px;">Создайте аккаунт в зоомагазине Лапкин</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Имя</label>
                            <input type="text" name="name"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Пароль</label>
                            <input type="password"
                                   name="password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Минимум 8 символов</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Подтвердите пароль</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-pet btn-lg w-100 mb-3">
                            Зарегистрироваться
                        </button>
                    </form>

                    <hr>
                    <p class="text-center mb-0">
                        Уже есть аккаунт?
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-pet">
                            Войти
                        </a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection