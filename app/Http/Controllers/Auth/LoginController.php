<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login view.
     */
    public function create()
    {
        return view('auth.login'); // This points to resources/views/auth/login.blade.php
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        // 1. Validate the inputs
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Attempt to log in
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            
            $request->session()->regenerate();
            $user = Auth::user();

            // 3. SECURITY CHECK: Is this user a Customer?
            if ($user->role === 'customer') {
                
                // KICK THEM OUT
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Send back with error
                throw ValidationException::withMessages([
                    'email' => 'Access Denied: Customers cannot access the staff portal.',
                ]);
            }

            // 4. If Admin or Gardener, let them in!
            return redirect()->intended(route('admin.dashboard'));
        }

        // 5. If email/password was wrong
        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    /**
     * Destroy an authenticated session (Logout).
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}