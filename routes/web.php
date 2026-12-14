<?php
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Страница конкретной услуги
Route::get('/service/{slug}', [ServiceController::class, 'show'])->name('services.show');

Auth::routes();

// Каталог с поиском и фильтрацией
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');

// Отзывы (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::post('/service/{service}/review', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/review/{review}', [App\Http\Controllers\ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Модерация отзывов (только админ)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/review/{review}/approve', [App\Http\Controllers\ReviewController::class, 'approve'])->name('reviews.approve');
});

// Корзина (только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{service}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    // Личный кабинет
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/order/{order}', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('cart.process');
    Route::get('/order/success/{order}', [CartController::class, 'success'])->name('cart.success');
});
// Админ-панель
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])->name('index');

    // Категории
    Route::get('/categories', [App\Http\Controllers\AdminController::class, 'categories'])->name('categories');
    Route::get('/categories/create', [App\Http\Controllers\AdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [App\Http\Controllers\AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [App\Http\Controllers\AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{category}', [App\Http\Controllers\AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [App\Http\Controllers\AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // Услуги
    Route::get('/services', [App\Http\Controllers\AdminController::class, 'services'])->name('services');
    Route::get('/services/create', [App\Http\Controllers\AdminController::class, 'createService'])->name('services.create');
    Route::post('/services', [App\Http\Controllers\AdminController::class, 'storeService'])->name('services.store');
    Route::get('/services/{service}/edit', [App\Http\Controllers\AdminController::class, 'editService'])->name('services.edit');
    Route::put('/services/{service}', [App\Http\Controllers\AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [App\Http\Controllers\AdminController::class, 'destroyService'])->name('services.destroy');

    // Материалы
    Route::get('/materials', [App\Http\Controllers\AdminController::class, 'materials'])->name('materials');
    Route::get('/materials/create', [App\Http\Controllers\AdminController::class, 'createMaterial'])->name('materials.create');
    Route::post('/materials', [App\Http\Controllers\AdminController::class, 'storeMaterial'])->name('materials.store');
    Route::get('/materials/{material}/edit', [App\Http\Controllers\AdminController::class, 'editMaterial'])->name('materials.edit');
    Route::put('/materials/{material}', [App\Http\Controllers\AdminController::class, 'updateMaterial'])->name('materials.update');
    Route::delete('/materials/{material}', [App\Http\Controllers\AdminController::class, 'destroyMaterial'])->name('materials.destroy');

    // Бригады
    Route::get('/executors', [App\Http\Controllers\AdminController::class, 'executors'])->name('executors');
    Route::get('/executors/create', [App\Http\Controllers\AdminController::class, 'createExecutor'])->name('executors.create');
    Route::post('/executors', [App\Http\Controllers\AdminController::class, 'storeExecutor'])->name('executors.store');
    Route::get('/executors/{executor}/edit', [App\Http\Controllers\AdminController::class, 'editExecutor'])->name('executors.edit');
    Route::put('/executors/{executor}', [App\Http\Controllers\AdminController::class, 'updateExecutor'])->name('executors.update');
    Route::delete('/executors/{executor}', [App\Http\Controllers\AdminController::class, 'destroyExecutor'])->name('executors.destroy');

    // Заказы
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{order}', [App\Http\Controllers\AdminController::class, 'updateOrder'])->name('orders.update');

    // Отзывы
    Route::get('/reviews', [App\Http\Controllers\AdminController::class, 'reviews'])->name('reviews');
    Route::post('/reviews/{review}/approve', [App\Http\Controllers\AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/reviews/{review}', [App\Http\Controllers\AdminController::class, 'destroyReview'])->name('reviews.destroy');

    // Пользователи
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}/role', [App\Http\Controllers\AdminController::class, 'updateUserRole'])->name('users.role');
    Route::post('/users/{user}/ban', [App\Http\Controllers\AdminController::class, 'banUser'])->name('users.ban');
    Route::post('/users/{user}/unban', [App\Http\Controllers\AdminController::class, 'unbanUser'])->name('users.unban');
});