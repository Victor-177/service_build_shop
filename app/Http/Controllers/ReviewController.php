<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Создание отзыва (только авторизованный пользователь)
    public function store(Request $request, Service $service)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:1000',
        ]);

        // Проверяем, не оставлял ли пользователь уже отзыв на эту услугу
        $existingReview = Review::where('user_id', Auth::id())
            ->where('service_id', $service->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'Вы уже оставляли отзыв на эту услугу.');
        }

        $review = Review::create([
            'service_id' => $service->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'text' => $request->text,
            'is_approved' => true, // Сразу одобряем (для простоты)
        ]);

        // Пересчитываем рейтинг услуги
        $service->recalculateRating();

        return back()->with('success', 'Отзыв успешно добавлен!');
    }

    // Одобрение отзыва (только админ)
    public function approve(Review $review)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещён.');
        }

        $review->update(['is_approved' => true]);

        // Пересчитываем рейтинг услуги
        $review->service->recalculateRating();

        return back()->with('success', 'Отзыв одобрен.');
    }

    // Удаление отзыва (только админ или автор)
    public function destroy(Review $review)
    {
        if (Auth::id() !== $review->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещён.');
        }

        $service = $review->service;
        $review->delete();

        // Пересчитываем рейтинг
        $service->recalculateRating();

        return back()->with('success', 'Отзыв удалён.');
    }
}