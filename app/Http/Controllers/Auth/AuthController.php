<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\PartnerKyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        $portal = $request->query('portal', 'customer');
        return view('auth.login', compact('portal'));
    }

    public function showAdminLoginForm(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin() || $user->isSuperAdmin()) {
                return redirect()->route('admin.dashboard');
            }
        }
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = 'admin_login:' . Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Too many failed login attempts. For security, your IP has been temporarily throttled. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->isAdmin() && !$user->isSuperAdmin()) {
                RateLimiter::hit($throttleKey, 60);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Access denied. Authorized administrator credentials required to access the Admin Panel.',
                ])->onlyInput('email');
            }

            if ($user->status !== 'active') {
                RateLimiter::hit($throttleKey, 60);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Your administrator account is currently inactive or suspended. Please contact technical support.',
                ])->onlyInput('email');
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'The provided administrator credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showAdminForgotPasswordForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin() || $user->isSuperAdmin()) {
                return redirect()->route('admin.dashboard');
            }
        }
        return view('auth.admin-forgot-password');
    }

    public function sendAdminResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        // Check if user exists, is active, and has administrator privileges
        if ($user && ($user->isAdmin() || $user->isSuperAdmin()) && $user->status === 'active') {
            $token = PasswordBroker::broker()->createToken($user);
            $user->sendPasswordResetNotification($token);
        }

        // Anti-enumeration: always return identical status message
        return back()->with('status', 'If an active administrator account with that email address exists, a secure password reset link has been dispatched to your inbox.');
    }

    public function showAdminResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.admin-reset-password')->with([
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function adminResetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $response = PasswordBroker::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($response == PasswordBroker::PASSWORD_RESET) {
            return redirect()->route('admin.login')->with('status', 'Your administrator password has been reset successfully. Please sign in with your new credentials.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($response)]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = 'user_login:' . Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Too many failed login attempts. Please try again in {$seconds} seconds.",
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                RateLimiter::hit($throttleKey, 60);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'Your account is currently inactive or suspended. Please contact support.'])->onlyInput('email');
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $request->email)->first();
        if ($user && $user->status === 'active') {
            $token = PasswordBroker::broker()->createToken($user);
            $user->sendPasswordResetNotification($token);
        }

        // Generic anti-enumeration response
        return back()->with('status', 'If an active account exists with that email address, a password reset link has been dispatched to your inbox.');
    }

    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with([
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $response = PasswordBroker::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($response == PasswordBroker::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Your password has been reset successfully. Please sign in with your new password.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => __($response)]);
    }

    public function showRegisterForm(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        $type = $request->query('type', 'customer'); // customer or partner
        return view('auth.register', compact('type'));
    }

    public function register(Request $request)
    {
        $role = $request->input('role', 'customer');
        if (!in_array($role, ['customer', 'partner'])) {
            $role = 'customer';
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:15', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_name' => ['nullable', 'string', 'max:255'], // for partner
            'business_type' => ['nullable', 'string', 'max:255'], // for partner
        ]);

        $userCode = $role === 'partner' ? 'DSA-' . rand(10000, 99999) : null;

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $role,
            'code' => $userCode,
            'status' => 'active',
            'password' => Hash::make($validated['password']),
        ]);

        if ($role === 'customer') {
            Customer::create([
                'user_id' => $user->id,
                'status' => 'active',
            ]);
        } elseif ($role === 'partner') {
            $partner = Partner::create([
                'user_id' => $user->id,
                'partner_code' => $userCode,
                'company_name' => $request->input('company_name', $validated['name'] . ' Advisory'),
                'business_type' => $request->input('business_type', 'Individual DSA'),
                'status' => 'active',
            ]);

            PartnerKyc::create([
                'partner_id' => $partner->id,
                'verification_status' => 'pending',
            ]);
        }

        Auth::login($user);

        return $this->redirectBasedOnRole($user);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user && ($user->isAdmin() || $user->isSuperAdmin());

        if ($user) {
            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'user_logout',
                'description' => "User {$user->name} ({$user->email}) signed out successfully",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'entity_type' => User::class,
                'entity_id' => $user->id,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdmin) {
            return redirect()->route('admin.login')->with('status', 'You have been securely signed out of the administration portal.');
        }

        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isEmployee()) {
            return redirect()->route('employee.dashboard');
        } elseif ($user->isPartner()) {
            return redirect()->route('partner.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    }
}
