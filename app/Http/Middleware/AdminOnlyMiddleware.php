<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminOnlyMiddleware
{
    public function handle($request, Closure $next)
    {
        // Jika belum login, redirect ke login admin
        if (!Auth::check()) {
            return redirect('/admin/login');
        }
        
        // Jika sudah login tapi role bukan admin, tetap redirect ke login
        if (Auth::user()->role !== 'admin') {
            Auth::logout();
            return redirect('/admin/login')->with('error', 'Anda bukan admin!');
        }
        
        return $next($request);
    }
}