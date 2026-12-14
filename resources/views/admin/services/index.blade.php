@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Услуги</h1>
    <a href="{{ route('admin.services.create') }}" class="btn btn-success">+ Добавить услугу</a>
</div>

@if($services->isEmpty())
    <div class="alert alert-info">Услуг пока нет.</div>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена работы</th>
                <th>Материалов</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category->name ?? '—' }}</td>
                    <td>{{ number_format($service->fixed_price, 0, ',', ' ') }} ₽</td>
                    <td>{{ $service->materials_count }}</td>
                    <td>
                        @if($service->is_active)
                            <span class="badge bg-success">Активна</span>
                        @else
                            <span class="badge bg-secondary">Скрыта</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-primary">Редактировать</a>
                        <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить услугу?')">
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