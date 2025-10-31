<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        if (!session('auth')) {
            return redirect()->route('login');
        }

        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Check current password (simple validation for demo)
        if ($validated['current_password'] !== 'password') {
            return back()->withErrors(['current_password' => 'Password saat ini tidak valid.']);
        }

        // For demo purposes, we don't actually update password in session
        // In real application, you would hash and store the new password
        
        return back()->with('status', 'password-updated');
    }
}
