@extends('admin.layout')

@section('title', 'Управление товарами')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Товары</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-lg"></i> Добавить товар
    </button>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Бренд</th>
                        <th>Цена</th>
                        <th>Скидка %</th>
                        <th>Животное</th>
                        <th>Возраст</th>
                        <th>Популяр.</th>
                        <th>Новинка</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '—' }}</td>
                            <td>{{ $product->brand ?? '—' }}</td>
                            <td>{{ number_format($product->price, 0, ',', ' ') }} ₽</td>
                            <td>
                                @if($product->discount_percent > 0)
                                    <span class="badge bg-danger">{{ $product->discount_percent }}%</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $product->animal_type ?? '—' }}</td>
                            <td>{{ $product->age_type ?? '—' }}</td>
                            <td>
                                @if($product->is_popular)
                                    <span class="badge bg-success">Да</span>
                                @else
                                    <span class="text-muted">Нет</span>
                                @endif
                            </td>
                            <td>
                                @if($product->is_new)
                                    <span class="badge bg-info">Да</span>
                                @else
                                    <span class="text-muted">Нет</span>
                                @endif
                            </td>
                            <td>
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary me-1"
                                        onclick="editProduct({{ $product->id }})">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form action="{{ route('admin.products.delete', $product->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Удалить товар?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-3">Товаров пока нет</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $products->links() }}
    </div>
</div>

<!-- Модалка добавления -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Новый товар</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Название *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Slug (авто)</label>
                            <input type="text" name="slug" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Категория *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Бренд</label>
                            <input type="text" name="brand" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Цена (₽) *</label>
                            <input type="number" name="price" class="form-control" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Скидка (%)</label>
                            <input type="number" name="discount_percent" class="form-control" min="0" max="100" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Остаток *</label>
                            <input type="number" name="stock" class="form-control" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Тип животного</label>
                            <select name="animal_type" class="form-select">
                                <option value="">—</option>
                                <option value="Собаки">Собаки</option>
                                <option value="Кошки">Кошки</option>
                                <option value="Птицы">Птицы</option>
                                <option value="Рыбки">Рыбки</option>
                                <option value="Грызуны">Грызуны</option>
                                <option value="Рептилии">Рептилии</option>
                                <option value="Другое">Другое</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Возраст животного</label>
                            <select name="age_type" class="form-select">
                                <option value="">—</option>
                                <option value="Щенки">Щенки</option>
                                <option value="Взрослые">Взрослые</option>
                                <option value="Пожилые">Пожилые</option>
                                <option value="Котята">Котята</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">URL картинки</label>
                            <input type="text" name="image" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check mt-2">
                                <input type="checkbox" name="is_popular" value="1" class="form-check-input" id="addPopular">
                                <label class="form-check-label" for="addPopular">Популярный</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mt-2">
                                <input type="checkbox" name="is_new" value="1" class="form-check-input" id="addNew">
                                <label class="form-check-label" for="addNew">Новинка</label>
                            </div>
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
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Редактировать товар</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Название *</label>
                            <input type="text" name="name" id="editName" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" id="editSlug" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Категория *</label>
                            <select name="category_id" id="editCategoryId" class="form-select" required>
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Бренд</label>
                            <input type="text" name="brand" id="editBrand" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Цена (₽) *</label>
                            <input type="number" name="price" id="editPrice" class="form-control" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Скидка (%)</label>
                            <input type="number" name="discount_percent" id="editDiscount" class="form-control" min="0" max="100">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Остаток *</label>
                            <input type="number" name="stock" id="editStock" class="form-control" min="0" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Тип животного</label>
                            <select name="animal_type" id="editAnimalType" class="form-select">
                                <option value="">—</option>
                                <option value="Собаки">Собаки</option>
                                <option value="Кошки">Кошки</option>
                                <option value="Птицы">Птицы</option>
                                <option value="Рыбки">Рыбки</option>
                                <option value="Грызуны">Грызуны</option>
                                <option value="Рептилии">Рептилии</option>
                                <option value="Другое">Другое</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Возраст животного</label>
                            <select name="age_type" id="editAgeType" class="form-select">
                                <option value="">—</option>
                                <option value="Щенки">Щенки</option>
                                <option value="Взрослые">Взрослые</option>
                                <option value="Пожилые">Пожилые</option>
                                <option value="Котята">Котята</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">URL картинки</label>
                            <input type="text" name="image" id="editImage" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description" id="editDescription" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check mt-2">
                                <input type="checkbox" name="is_popular" value="1" class="form-check-input" id="editPopular">
                                <label class="form-check-label" for="editPopular">Популярный</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check mt-2">
                                <input type="checkbox" name="is_new" value="1" class="form-check-input" id="editNew">
                                <label class="form-check-label" for="editNew">Новинка</label>
                            </div>
                        </div>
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
function editProduct(id) {
    document.getElementById('editId').value = id;
    document.getElementById('editForm').action = '/admin/products/' + id;

    fetch('/admin/products/' + id + '/edit-data')
        .then(function(response) {
            return response.json();
        })
        .then(function(d) {
            document.getElementById('editName').value = d.name || '';
            document.getElementById('editSlug').value = d.slug || '';
            document.getElementById('editCategoryId').value = d.category_id || '';
            document.getElementById('editPrice').value = d.price || '';
            document.getElementById('editStock').value = d.stock || '';
            document.getElementById('editBrand').value = d.brand || '';
            document.getElementById('editAnimalType').value = d.animal_type || '';
            document.getElementById('editAgeType').value = d.age_type || '';
            document.getElementById('editDiscount').value = d.discount_percent || 0;
            document.getElementById('editImage').value = d.image || '';
            document.getElementById('editDescription').value = d.description || '';
            document.getElementById('editPopular').checked = d.is_popular == 1;
            document.getElementById('editNew').checked = d.is_new == 1;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        })
        .catch(function(err) {
            console.error('Ошибка загрузки данных товара:', err);
            alert('Не удалось загрузить данные товара');
        });
}
</script>
@endsection