<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'total_users' => User::count(),
            'total_subscribers' => Subscriber::where('is_active', true)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];
        
        $recent_orders = Order::with('user')->latest()->limit(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }
}