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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->isAdmin() && !$user->isSuperAdmin()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Access denied. Authorized administrator credentials required to access the Admin Panel.',
                ])->onlyInput('email');
            }

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your administrator account is currently inactive or suspended.']);
            }

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided administrator credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is currently inactive or suspended. Please contact support.']);
            }

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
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
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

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
