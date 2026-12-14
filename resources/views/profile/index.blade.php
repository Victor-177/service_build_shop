@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Мои заказы</h1>

    @if($orders->isEmpty())
        <div class="alert alert-info">
            У вас пока нет заказов. <a href="{{ route('catalog') }}">Перейти в каталог</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>№ Заказа</th>
                        <th>Дата</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ number_format($order->total, 2) }} ₽</td>
                            <td>
                                @if($order->status === 'new')
                                    <span class="badge bg-info">Новый</span>
                                @elseif($order->status === 'processing')
                                    <span class="badge bg-warning">В работе</span>
                                @elseif($order->status === 'completed')
                                    <span class="badge bg-success">Выполнен</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="badge bg-danger">Отменён</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('profile.show', $order->id) }}" class="btn btn-sm btn-primary">
                                    Подробнее
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection