<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Диагностика - временно
        // dd([
        //     'auth_check' => Auth::check(),
        //     'user' => Auth::user() ? Auth::user()->email : null,
        //     'role' => Auth::user() ? Auth::user()->role : null,
        // ]);
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещён. Только для администраторов.');
        }
        
        return $next($request);
    }
}