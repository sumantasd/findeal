<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePartnerApproved
{
    /**
     * Restrict operational Partner routes until Admin approves the Franchise Application
     * and activates a Partner Code.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || !$user->isPartner()) {
            return redirect()->route('login');
        }

        $partner = $user->partner;
        if (!$partner || !$partner->isOperationalApproved()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your FINDEAL Franchise Partner application is awaiting Admin verification and Partner Code activation.',
                ], 403);
            }

            return redirect()
                ->route('partner.application-status')
                ->with('error', 'Operational partner features are locked until Admin verifies your KYC & Franchise Fee and activates your Partner Code.');
        }

        return $next($request);
    }
}
