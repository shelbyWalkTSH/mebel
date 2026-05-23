<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\UploadedSketch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['checkout', 'store']);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        $total = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));
        
        return view('checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'comment' => 'nullable|string',
            'payment_method' => 'required|in:cash,card',
            'sketch' => 'nullable|file|image|max:2048'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }
        
        DB::beginTransaction();
        
        try {
            // Создаём заказ
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . Str::upper(Str::random(8)),
                'total_amount' => array_sum(array_map(function($item) {
                    return $item['price'] * $item['quantity'];
                }, $cart)),
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'delivery_address' => $request->address,
                'phone' => $request->phone,
                'comment' => $request->comment
            ]);
            
            // Добавляем товары в заказ
            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }
            
            // Загружаем эскиз, если есть
            if ($request->hasFile('sketch')) {
                $path = $request->file('sketch')->store('sketches', 'public');
                UploadedSketch::create([
                    'order_id' => $order->id,
                    'file_path' => $path,
                    'description' => $request->comment
                ]);
            }
            
            DB::commit();
            
            // Очищаем корзину
            session()->forget('cart');
            
            return redirect()->route('profile.orders')->with('success', 'Заказ #' . $order->order_number . ' успешно оформлен!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка при оформлении заказа: ' . $e->getMessage());
        }
    }
}