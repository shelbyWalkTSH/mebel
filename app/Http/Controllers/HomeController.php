<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->take(3)->get();
        $popularProducts = Product::where('is_active', true)->where('is_hit', true)->latest()->take(4)->get();
        $reviews = Review::where('is_approved', true)->latest()->take(6)->get();
        
        return view('home', compact('promotions', 'popularProducts', 'reviews'));
    }
}