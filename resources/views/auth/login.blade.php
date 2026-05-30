@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <!-- убираем smailk иконку -->
                        <h4 class="mt-2">Вход в личный кабинет</h4>
                        <p class="text-muted" style="margin-top:4px;">Зайдите, чтобы оформлять заказы и смотреть бонусы</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-lg @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus>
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
                        </div>


                        <button type="submit" class="btn btn-pet btn-lg w-100 mb-3">
                            Войти
                        </button>
                    </form>

                    <hr>
                    <p class="text-center mb-0">
                        Нет аккаунта?
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none text-pet">
                            Зарегистрироваться
                        </a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection