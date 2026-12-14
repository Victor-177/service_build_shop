<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // Список заказов пользователя
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.service', 'items.material', 'executor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('profile.index', compact('orders'));
    }

    // Детальный просмотр заказа
    public function show(Order $order)
    {
        // Проверяем, что это заказ текущего пользователя
        if ($order->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещён.');
        }

        $order->load(['items.service', 'items.material', 'executor']);

        return view('profile.show', compact('order'));
    }
}