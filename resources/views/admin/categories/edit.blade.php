@extends('layouts.admin')
@section('content')
<h1>Редактировать категорию</h1>
<form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label>Название</label><input type="text" name="name" class="form-control" value="{{ $category->name }}" required></div>
    <div class="mb-3"><label>Slug</label><input type="text" name="slug" class="form-control" value="{{ $category->slug }}" required></div>
    <button class="btn btn-primary">Сохранить</button>
    <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection