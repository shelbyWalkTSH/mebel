<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email'
        ]);

        $subscriber = Subscriber::create([
            'email' => $request->email,
            'is_active' => true,
            'verified_at' => now() // Можно добавить подтверждение по email позже
        ]);

        return redirect()->back()->with('success', 'Спасибо за подписку! Вы будете получать наши новости.');
    }

    public function unsubscribe($email)
    {
        $subscriber = Subscriber::where('email', $email)->firstOrFail();
        $subscriber->update(['is_active' => false]);

        return redirect('/')->with('success', 'Вы отписались от рассылки. Жаль :(');
    }
}