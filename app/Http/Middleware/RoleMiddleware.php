<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * ==========================================================
     * Full Clinic HMS
     * Check User Role
     * ==========================================================
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // User not logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Account inactive
        if (!Auth::user()->status) {

            Auth::logout();

            return redirect()->route('login')
                ->with('error', 'Your account is inactive.');
        }

        // Role check
         if (Auth::user()->role !== $role) {
        abort(403, 'Unauthorized Access');
    }

        return $next($request);
    }
}