<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah role user sesuai
        if (Auth::user()->role !== $role) {
            // Redirect sesuai role user
            return match(Auth::user()->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'client' => redirect()->route('dashboard'),
                default => redirect()->route('dashboard'),
            };
        }

        return $next($request);
    }
}