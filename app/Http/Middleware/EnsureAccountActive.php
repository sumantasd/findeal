<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountActive
{
    /**
     * Handle an incoming request.
     * Enforce strict backend check on user account status.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = $request->user();

            if ($user && $user->status !== 'active') {
                $isAdmin = $user->isAdmin() || $user->isSuperAdmin();

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account is currently inactive or suspended. Access denied.',
                    ], 403);
                }

                if ($isAdmin || $request->is('admin*')) {
                    return redirect()->route('admin.login')->withErrors([
                        'email' => 'Your administrator account is currently inactive or suspended. Please contact technical support.',
                    ]);
                }

                return redirect()->route('login')->withErrors([
                    'email' => 'Your account is currently inactive or suspended. Please contact technical support.',
                ]);
            }
        }

        return $next($request);
    }
}

