<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>СтройМаркет - Услуги по ремонту</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Хедер -->
    <header class="bg-dark text-white py-3 mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">
                <a href="{{ route('home') }}" class="text-white text-decoration-none">СтройМаркет</a>
            </h1>
            <div class="d-flex align-items-center gap-3">
                @guest
                    <a href="{{ route('catalog') }}" class="btn btn-outline-light">Каталог</a>
                    <form action="{{ route('catalog') }}" method="GET" class="d-flex" role="search">
                        <input type="text" name="q" class="form-control form-control-sm me-2"
                            placeholder="Поиск услуг..." value="{{ request('q') }}" aria-label="Поиск">
                        <button class="btn btn-sm btn-warning" type="submit">Найти</button>
                    </form>
                    <a href="{{ route('login') }}" class="btn btn-outline-light">Вход</a>
                    <a href="{{ route('register') }}" class="btn btn-warning">Регистрация</a>
                @else
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.index') }}" class="btn btn-warning">Админка</a>
                    @endif
                    <a href="{{ route('profile.index') }}" class="btn btn-outline-light">Мои заказы</a>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light">Корзина</a>
                    <span class="text-white">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning">Выйти</button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <!-- Основной контент страницы -->
    <main class="container flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 СтройМаркет. Все права защищены.</p>
            <p class="mb-0">Поддержка: support@stroymarket.local</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>