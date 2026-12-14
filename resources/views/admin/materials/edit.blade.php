@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Редактировать материал</h1>

<form action="{{ route('admin.materials.update', $material->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Название *</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $material->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="unit" class="form-label">Единица измерения *</label>
        <input type="text" name="unit" id="unit" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $material->unit) }}" required>
        @error('unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price_per_unit" class="form-label">Цена за единицу (₽) *</label>
        <input type="number" name="price_per_unit" id="price_per_unit" class="form-control @error('price_per_unit') is-invalid @enderror" value="{{ old('price_per_unit', $material->price_per_unit) }}" step="0.01" min="0" required>
        @error('price_per_unit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="{{ route('admin.materials') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection