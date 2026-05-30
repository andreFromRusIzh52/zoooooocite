@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="bi bi-tags"></i> Акции</h3>
    <button type="button" class="btn btn-pet" data-bs-toggle="modal" data-bs-target="#addPromotionModal">
        <i class="bi bi-plus-lg"></i> Добавить акцию
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Теги</th>
                <th>Скидка %</th>
                <th>Период</th>
                <th>Активна</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($promotions as $promo)
                <tr>
                    <td>{{ $promo->id }}</td>
                    <td>{{ $promo->title }}</td>
                    <td>
                        @if($promo->tags->count() > 0)
                            @foreach($promo->tags as $tag)
                                <span class="badge bg-secondary me-1">{{ $tag->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($promo->discount_percent)
                            {{ $promo->discount_percent }}%
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $promo->start_date->format('d.m.Y') }} — {{ $promo->end_date->format('d.m.Y') }}</td>
                    <td>
                        @if($promo->is_active)
                            <span class="badge bg-success">Да</span>
                        @else
                            <span class="badge bg-secondary">Нет</span>
                        @endif
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editPromotion({{ $promo->id }}, '{{ addslashes($promo->title ?? '') }}', {{ $promo->discount_percent ?? 'null' }}, '{{ $promo->start_date }}', '{{ $promo->end_date }}', {{ $promo->is_active ? 'true' : 'false' }}, '{{ addslashes($promo->description ?? '') }}', '{{ $promo->tags->pluck('id')->join(',') }}')" title="Редактировать">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.promotions.delete', $promo->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Модалка добавления --}}
<div class="modal fade" id="addPromotionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.promotions.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Добавить акцию</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Заголовок *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Скидка (%)</label>
                            <input type="number" name="discount_percent" class="form-control" min="0" max="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Дата начала *</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Дата окончания *</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Описание</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Теги</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($tags as $tag)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="addPromoTag{{ $tag->id }}">
                                        <label class="form-check-label small" for="addPromoTag{{ $tag->id }}">{{ $tag->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addPromoActive" checked>
                                <label class="form-check-label" for="addPromoActive">Активна</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-pet">Добавить</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Модалка редактирования --}}
<div class="modal fade" id="editPromotionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="editPromotionForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Редактировать акцию</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Заголовок *</label>
                            <input type="text" name="title" id="editPromoTitle" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Скидка (%)</label>
                            <input type="number" name="discount_percent" id="editPromoDiscount" class="form-control" min="0" max="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Дата начала *</label>
                            <input type="date" name="start_date" id="editPromoStart" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Дата окончания *</label>
                            <input type="date" name="end_date" id="editPromoEnd" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Описание</label>
                            <textarea name="description" id="editPromoDesc" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Теги</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($tags as $tag)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="editPromoTag{{ $tag->id }}">
                                        <label class="form-check-label small" for="editPromoTag{{ $tag->id }}">{{ $tag->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editPromoActive">
                                <label class="form-check-label" for="editPromoActive">Активна</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-pet">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editPromotion(id, title, discount, start, end, active, desc, tagIds) {
    document.getElementById('editPromotionForm').action = '/admin/promotions/' + id;
    document.getElementById('editPromoTitle').value = title;
    document.getElementById('editPromoDiscount').value = discount || '';
    document.getElementById('editPromoStart').value = start;
    document.getElementById('editPromoEnd').value = end;
    document.getElementById('editPromoActive').checked = active;
    document.getElementById('editPromoDesc').value = desc;

    var selectedTags = tagIds ? tagIds.split(',') : [];
    document.querySelectorAll('#editPromotionModal input[name="tags[]"]').forEach(function(cb) {
        cb.checked = selectedTags.includes(cb.value);
    });

    new bootstrap.Modal(document.getElementById('editPromotionModal')).show();
}
</script>
@endsection