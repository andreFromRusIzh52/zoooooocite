@extends('admin.layout')

@section('title', 'Модерация отзывов')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Отзывы</h2>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Товар</th>
                        <th>Текст</th>
                        <th>Рейтинг</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>
                                @if($review->user)
                                    {{ $review->user->name }}
                                @else
                                    <span class="text-muted">Удалён</span>
                                @endif
                            </td>
                            <td>
                                @if($review->product)
                                    {{ $review->product->name }}
                                @else
                                    <span class="text-muted">Отзыв на магазин</span>
                                @endif
                            </td>
                            <td style="max-width:300px">{{ Str::limit($review->text, 100) }}</td>
                            <td>
                                @if($review->rating)
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill text-warning"></i>
                                        @else
                                            <i class="bi bi-star text-muted"></i>
                                        @endif
                                    @endfor
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($review->is_approved)
                                    <span class="badge bg-success">Опубликован</span>
                                @else
                                    <span class="badge bg-warning text-dark">На модерации</span>
                                @endif
                            </td>
                            <td>{{ $review->created_at->format('d.m.Y') }}</td>
                            <td>
                                @if(!$review->is_approved)
                                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" style="display:inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-sm btn-outline-success me-1" title="Опубликовать"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST" style="display:inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-sm btn-outline-warning me-1" title="Отклонить"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Удалить отзыв?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Удалить"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">Отзывов пока нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $reviews->links() }}
    </div>
</div>
@endsection