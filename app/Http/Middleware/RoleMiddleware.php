<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!session('auth')) {
            return redirect('/login');
        }

        $user = session('user');
        $userRole = $user->role;

        // Kalau role user ada di daftar role yang diizinkan → lanjut
        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}