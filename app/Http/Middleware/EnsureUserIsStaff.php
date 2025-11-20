<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Check if user is Admin or Gardener
        $user = Auth::user();
        if ($user->role !== 'admin' && $user->role !== 'gardener') {
            // If they are a customer, log them out and redirect
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Access denied. This portal is for staff only.',
            ]);
        }

        return $next($request);
    }
}