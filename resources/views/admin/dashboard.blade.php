@extends('admin.layout')

@section('title', 'Панель управления')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Панель управления</h2>
</div>

<!-- Статистика -->
<div class="row g-3 mb-4">
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm text-center p-3">
            <i class="bi bi-box-seam text-primary" style="font-size:2rem"></i>
            <h4 class="mb-0 mt-2">{{ $stats['products'] }}</h4>
            <small class="text-muted">Товаров</small>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm text-center p-3">
            <i class="bi bi-diagram-3 text-success" style="font-size:2rem"></i>
            <h4 class="mb-0 mt-2">{{ $stats['categories'] }}</h4>
            <small class="text-muted">Категорий</small>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm text-center p-3">
            <i class="bi bi-bag text-warning" style="font-size:2rem"></i>
            <h4 class="mb-0 mt-2">{{ $stats['orders'] }}</h4>
            <small class="text-muted">Заказов</small>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm text-center p-3">
            <i class="bi bi-people text-info" style="font-size:2rem"></i>
            <h4 class="mb-0 mt-2">{{ $stats['users'] }}</h4>
            <small class="text-muted">Пользователей</small>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm text-center p-3">
            <i class="bi bi-chat-left-text text-danger" style="font-size:2rem"></i>
            <h4 class="mb-0 mt-2">{{ $stats['reviews'] }}</h4>
            <small class="text-muted">Отзывов на модерации</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Последние заказы -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <strong><i class="bi bi-bag"></i> Последние заказы</strong>
                <a href="{{ route('admin.orders') }}" class="float-end small">Все заказы →</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->user->name ?? 'Гость' }}</td>
                                <td>{{ number_format($order->total_price, 0, ',', ' ') }} ₽</td>
                                <td>
                                    @if($order->status === 'completed')
                                        <span class="badge bg-success">Выполнен</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge bg-warning text-dark">В обработке</span>
                                    @elseif($order->status === 'cancelled')
                                        <span class="badge bg-danger">Отменён</span>
                                    @else
                                        <span class="badge bg-secondary">Ожидает</span>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('d.m.Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Заказов пока нет</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Последние отзывы -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <strong><i class="bi bi-chat-left-text"></i> Последние отзывы</strong>
                <a href="{{ route('admin.reviews') }}" class="float-end small">Все отзывы →</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Пользователь</th>
                            <th>Товар</th>
                            <th>Текст</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReviews as $review)
                            <tr>
                                <td>{{ $review->user->name ?? 'Удалён' }}</td>
                                <td>{{ $review->product->name ?? 'Магазин' }}</td>
                                <td>{{ Str::limit($review->text, 50) }}</td>
                                <td>
                                    @if($review->is_approved)
                                        <span class="badge bg-success">Опубликован</span>
                                    @else
                                        <span class="badge bg-warning text-dark">На модерации</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Отзывов пока нет</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection