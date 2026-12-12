<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureDeveloper
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->isDeveloper()) {
            ActivityLog::create([
                'user_id'     => $user?->id,
                'action'      => 'unauthorized_developer_access_attempted',
                'description' => 'Blocked unauthorized access attempt to Developer endpoint: ' . $request->method() . ' ' . $request->path(),
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: Explicit Developer authorization is required.',
                ], 403);
            }

            abort(403, 'Forbidden: Explicit Developer authorization is required.');
        }

        return $next($request);
    }
}
