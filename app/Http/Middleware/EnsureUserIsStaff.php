<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Staff types
        $staffRoles = ['superadmin', 'gardener'];

        if (!in_array($user->role, $staffRoles)) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Access denied. This portal is for staff only.',
            ]);
        }

        return $next($request);
    }
}
