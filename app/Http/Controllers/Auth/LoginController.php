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
    // 1. Validate login inputs
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // 2. Attempt login
    if (Auth::attempt($credentials, $request->boolean('remember'))) {

        $request->session()->regenerate();
        $user = Auth::user();

        // BLOCK CUSTOMERS
        if ($user->role === 'customer') {

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Access Denied: Customers cannot access the staff portal.',
            ]);
        }

        // ⭐ ROLE-BASED DASHBOARD REDIRECT
        if ($user->role === 'superadmin' || $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'gardener') {
            return redirect()->route('gardener.dashboard');
        }

        // fallback
        return redirect()->route('login');
    }

    // Wrong login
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