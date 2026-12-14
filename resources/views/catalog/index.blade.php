@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Меню категорий (слева) -->
    <div class="col-md-3 mb-4">
        <div class="list-group">
            <a href="{{ route('catalog') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                Все категории
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat->id]) }}" 
                   class="list-group-item list-group-item-action {{ request('category') == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Список услуг (справа) -->
    <div class="col-md-9">
        <h1 class="mb-4">Каталог услуг</h1>

        <!-- Поиск -->
        <form action="{{ route('catalog') }}" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Поиск услуг..." value="{{ request('q') }}">
                <button class="btn btn-warning" type="submit">Найти</button>
            </div>
        </form>

        <!-- Результаты -->
        @if($services->isEmpty())
            <div class="alert alert-info">
                @if(request('q') || request('category'))
                    По вашему запросу ничего не найдено.
                @else
                    В каталоге пока нет услуг.
                @endif
            </div>
        @else
            <p class="text-muted mb-3">Найдено услуг: {{ $services->count() }}</p>
            <div class="row">
                @foreach($services as $service)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none">
                                        {{ $service->name }}
                                    </a>
                                </h5>
                                <p class="text-muted small mb-2">
                                    <span class="badge bg-secondary">{{ $service->category->name ?? 'Без категории' }}</span>
                                </p>
                                <p class="card-text">{{ $service->short_description }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fs-5 fw-bold">{{ number_format($service->fixed_price, 0, ',', ' ') }} ₽</span>
                                    <a href="{{ route('services.show', $service->slug) }}" class="btn btn-warning btn-sm">Подробнее</a>
                                </div>
                                @if($service->duration)
                                    <small class="text-muted d-block mt-2">⏱ {{ $service->duration }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection