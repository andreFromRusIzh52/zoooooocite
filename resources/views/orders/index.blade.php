@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="section-title fs-2 mb-4">Мои заказы</h1>

    @php
        $statusLabels = [
            'pending' => 'Ожидает',
            'processing' => 'В обработке',
            'completed' => 'Выполнен',
            'cancelled' => 'Отменён',
        ];

        $statusClasses = [
            'pending' => 'bg-secondary',
            'processing' => 'bg-warning text-dark',
            'completed' => 'bg-success',
            'cancelled' => 'bg-danger',
        ];
    @endphp

    @forelse($orders as $order)
        <div class="card border-0 shadow-sm rounded-3 p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Заказ #{{ $order->id }}</h6>
                    <small class="text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</small>
                </div>
                <div class="text-end">
                    <span class="badge {{ $statusClasses[$order->status] ?? 'bg-pet' }}">
                        {{ $statusLabels[$order->status] ?? 'Ожидает' }}
                    </span>
                    <div class="fw-bold mt-1">{{ number_format($order->total_price, 0, '', ' ') }} &#8381;</div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-2">
                <a href="{{ route('order.success', $order->id) }}" class="btn btn-sm btn-outline-pet">Подробнее</a>
                <form method="POST" action="{{ route('order.repeat', $order->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Повторить</button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-bag fs-1"></i>
            <p class="mt-2">У вас пока нет заказов</p>
            <a href="{{ route('catalog') }}" class="btn btn-pet">В каталог</a>
        </div>
    @endforelse

    {{ $orders->links() }}
</div>
@endsection