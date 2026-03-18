<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Показать страницу выбора пользователя
    public function showLoginForm()
    {
        $users = User::all();
        return view('login', ['users' => $users]);
    }
    
    // Выбрать пользователя
    public function login(Request $request)
    {
        $user = User::find($request->user_id);
        
        if ($user) {
            // Простая "авторизация" через сессию
            session(['user_id' => $user->id]);
            session(['user_role' => $user->role]);
            session(['user_name' => $user->name]);
            
            // Перенаправляем в зависимости от роли
            if ($user->role === 'dispatcher') {
                return redirect()->route('dispatcher.panel');
            } else {
                return redirect()->route('master.panel');
            }
        }
        
        return redirect()->back()->with('error', 'Пользователь не найден');
    }
    
    // Выход
    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}