<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UsiaMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        if (Auth::user()->usia < 18) {
            return redirect('home')->with('error', 'Maaf, Anda harus berusia minimal 18 tahun untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}