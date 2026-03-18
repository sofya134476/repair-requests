<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Проверяем, есть ли пользователь в сессии
        if (!session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Пожалуйста, войдите в систему');
        }
        
        // Проверяем роль
        if (session('user_role') !== $role) {
            return redirect()->route('login')->with('error', 'У вас нет доступа к этой странице');
        }
        
        return $next($request);
    }
}