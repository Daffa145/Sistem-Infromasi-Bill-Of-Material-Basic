<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        
        // Menggunakan Auth::user() untuk mendapatkan peran pengguna yang sedang login
        if (!Auth::check() || !in_array(Auth::user()->role, $roles)) {
            return redirect('login');
        }

        return $next($request);
    }
}
