<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Customer;
use App\Models\OtpVerification;
use App\Models\Partner;
use App\Models\PartnerKyc;
use App\Services\LeadContinuationService;
use App\Services\Otp\OtpManagerService;
use App\Services\Otp\OtpPurpose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordBroker;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function __construct(
        protected LeadContinuationService $leadService,
        protected OtpManagerService $otpManager
    ) {
    }

    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        $portal = $request->query('portal', 'customer');
        $pendingLead = $this->leadService->getPendingSummary($request);
        return view('auth.login', compact('portal', 'pendingLead'));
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
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'admin_login_succeeded',
                'description' => "Admin User #{$user->id} signed in via Admin portal.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);
        ActivityLog::create([
            'action' => 'admin_login_failed',
            'description' => "Failed Admin login attempt from IP {$request->ip()}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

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

            if ($user->isCustomer()) {
                $draft = $this->leadService->claimPendingLeadForUser($request, $user, 'authenticated');
                if ($draft) {
                    return redirect()
                        ->route('customer.dashboard')
                        ->with('success', "Welcome back! Your saved loan enquiry has been linked to your account. You can click 'Continue Loan Application' whenever you are ready.");
                }
            }

            return $this->redirectBasedOnRole($user);
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function loginWithOtp(Request $request)
    {
        $normalizedPhone = $this->otpManager->normalizePhone((string) $request->input('phone', ''));
        $request->merge(['phone' => $normalizedPhone]);

        $validated = $request->validate([
            'portal' => ['required', 'string', 'in:customer,partner'],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'otp_code' => ['required', 'string', 'regex:/^\d{4,8}$/'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'otp_code.required' => 'Please enter the 6-digit OTP.',
        ]);

        $purpose = $validated['portal'] === 'partner'
            ? OtpPurpose::PARTNER_LOGIN
            : OtpPurpose::CUSTOMER_LOGIN;

        $user = User::where('phone', $validated['phone'])
            ->where('role', $validated['portal'])
            ->first();

        if (!$user) {
            return back()
                ->withErrors(['phone' => 'No ' . ucfirst($validated['portal']) . ' account found with this mobile number.'])
                ->withInput($request->only('phone', 'portal'));
        }

        if ($user->status !== 'active') {
            return back()
                ->withErrors(['phone' => 'Your account is currently inactive or suspended. Please contact support.'])
                ->withInput($request->only('phone', 'portal'));
        }

        $verification = $this->otpManager->verify(
            $validated['phone'],
            $purpose,
            $validated['otp_code'],
            $user->id,
            $request->ip(),
            $request->userAgent()
        );

        if (!$verification['success']) {
            return back()
                ->withErrors(['otp_code' => $verification['message']])
                ->withInput($request->only('phone', 'portal'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isCustomer()) {
            $draft = $this->leadService->claimPendingLeadForUser($request, $user, 'authenticated');
            if ($draft) {
                return redirect()
                    ->route('customer.dashboard')
                    ->with('success', "Welcome back! Your saved loan enquiry has been linked to your account. You can click 'Continue Loan Application' whenever you are ready.");
            }
        }

        return $this->redirectBasedOnRole($user);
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
        if ($request->query('type') === 'partner') {
            return view('auth.register-partner');
        }
        $pendingLead = $this->leadService->getPendingSummary($request);
        $verifiedReg = $this->getValidVerifiedCustomerRegistration($request);
        return view('auth.register-customer', compact('pendingLead', 'verifiedReg'));
    }

    public function showCustomerRegisterForm(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        $pendingLead = $this->leadService->getPendingSummary($request);
        $verifiedReg = $this->getValidVerifiedCustomerRegistration($request);
        return view('auth.register-customer', compact('pendingLead', 'verifiedReg'));
    }

    public function verifyCustomerRegistrationOtp(Request $request)
    {
        $normalizedPhone = $this->otpManager->normalizePhone((string) $request->input('phone', ''));
        $request->merge(['phone' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/', 'unique:users,phone'],
            'otp_code' => ['required', 'string', 'regex:/^\d{4,8}$/'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'phone.unique' => 'This mobile number is already registered. Please sign in instead.',
            'otp_code.required' => 'Please enter the 6-digit OTP.',
            'otp_code.regex' => 'Please enter a valid 6-digit OTP.',
        ]);

        $verification = $this->otpManager->verify(
            $validated['phone'],
            OtpPurpose::CUSTOMER_REGISTRATION,
            $validated['otp_code'],
            null,
            $request->ip(),
            $request->userAgent()
        );

        if (!$verification['success']) {
            return response()->json([
                'success' => false,
                'message' => $verification['message'],
            ], 422);
        }

        $verifiedData = [
            'token' => hash('sha256', Str::random(40) . '|' . $validated['phone']),
            'name' => trim($validated['name']),
            'phone' => $validated['phone'],
            'otp_verification_id' => $verification['verification_id'],
            'verified_at' => now()->timestamp,
            'expires_at' => now()->addMinutes(20)->timestamp,
        ];

        $request->session()->put('customer_reg_verified', $verifiedData);

        return response()->json([
            'success' => true,
            'message' => 'Mobile number verified successfully.',
            'verified_phone' => $validated['phone'],
            'name' => $verifiedData['name'],
        ]);
    }

    public function resetCustomerRegistrationStep(Request $request)
    {
        $request->session()->forget('customer_reg_verified');
        return redirect()->route('register.customer')->with('info', 'You can now enter a new mobile number and verify via OTP.');
    }

    public function registerCustomer(Request $request)
    {
        $verified = $this->getValidVerifiedCustomerRegistration($request);
        if (!$verified) {
            return redirect()->route('register.customer')
                ->withErrors(['otp_code' => 'Your mobile OTP verification is missing or has expired. Please verify your mobile number to continue.']);
        }

        // Prevent silent mobile number tampering between Step 1 and Step 2
        if ($request->filled('phone')) {
            $submittedPhone = $this->otpManager->normalizePhone((string) $request->input('phone'));
            if ($submittedPhone !== $verified['phone']) {
                $request->session()->forget('customer_reg_verified');
                return redirect()->route('register.customer')
                    ->withErrors(['phone' => 'Verified mobile number mismatch detected. Please verify your mobile number again.']);
            }
        }

        // Normalize blank email to null so unique validation only applies when provided
        $rawEmail = trim((string) $request->input('email', ''));
        $request->merge(['email' => $rawEmail !== '' ? $rawEmail : null]);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'min:2', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email'],
            'city' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (User::where('phone', $verified['phone'])->exists()) {
            $request->session()->forget('customer_reg_verified');
            return redirect()->route('register.customer')
                ->withErrors(['phone' => 'This mobile number is already registered. Please sign in instead.']);
        }

        $finalName = trim((string) ($validated['name'] ?? '')) ?: $verified['name'];

        $user = DB::transaction(function () use ($validated, $verified, $finalName) {
            $user = User::create([
                'name' => $finalName,
                'email' => $validated['email'],
                'phone' => $verified['phone'],
                'role' => 'customer',
                'code' => null,
                'status' => 'active',
                'password' => Hash::make($validated['password']),
            ]);

            Customer::create([
                'user_id' => $user->id,
                'city' => $validated['city'] ?? null,
                'status' => 'active',
            ]);

            return $user;
        });

        $request->session()->forget('customer_reg_verified');

        Auth::login($user);
        $request->session()->regenerate();

        $draft = $this->leadService->claimPendingLeadForUser($request, $user, 'registered');
        if ($draft) {
            return redirect()
                ->route('customer.dashboard')
                ->with('success', "Account created! Your saved loan enquiry is linked to your account. Click 'Continue Loan Application' anytime to proceed.");
        }

        return redirect()->route('customer.dashboard')->with('success', 'Welcome to FINDEAL! Your customer account has been created.');
    }

    protected function getValidVerifiedCustomerRegistration(Request $request): ?array
    {
        $verified = $request->session()->get('customer_reg_verified');
        if (!is_array($verified) || empty($verified['phone']) || empty($verified['otp_verification_id']) || empty($verified['expires_at'])) {
            return null;
        }

        if (now()->timestamp > (int) $verified['expires_at']) {
            $request->session()->forget('customer_reg_verified');
            return null;
        }

        $otpValid = OtpVerification::where('id', $verified['otp_verification_id'])
            ->where('phone', $verified['phone'])
            ->where('purpose', OtpPurpose::CUSTOMER_REGISTRATION)
            ->where('status', 'verified')
            ->exists();

        if (!$otpValid) {
            $request->session()->forget('customer_reg_verified');
            return null;
        }

        return $verified;
    }

    public function showPartnerRegisterForm(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isPartner() && (!$user->partner || !$user->partner->isOperationalApproved())) {
                $app = \App\Models\PartnerFranchiseApplication::where('user_id', $user->id)->latest('id')->first();
                if (!$app || $app->submitted_at === null) {
                    return app(\App\Http\Controllers\PartnerFranchiseController::class)->showApply($request);
                }
                return redirect()->route('partner.application-status');
            }
            return $this->redirectBasedOnRole($user);
        }

        return app(\App\Http\Controllers\PartnerFranchiseController::class)->showApply($request);
    }

    public function registerPartner(Request $request)
    {
        // Unified Franchise Application Step 1 (Applicant Details) when submitted from the wizard
        if ($request->has('full_name') && $request->has('father_name')) {
            return app(\App\Http\Controllers\PartnerFranchiseController::class)->saveDetails($request);
        }

        $normalizedPhone = $this->leadService->normalizePhone((string) $request->input('phone', ''));
        $request->merge(['phone' => $normalizedPhone]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'in:Individual Partner,Proprietorship,Partnership Firm,Private Limited,LLP,Financial Advisory'],
            'city' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'otp_code' => ['required', 'string', 'regex:/^\d{4,8}$/'],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'otp_code.required' => 'Please enter the mobile verification OTP.',
            'otp_code.regex' => 'Please enter a valid 6-digit OTP.',
        ]);

        $otpVerification = $this->otpManager->verify(
            $validated['phone'],
            OtpPurpose::PARTNER_REGISTRATION,
            $validated['otp_code'],
            null,
            $request->ip(),
            $request->userAgent()
        );

        if (!$otpVerification['success']) {
            return back()
                ->withErrors(['otp_code' => $otpVerification['message']])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $application = DB::transaction(function () use ($validated, $otpVerification) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'role' => 'partner',
                'code' => null,
                'status' => 'active',
                'password' => Hash::make($validated['password']),
            ]);

            $partner = Partner::create([
                'user_id' => $user->id,
                'partner_code' => null,
                'company_name' => $validated['company_name'],
                'business_type' => $validated['business_type'],
                'city' => $validated['city'],
                'status' => 'pending',
                'franchise_status' => 'pending_verification',
            ]);

            PartnerKyc::create([
                'partner_id' => $partner->id,
                'verification_status' => 'pending',
            ]);

            do {
                $appNo = 'FND-FRN-' . date('Y') . '-' . strtoupper(\Illuminate\Support\Str::random(5));
            } while (\App\Models\PartnerFranchiseApplication::where('application_no', $appNo)->exists());

            return \App\Models\PartnerFranchiseApplication::create([
                'application_no' => $appNo,
                'user_id' => $user->id,
                'partner_id' => $partner->id,
                'full_name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'village_town' => $validated['city'],
                'business_name' => $validated['company_name'],
                'applicant_category' => 'Other',
                'registration_otp_verification_id' => $otpVerification['verification_id'] ?? null,
                'registration_otp_verified_at' => now(),
                'application_status' => 'Draft',
                'kyc_status' => 'Pending',
                'agreement_status' => 'Pending',
                'payment_status' => 'Pending',
                'current_step' => 4,
            ]);
        });

        Auth::login($application->user);
        $request->session()->regenerate();

        return redirect()->route('register.partner', ['step' => 4])
            ->with('success', 'Mobile verified. Please complete KYC, Agreement, and Franchise Fee steps to submit your Franchise Application.');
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

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $role,
            'code' => null,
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
                'partner_code' => null,
                'company_name' => $request->input('company_name', $validated['name'] . ' Advisory'),
                'business_type' => $request->input('business_type', 'Individual Partner'),
                'status' => 'pending',
                'franchise_status' => 'pending_verification',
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
            $partner = $user->partner;
            if (!$partner || !$partner->isOperationalApproved()) {
                return redirect()->route('partner.application-status');
            }
            return redirect()->route('partner.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    }
}
