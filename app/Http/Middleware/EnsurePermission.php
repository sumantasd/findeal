<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * Handle an incoming request.
     * Enforce granular permission-based route protection.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->is('admin*')) {
                return redirect()->route('admin.login');
            }
            return redirect()->route('login');
        }

        // Super Admin bypass: full system access
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Granular permission check
        if ($user->hasPermission($permission)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => "Access denied: Missing required permission [{$permission}].",
            ], 403);
        }

        abort(403, "Access denied: Your account lacks the required [{$permission}] permission to access this module.");
    }
}

