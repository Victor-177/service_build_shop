@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Заказы</h1>

@if($orders->isEmpty())
    <div class="alert alert-info">Заказов пока нет.</div>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>№</th>
                <th>Клиент</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Бригада</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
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
                    <td>{{ $order->executor->name ?? '—' }}</td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select form-select-sm">
                                <option value="new" {{ $order->status === 'new' ? 'selected' : '' }}>Новый</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>В работе</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Выполнен</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Отменён</option>
                            </select>
                            <select name="executor_id" class="form-select form-select-sm">
                                <option value="">— Без бригады —</option>
                                @foreach($executors as $executor)
                                    <option value="{{ $executor->id }}" {{ $order->executor_id === $executor->id ? 'selected' : '' }}>
                                        {{ $executor->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Сохранить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection