<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Demo users tanpa database
        $users = [
            'superadmin@sog.com' => ['password' => 'superadmin', 'role' => 'superadmin', 'name' => 'Super Admin', 'id' => 1],
            'admin@sog.com' => ['password' => 'admin', 'role' => 'admin', 'name' => 'Admin', 'id' => 2],
            'user@sog.com' => ['password' => 'user', 'role' => 'user', 'name' => 'User', 'id' => 3],
        ];

        if (isset($users[$credentials['email']]) && $users[$credentials['email']]['password'] === $credentials['password']) {
            $user = (object) [
                'id' => $users[$credentials['email']]['id'],
                'email' => $credentials['email'],
                'name' => $users[$credentials['email']]['name'],
                'role' => $users[$credentials['email']]['role']
            ];
            
            session(['user' => $user]);
            session(['auth' => true]);


            // Redirect sesuai role
            if ($user->role === 'superadmin') {
                return redirect()->route('superadmin.dashboard');
            } elseif ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Clear session-based authentication
        $request->session()->forget(['user', 'auth']);
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
