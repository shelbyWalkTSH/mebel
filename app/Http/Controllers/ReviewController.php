<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|min:3|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'user_name' => Auth::user()->name,
            'content' => $request->content,
            'rating' => $request->rating,
            'is_approved' => false, // Требует модерации
        ]);

        return redirect()->back()->with('success', 'Спасибо за отзыв! Он будет опубликован после проверки.');
    }

    public function index()
    {
        $reviews = Review::with('user', 'product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Отзыв опубликован');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->back()->with('success', 'Отзыв удалён');
    }
}