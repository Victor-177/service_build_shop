<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with(['service', 'material'])
            ->where('user_id', Auth::id())
            ->get();
            
        $total = 0;
        foreach ($cartItems as $item) {
            $itemTotal = $item->lineTotal();
            $total += $itemTotal;
            $item->calculated_total = $itemTotal;
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Service $service)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:1',
            'material_id' => 'nullable|exists:materials,id',
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('service_id', $service->id)
            ->where('material_id', $request->material_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'service_id' => $service->id,
                'material_id' => $request->material_id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Услуга добавлена в корзину!');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id === Auth::id()) {
            $cartItem->delete();
        }
        return redirect()->route('cart.index')->with('success', 'Услуга удалена из корзины');
    }

    public function checkout()
    {
        $cartItems = CartItem::with(['service', 'material'])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Ваша корзина пуста.');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->lineTotal();
        }

        return view('cart.checkout', compact('cartItems', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'preferred_date' => 'nullable|date',
            'comment' => 'nullable|string',
        ]);

        $cartItems = CartItem::with(['service', 'material'])
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home');
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->lineTotal();
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'new',
            'total' => $total,
            'address' => $request->address,
            'phone' => $request->phone,
            'preferred_date' => $request->preferred_date,
            'comment' => $request->comment,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'service_id' => $item->service_id,
                'material_id' => $item->material_id,
                'quantity' => $item->quantity,
                'fixed_price' => $item->service->fixed_price,
                'material_price' => $item->material ? $item->material->price_per_unit : 0,
            ]);
            $item->delete();
        }

        return redirect()->route('cart.success', $order->id)->with('success', 'Заказ успешно оформлен!');
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load(['items.service', 'items.material']);
        
        return view('cart.success', compact('order'));
    }
}