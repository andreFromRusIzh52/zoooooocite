@extends('admin.layout')

@section('title', 'Управление статьями')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Статьи</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg"></i> Добавить статью
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Управление тегами -->
<div class="card mb-4">
    <div class="card-header">
        <strong>Теги</strong>
        <span class="badge bg-secondary">{{ $tags->count() }}</span>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 mb-3">
            @forelse($tags as $tag)
                <span class="badge bg-light text-dark border">
                    {{ $tag->name }}
                    <a href="#" onclick="event.preventDefault(); document.getElementById('deleteTag{{ $tag->id }}').submit();" class="text-danger ms-1" title="Удалить">&times;</a>
                </span>
                <form id="deleteTag{{ $tag->id }}" action="{{ route('admin.tags.delete', $tag->id) }}" method="POST" style="display:none">
                    @csrf @method('DELETE')
                </form>
            @empty
                <span class="text-muted">Тегов пока нет</span>
            @endforelse
        </div>
        <form action="{{ route('admin.tags.store') }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="name" class="form-control form-control-sm" placeholder="Новый тег" required style="max-width:200px">
            <button type="submit" class="btn btn-sm btn-outline-primary">Добавить тег</button>
        </form>
    </div>
</div>

<!-- Список статей -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Теги</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>{{ $article->id }}</td>
                            <td>{{ $article->title }}</td>
                            <td>
                                @foreach($article->tags as $tag)
                                    <span class="badge bg-light text-dark border me-1">{{ $tag->name }}</span>
                                @endforeach
                            </td>
                            <td>{{ $article->created_at->format('d.m.Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editArticle({{ $article->id }}, '{{ addslashes($article->title) }}', '{{ addslashes($article->slug) }}')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.articles.delete', $article->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Удалить статью?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Статей пока нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $articles->links() }}
    </div>
</div>

<!-- Модалка добавления -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.articles.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Новая статья</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Название *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug (авто)</label>
                        <input type="text" name="slug" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Содержание *</label>
                        <textarea name="content" class="form-control" rows="8" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL изображения</label>
                        <input type="text" name="image" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Теги</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <div class="form-check">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="form-check-input" id="addTag{{ $tag->id }}">
                                    <label class="form-check-label" for="addTag{{ $tag->id }}">{{ $tag->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-primary">Добавить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Модалка редактирования -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Редактировать статью</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3">
                        <label class="form-label">Название *</label>
                        <input type="text" name="title" id="editTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" id="editSlug" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Содержание *</label>
                        <textarea name="content" id="editContent" class="form-control" rows="8" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL изображения</label>
                        <input type="text" name="image" id="editImage" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Теги</label>
                        <div id="editTagsContainer" class="d-flex flex-wrap gap-2"></div>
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
var allTags = @json($tags);

function editArticle(id, title, slug) {
    document.getElementById('editId').value = id;
    document.getElementById('editTitle').value = title;
    document.getElementById('editSlug').value = slug;
    document.getElementById('editForm').action = '/admin/articles/' + id;

    // Подгрузка данных статьи через AJAX
    fetch('/admin/articles/' + id + '/edit-data')
        .then(r => r.json())
        .then(data => {
            document.getElementById('editContent').value = data.content || '';
            document.getElementById('editImage').value = data.image || '';

            var container = document.getElementById('editTagsContainer');
            container.innerHTML = '';
            allTags.forEach(function(tag) {
                var checked = data.tag_ids && data.tag_ids.includes(tag.id) ? 'checked' : '';
                container.innerHTML += '<div class="form-check">' +
                    '<input type="checkbox" name="tags[]" value="' + tag.id + '" class="form-check-input" id="editTag' + tag.id + '" ' + checked + '>' +
                    '<label class="form-check-label" for="editTag' + tag.id + '">' + tag.name + '</label></div>';
            });

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
}
</script>
@endsection