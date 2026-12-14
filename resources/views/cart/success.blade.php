@extends('layouts.app')

@section('content')
    <div class="text-center mt-5">
        <h1 class="text-success mb-4">Спасибо за заказ!</h1>
        <p class="fs-4">Ваш заказ <strong>№{{ $order->id }}</strong> успешно создан.</p>
        <p class="text-muted">Наш менеджер свяжется с вами в ближайшее время.</p>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <h4 class="card-title">Ваш заказ</h4>
            @foreach($order->items as $item)
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>
                        {{ $item->service->name }} ({{ $item->quantity }} ед.
                        @if($item->material), материал: {{ $item->material->name }}@endif)
                    </span>
                    <span>{{ number_format($item->lineTotal(), 0, ',', ' ') }} ₽</span>
                </div>
            @endforeach
            <div class="d-flex justify-content-between py-2 fw-bold">
                <span>Итого:</span>
                <span>{{ number_format($order->total, 0, ',', ' ') }} ₽</span>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('profile.index') }}" class="btn btn-outline-primary me-2">Мои заказы</a>
        <a href="{{ route('home') }}" class="btn btn-primary">Вернуться на главную</a>
    </div>
@endsection