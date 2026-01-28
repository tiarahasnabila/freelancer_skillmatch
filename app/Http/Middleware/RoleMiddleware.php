<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Check if user has the required role.
     */
    public function handle(Request $request, Closure $next, string $role) // Middleware untuk cek role user
    {
       if (!Auth::check()) {
            return redirect()->route('login'); // or any login route
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'Unauthorized access.'); // Jika role tidak sesuai, akses ditolak
        }

        return $next($request); // Lanjut ke request berikutnya
    }
}
