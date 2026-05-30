@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-tag"></i> Промокоды</h3>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="table-responsive mb-4">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Код</th>
                <th>Скидка</th>
                <th>Мин. сумма</th>
                <th>Использований</th>
                <th>Действителен до</th>
                <th>Активен</th>
            </tr>
        </thead>
        <tbody>
            @foreach($promoCodes as $code)
                <tr>
                    <td><code>{{ $code->code }}</code></td>
                    <td>{{ $code->discount_percent }}%</td>
                    <td>{{ number_format($code->min_order_amount, 0, '', ' ') }} ₽</td>
                    <td>{{ $code->used_count }} / {{ $code->max_uses }}</td>
                    <td>{{ $code->valid_until ? $code->valid_until->format('d.m.Y') : '-' }}</td>
                    <td>
                        @if($code->is_active)
                            <span class="badge bg-success">Да</span>
                        @else
                            <span class="badge bg-secondary">Нет</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header"><h5 class="mb-0">Создать промокод</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.promo-codes.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Код *</label>
                    <input type="text" name="code" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Скидка % *</label>
                    <input type="number" name="discount_percent" class="form-control" min="1" max="100" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Мин. сумма</label>
                    <input type="number" name="min_order_amount" class="form-control" min="0" value="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Макс. исп.</label>
                    <input type="number" name="max_uses" class="form-control" min="1" value="100">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Действителен до</label>
                    <input type="date" name="valid_until" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-pet w-100"><i class="bi bi-plus-lg"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection