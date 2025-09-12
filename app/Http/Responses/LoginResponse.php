<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Handle response setelah login.
     */
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->role === 'superadmin') {
            return redirect('/superadmin');
        } elseif ($user->role === 'admin') {
            return redirect('/admin');
        } else {
            return redirect('/user');
        }
    }
}
