@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Пользователи</h5>
                <p class="card-text fs-3">{{ $stats['users'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Услуги</h5>
                <p class="card-text fs-3">{{ $stats['services'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Заказы</h5>
                <p class="card-text fs-3">{{ $stats['orders'] }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">На модерации</h5>
                <p class="card-text fs-3">{{ $stats['pending_reviews'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Последние заказы</h5>
            </div>
            <div class="card-body">
                @if($recentOrders->isEmpty())
                    <p class="text-muted">Заказов пока нет.</p>
                @else
                    <table class="table">
                        <thead>
                            <tr>
                                <th>№</th>
                                <th>Клиент</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th>Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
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
                                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Управление</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.categories') }}" class="list-group-item list-group-item-action">📁 Категории</a>
                <a href="{{ route('admin.services') }}" class="list-group-item list-group-item-action">🔧 Услуги</a>
                <a href="{{ route('admin.materials') }}" class="list-group-item list-group-item-action">📦 Материалы</a>
                <a href="{{ route('admin.executors') }}" class="list-group-item list-group-item-action">👷 Бригады</a>
                <a href="{{ route('admin.orders') }}" class="list-group-item list-group-item-action">📋 Заказы</a>
                <a href="{{ route('admin.reviews') }}" class="list-group-item list-group-item-action">⭐ Отзывы</a>
                <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">👥 Пользователи</a>
            </div>
        </div>
    </div>
</div>
@endsection