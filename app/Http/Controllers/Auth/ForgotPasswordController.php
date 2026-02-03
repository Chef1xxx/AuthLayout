<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{

    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Здесь должна быть логика отправки email (может потом добавлю)
        // Пока просто редирект с сообщением:( 
        
        return back()->with('status', 'Ссылка для сброса пароля отправлена на email!');
    }
}