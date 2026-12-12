<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class HideAdminFromGuests
{
    /**
     * Return a generic 404 for unauthenticated requests to protected Admin routes
     * so neither /login nor the secret ADMIN_ACCESS_PATH is exposed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            abort(404);
        }

        return $next($request);
    }
}
