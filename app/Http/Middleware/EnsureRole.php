<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user()) {
            if ($request->is('admin*') || in_array('admin', $roles) || in_array('super_admin', $roles)) {
                return redirect()->route('admin.login');
            }
            return redirect()->route('login');
        }

        $user = $request->user();

        // Check account active status
        if ($user->status !== 'active') {
            $isAdmin = $user->isAdmin() || $user->isSuperAdmin();
            \Illuminate\Support\Facades\Auth::logout();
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

        // Super Admin bypass
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized access to this portal.');
    }
}
