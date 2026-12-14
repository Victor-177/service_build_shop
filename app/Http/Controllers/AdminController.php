<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Executor;
use App\Models\Material;
use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'services' => Service::count(),
            'orders' => Order::count(),
            'pending_reviews' => Review::where('is_approved', false)->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(10)->get();

        return view('admin.index', compact('stats', 'recentOrders'));
    }

    // === КАТЕГОРИИ ===

    public function categories()
    {
        $categories = Category::withCount('services')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories',
        ]);

        Category::create($request->only(['name', 'slug']));

        return redirect()->route('admin.categories')->with('success', 'Категория создана!');
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
        ]);

        $category->update($request->only(['name', 'slug']));

        return redirect()->route('admin.categories')->with('success', 'Категория обновлена!');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Категория удалена!');
    }

    // === УСЛУГИ ===

    public function services()
    {
        $services = Service::with('category')->withCount('materials')->get();
        return view('admin.services.index', compact('services'));
    }

    public function createService()
    {
        $categories = Category::all();
        $materials = Material::all();
        return view('admin.services.create', compact('categories', 'materials'));
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:services',
            'category_id' => 'required|exists:categories,id',
            'fixed_price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'material_ids' => 'nullable|array',
            'material_ids.*' => 'exists:materials,id',
        ]);

        $service = Service::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $request->slug,
            'fixed_price' => $request->fixed_price,
            'duration' => $request->duration,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->has('material_ids')) {
            $service->materials()->attach($request->material_ids);
        }

        return redirect()->route('admin.services')->with('success', 'Услуга создана!');
    }

    public function editService(Service $service)
    {
        $categories = Category::all();
        $materials = Material::all();
        return view('admin.services.edit', compact('service', 'categories', 'materials'));
    }

    public function updateService(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:services,slug,' . $service->id,
            'category_id' => 'required|exists:categories,id',
            'fixed_price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'material_ids' => 'nullable|array',
            'material_ids.*' => 'exists:materials,id',
        ]);

        $service->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $request->slug,
            'fixed_price' => $request->fixed_price,
            'duration' => $request->duration,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $service->materials()->sync($request->material_ids ?? []);

        return redirect()->route('admin.services')->with('success', 'Услуга обновлена!');
    }

    public function destroyService(Service $service)
    {
        $service->materials()->detach();
        $service->delete();
        return redirect()->route('admin.services')->with('success', 'Услуга удалена!');
    }

    // === МАТЕРИАЛЫ ===

    public function materials()
    {
        $materials = Material::all();
        return view('admin.materials.index', compact('materials'));
    }

    public function createMaterial()
    {
        return view('admin.materials.create');
    }

    public function storeMaterial(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
        ]);

        Material::create($request->only(['name', 'unit', 'price_per_unit']));

        return redirect()->route('admin.materials')->with('success', 'Материал создан!');
    }

    public function editMaterial(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    public function updateMaterial(Request $request, Material $material)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'price_per_unit' => 'required|numeric|min:0',
        ]);

        $material->update($request->only(['name', 'unit', 'price_per_unit']));

        return redirect()->route('admin.materials')->with('success', 'Материал обновлён!');
    }

    public function destroyMaterial(Material $material)
    {
        $material->delete();
        return redirect()->route('admin.materials')->with('success', 'Материал удалён!');
    }

    // === БРИГАДЫ ===

    public function executors()
    {
        $executors = Executor::with('categories')->get();
        return view('admin.executors.index', compact('executors'));
    }

    public function createExecutor()
    {
        $categories = Category::all();
        return view('admin.executors.create', compact('categories'));
    }

    public function storeExecutor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $executor = Executor::create([
            'name' => $request->name,
            'description' => $request->description,
            'phone' => $request->phone,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->has('category_ids')) {
            $executor->categories()->attach($request->category_ids);
        }

        return redirect()->route('admin.executors')->with('success', 'Бригада создана!');
    }

    public function editExecutor(Executor $executor)
    {
        $categories = Category::all();
        return view('admin.executors.edit', compact('executor', 'categories'));
    }

    public function updateExecutor(Request $request, Executor $executor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'is_active' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
        ]);

        $executor->update([
            'name' => $request->name,
            'description' => $request->description,
            'phone' => $request->phone,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $executor->categories()->sync($request->category_ids ?? []);

        return redirect()->route('admin.executors')->with('success', 'Бригада обновлена!');
    }

    public function destroyExecutor(Executor $executor)
    {
        $executor->categories()->detach();
        $executor->delete();
        return redirect()->route('admin.executors')->with('success', 'Бригада удалена!');
    }

    // === ЗАКАЗЫ ===

    public function orders()
    {
        $orders = Order::with(['user', 'executor'])->latest()->get();
        $executors = Executor::where('is_active', true)->get();
        return view('admin.orders.index', compact('orders', 'executors'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:new,processing,completed,cancelled',
            'executor_id' => 'nullable|exists:executors,id',
        ]);

        $order->update([
            'status' => $request->status,
            'executor_id' => $request->executor_id,
        ]);

        return redirect()->route('admin.orders')->with('success', 'Заказ обновлён!');
    }

    // === ОТЗЫВЫ ===

    public function reviews()
    {
        $reviews = Review::with(['user', 'service'])->latest()->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approveReview(Review $review)
    {
        $review->update(['is_approved' => true]);
        $review->service->recalculateRating();
        return redirect()->route('admin.reviews')->with('success', 'Отзыв одобрен!');
    }

    public function destroyReview(Review $review)
    {
        $service = $review->service;
        $review->delete();
        $service->recalculateRating();
        return redirect()->route('admin.reviews')->with('success', 'Отзыв удалён!');
    }

    // === ПОЛЬЗОВАТЕЛИ ===

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:client,admin',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.users')->with('success', 'Роль пользователя изменена!');
    }

    public function banUser(User $user)
    {
        if ($user->hasAttribute('is_banned')) {
            $user->update(['is_banned' => true]);
        }
        return redirect()->route('admin.users')->with('success', 'Пользователь заблокирован!');
    }

    public function unbanUser(User $user)
    {
        if ($user->hasAttribute('is_banned')) {
            $user->update(['is_banned' => false]);
        }
        return redirect()->route('admin.users')->with('success', 'Пользователь разблокирован!');
    }
}