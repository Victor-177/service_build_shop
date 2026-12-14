@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Бригады</h1>
    <a href="{{ route('admin.executors.create') }}" class="btn btn-success">+ Добавить бригаду</a>
</div>

@if($executors->isEmpty())
    <div class="alert alert-info">Бригады пока не добавлены.</div>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Телефон</th>
                <th>Категории</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($executors as $executor)
                <tr>
                    <td>{{ $executor->id }}</td>
                    <td>{{ $executor->name }}</td>
                    <td>{{ $executor->phone }}</td>
                    <td>{{ $executor->categories->pluck('name')->join(', ') }}</td>
                    <td>
                        @if($executor->is_active)
                            <span class="badge bg-success">Активна</span>
                        @else
                            <span class="badge bg-secondary">Скрыта</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.executors.edit', $executor->id) }}" class="btn btn-sm btn-primary">Редактировать</a>
                        <form action="{{ route('admin.executors.destroy', $executor->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить бригаду?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection