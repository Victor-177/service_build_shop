@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Отзывы</h1>

@if($reviews->isEmpty())
    <div class="alert alert-info">Отзывов пока нет.</div>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Услуга</th>
                <th>Оценка</th>
                <th>Текст</th>
                <th>Одобрен</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>{{ $review->user->name }}</td>
                    <td>{{ $review->service->name }}</td>
                    <td>{{ $review->rating }} ★</td>
                    <td>{{ Str::limit($review->text, 50) }}</td>
                    <td>
                        @if($review->is_approved)
                            <span class="badge bg-success">Да</span>
                        @else
                            <span class="badge bg-warning">Нет</span>
                        @endif
                    </td>
                    <td>
                        @if(!$review->is_approved)
                            <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить отзыв?')">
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