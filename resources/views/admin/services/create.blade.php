@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Новая услуга</h1>

<form action="{{ route('admin.services.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Название *</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="slug" class="form-label">Slug (URL) *</label>
                <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" required>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Категория *</label>
                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">— Выберите категорию —</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="fixed_price" class="form-label">Цена работы (₽) *</label>
                <input type="number" name="fixed_price" id="fixed_price" class="form-control @error('fixed_price') is-invalid @enderror" value="{{ old('fixed_price') }}" step="0.01" min="0" required>
                @error('fixed_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Срок выполнения</label>
                <input type="text" name="duration" id="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration') }}" placeholder="Например: 1-2 дня">
                @error('duration')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Активна (показывается в каталоге)</label>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="short_description" class="form-label">Краткое описание</label>
                <textarea name="short_description" id="short_description" class="form-control @error('short_description') is-invalid @enderror" rows="2">{{ old('short_description') }}</textarea>
                @error('short_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Полное описание</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Материалы</label>
                <div class="border rounded p-3 bg-light">
                    @if($materials->isEmpty())
                        <p class="text-muted mb-0">Материалы не добавлены. Сначала создайте материалы в разделе "Материалы".</p>
                    @else
                        @foreach($materials as $material)
                            <div class="form-check">
                                <input type="checkbox" name="material_ids[]" value="{{ $material->id }}"
                                    class="form-check-input" id="material_{{ $material->id }}"
                                    {{ in_array($material->id, old('material_ids', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="material_{{ $material->id }}">
                                    {{ $material->name }} ({{ $material->price_per_unit }} ₽ / {{ $material->unit }})
                                </label>
                            </div>
                        @endforeach
                    @endif
                </div>
                @error('material_ids')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Создать</button>
    <a href="{{ route('admin.services') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection