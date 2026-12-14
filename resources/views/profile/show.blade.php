@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="mb-4">
        <a href="{{ route('profile.index') }}" class="text-decoration-none">&larr; Назад к заказам</a>
    </div>

    <h1>Заказ №{{ $order->id }}</h1>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                    <p><strong>Статус:</strong>
                        @if($order->status === 'new')
                            <span class="badge bg-info">Новый</span>
                        @elseif($order->status === 'processing')
                            <span class="badge bg-warning">В работе</span>
                        @elseif($order->status === 'completed')
                            <span class="badge bg-success">Выполнен</span>
                        @elseif($order->status === 'cancelled')
                            <span class="badge bg-danger">Отменён</span>
                        @endif
                    </p>
                    @if($order->executor)
                        <p><strong>Исполнитель:</strong> {{ $order->executor->name }}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <p><strong>Адрес:</strong> {{ $order->address }}</p>
                    <p><strong>Телефон:</strong> {{ $order->phone }}</p>
                    @if($order->preferred_date)
                        <p><strong>Желаемая дата:</strong> {{ $order->preferred_date->format('d.m.Y') }}</p>
                    @endif
                    @if($order->comment)
                        <p><strong>Комментарий:</strong> {{ $order->comment }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <h3>Состав заказа</h3>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Услуга</th>
                    <th>Материал</th>
                    <th>Объём</th>
                    <th>Цена работы</th>
                    <th>Цена материала</th>
                    <th>Итого</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->service->name }}</td>
                        <td>{{ $item->material ? $item->material->name : 'Без материала' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->fixed_price, 2) }} ₽</td>
                        <td>{{ $item->material ? number_format($item->material_price, 2) : '0.00' }} ₽</td>
                        <td>{{ number_format($item->lineTotal(), 2) }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-end"><strong>Итого:</strong></td>
                    <td><strong>{{ number_format($order->total, 2) }} ₽</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection