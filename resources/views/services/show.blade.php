@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <a href="{{ route('home') }}" class="text-decoration-none">&larr; Назад в каталог</a>
    </div>

    <div class="row">
        <!-- Левая часть: Описание -->
        <div class="col-md-7">
            <h1 class="display-5">{{ $service->name }}</h1>
            <p class="text-muted lead">{{ $service->short_description }}</p>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Описание услуги</h4>
                    <p class="card-text">{{ $service->description ?? 'Подробное описание пока не добавлено.' }}</p>
                    <p class="mb-0"><strong>Срок выполнения:</strong> {{ $service->duration ?? 'Не указан' }}</p>
                </div>
            </div>
        </div>

        <!-- Правая часть: Цена и Материалы -->
        <div class="col-md-5">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h2 class="mb-3">{{ $service->fixed_price }} ₽ <small class="text-muted fs-6">/ работа</small></h2>
                    
                    @if($service->materials->count() > 0)
                        <h5 class="mt-4">Доступные материалы</h5>
                        <p class="text-muted small">Итоговая цена рассчитывается индивидуально в корзине.</p>
                        
                        <ul class="list-group mb-4">
                            @foreach($service->materials as $material)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $material->name }}
                                    <span class="badge bg-primary rounded-pill">{{ $material->price_per_unit }} ₽ / {{ $material->unit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <form action="{{ route('cart.add', $service->id) }}" method="POST">
                        @csrf
                        @if($service->materials->count() > 0)
                            <div class="mb-3">
                                <label class="form-label">Выберите материал:</label>
                                <select name="material_id" class="form-select">
                                    <option value="">Без материала (только работа)</option>
                                    @foreach($service->materials as $material)
                                        <option value="{{ $material->id }}">{{ $material->name }} (+{{ $material->price_per_unit }} ₽ / {{ $material->unit }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Объем (кол-во)</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" step="0.1" required>
                        </div>

                        <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">Добавить в корзину</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Блок отзывов -->
    <div class="mt-5">
        <h3>Отзывы ({{ $service->reviews_count }})</h3>

        @if($service->reviews->where('is_approved', true)->count() > 0)
            @foreach($service->reviews->where('is_approved', true) as $review)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title mb-1">{{ $review->user->name }}</h6>
                                <div>
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="text-warning">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <div>
                                <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                                @if(Auth::check() && (Auth::id() === $review->user_id || Auth::user()->role === 'admin'))
                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger ms-2" onclick="return confirm('Удалить отзыв?')">Удалить</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <p class="card-text mt-2">{{ $review->text }}</p>
                    </div>
                </div>
            @endforeach
        @else
            <p class="text-muted">Пока нет отзывов. Будьте первым!</p>
        @endif

        @auth
            <div class="card mt-4">
                <div class="card-body">
                    <h5>Оставить отзыв</h5>
                    <form action="{{ route('reviews.store', $service->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Оценка:</label>
                            <select name="rating" class="form-select" required>
                                <option value="5">5 — Отлично</option>
                                <option value="4">4 — Хорошо</option>
                                <option value="3">3 — Нормально</option>
                                <option value="2">2 — Плохо</option>
                                <option value="1">1 — Ужасно</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Текст отзыва:</label>
                            <textarea name="text" class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                    </form>
                </div>
            </div>
        @else
            <p class="text-muted mt-3">
                <a href="{{ route('login') }}">Войдите</a>, чтобы оставить отзыв.
            </p>
        @endauth
    </div>
@endsection