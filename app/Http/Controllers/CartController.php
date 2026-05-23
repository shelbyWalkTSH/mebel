<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cart', []);
        
        $quantity = $request->quantity ?? 1;
        
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image ?? '/images/products/default.jpg'
            ];
        }
        
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Товар добавлен в корзину');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Товар удален из корзины');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        $cart[$id]['quantity'] = $request->quantity;
        session()->put('cart', $cart);
        
        return redirect()->back();
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('catalog');
    }
}