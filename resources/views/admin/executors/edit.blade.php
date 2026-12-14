@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Редактировать бригаду</h1>

<form action="{{ route('admin.executors.update', $executor->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Название *</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $executor->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Телефон</label>
                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $executor->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $executor->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" {{ old('is_active', $executor->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Активна</label>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $executor->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Категории</label>
                <div class="border rounded p-3 bg-light">
                    @if($categories->isEmpty())
                        <p class="text-muted mb-0">Категории не добавлены.</p>
                    @else
                        @php
                            $attachedCategoryIds = old('category_ids', $executor->categories->pluck('id')->toArray());
                        @endphp
                        @foreach($categories as $category)
                            <div class="form-check">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                    class="form-check-input" id="category_{{ $category->id }}"
                                    {{ in_array($category->id, $attachedCategoryIds) ? 'checked' : '' }}>
                                <label class="form-check-label" for="category_{{ $category->id }}">
                                    {{ $category->name }}
                                </label>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="{{ route('admin.executors') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection