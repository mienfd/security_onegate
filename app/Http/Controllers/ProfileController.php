<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }

        return view('profile.edit', [
            'user' => session('user'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
        ]);

        // Update session user data
        $user = session('user');
        $user->name = $request->name;
        $user->email = $request->email;
        
        session(['user' => $user]);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }

        $request->validate([
            'password' => 'required|string',
        ]);

        // Check password (simple validation for demo)
        if ($request->password !== 'password') {
            return back()->withErrors(['password' => 'Password tidak valid.']);
        }

        // Clear session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/login');
    }
}
