@extends('admin.layout')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold"><i class="bi bi-people"></i> Пользователи</h3>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Заказов</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->orders->count() }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge bg-primary">Администратор</span>
                        @elseif($user->role === 'blocked')
                            <span class="badge bg-danger">Заблокирован</span>
                        @else
                            <span class="badge bg-success">Активен</span>
                        @endif
                    </td>
                    <td>
                        @if($user->role !== 'admin')
                            @if($user->role !== 'blocked')
                                <form method="POST" action="{{ route('admin.users.block', $user->id) }}" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Заблокировать">
                                        <i class="bi bi-lock"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.users.block', $user->id) }}" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Разблокировать">
                                        <i class="bi bi-unlock"></i>
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection