@extends('admin.layout')

@section('title', 'Управление заказами')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Заказы</h2>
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
                        <th>Товары</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>
                                @if($order->user)
                                    {{ $order->user->name }}<br>
                                    <small class="text-muted">{{ $order->user->email }}</small>
                                @else
                                    <span class="text-muted">Гость</span>
                                @endif
                            </td>
                            <td>
                                @foreach($order->items as $item)
                                    {{ $item->product->name ?? 'Удалён' }} x{{ $item->quantity }}<br>
                                @endforeach
                            </td>
                            <td><strong>{{ number_format($order->total_price, 0, ',', ' ') }} ₽</strong></td>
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
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick="editOrder({{ $order->id }}, '{{ $order->status }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Заказов пока нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
</div>

<!-- Модалка изменения статуса -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Изменить статус заказа #<span id="editOrderId"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3">
                        <label class="form-label">Статус</label>
                        <select name="status" id="editStatus" class="form-select">
                            <option value="pending">Ожидает</option>
                            <option value="processing">В обработке</option>
                            <option value="completed">Выполнен</option>
                            <option value="cancelled">Отменён</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editOrder(id, status) {
    document.getElementById('editId').value = id;
    document.getElementById('editOrderId').textContent = id;
    document.getElementById('editStatus').value = status;
    document.getElementById('editForm').action = '/admin/orders/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endsection