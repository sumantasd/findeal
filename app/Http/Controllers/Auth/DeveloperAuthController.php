<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class DeveloperAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user && $user->isDeveloper()) {
                return redirect()->route('admin.developer.dashboard');
            }
            abort(404);
        }

        return view('auth.developer-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'developer_login:' . Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            ActivityLog::create([
                'action' => 'developer_login_rate_limited',
                'description' => "Rate-limited Developer login attempt from IP {$request->ip()}.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->withErrors([
                'email' => "Too many failed login attempts. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, false)) {
            $user = Auth::user();

            if (!$user || $user->trashed() || $user->status !== 'active' || !$user->isDeveloper()) {
                RateLimiter::hit($throttleKey, 300);
                ActivityLog::create([
                    'user_id' => $user?->id,
                    'action' => 'unauthorized_developer_login_attempted',
                    'description' => 'Non-developer account attempted login via Developer portal.',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'The provided credentials are not authorized for Developer access.',
                ])->onlyInput('email');
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'developer_login_succeeded',
                'description' => "Developer User #{$user->id} authenticated via Developer portal.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return redirect()->route('admin.developer.dashboard');
        }

        RateLimiter::hit($throttleKey, 300);

        ActivityLog::create([
            'action' => 'developer_login_failed',
            'description' => "Failed Developer login attempt from IP {$request->ip()}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        if ($userId) {
            ActivityLog::create([
                'user_id' => $userId,
                'action' => 'developer_logout',
                'description' => "Developer User #{$userId} signed out.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
