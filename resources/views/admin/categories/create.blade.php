@extends('layouts.admin')
@section('content')
<h1>Новая категория</h1>
<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label>Название</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label>Slug</label><input type="text" name="slug" class="form-control" required></div>
    <button class="btn btn-success">Создать</button>
    <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection