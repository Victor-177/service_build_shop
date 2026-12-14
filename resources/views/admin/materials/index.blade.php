@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Материалы</h1>
    <a href="{{ route('admin.materials.create') }}" class="btn btn-success">+ Добавить материал</a>
</div>

@if($materials->isEmpty())
    <div class="alert alert-info">Материалы пока не добавлены.</div>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Единица измерения</th>
                <th>Цена за единицу</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materials as $material)
                <tr>
                    <td>{{ $material->id }}</td>
                    <td>{{ $material->name }}</td>
                    <td>{{ $material->unit }}</td>
                    <td>{{ number_format($material->price_per_unit, 2) }} ₽</td>
                    <td>
                        <a href="{{ route('admin.materials.edit', $material->id) }}" class="btn btn-sm btn-primary">Редактировать</a>
                        <form action="{{ route('admin.materials.destroy', $material->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить материал?')">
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