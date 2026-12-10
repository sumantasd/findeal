<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\Otp\Msg91OtpService;
use App\Services\Otp\OtpConfigurationService;
use App\Services\Otp\OtpPurpose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminOtpSettingsController extends Controller
{
    public function __construct(
        protected OtpConfigurationService $configService,
        protected Msg91OtpService $msg91Service
    ) {
    }

    public function index()
    {
        $status = $this->configService->getStatusSummary();
        $purposeLabels = OtpPurpose::labels();

        return view('admin.settings-otp-gateway', compact('status', 'purposeLabels'));
    }

    public function save(Request $request)
    {
        $enablingGateway = $request->boolean('msg91_enabled');
        $hasExistingAuthKey = $this->configService->hasAuthKey();

        $rules = [
            'msg91_enabled' => ['nullable', 'boolean'],
            'otp_test_mode_enabled' => ['nullable', 'boolean'],
            'msg91_auth_key' => [
                $enablingGateway && !$hasExistingAuthKey ? 'required' : 'nullable',
                'string',
                'min:8',
                'max:255',
            ],
            'msg91_sender_id' => [
                $enablingGateway ? 'required' : 'nullable',
                'string',
                'max:12',
            ],
            'otp_expiry_minutes' => ['required', 'integer', 'min:1', 'max:30'],
            'otp_resend_cooldown_seconds' => ['required', 'integer', 'min:10', 'max:300'],
            'otp_max_attempts' => ['required', 'integer', 'min:1', 'max:10'],
            'otp_max_resend_attempts' => ['required', 'integer', 'min:1', 'max:10'],
        ];

        foreach (OtpPurpose::ALL as $purpose) {
            $rules["msg91_template_{$purpose}"] = [
                $enablingGateway ? 'required' : 'nullable',
                'string',
                'max:100',
            ];
        }

        $validator = Validator::make($request->all(), $rules, [
            'msg91_auth_key.required' => 'MSG91 Auth Key is required before activating the MSG91 Gateway.',
            'msg91_sender_id.required' => 'Sender ID is required before activating the MSG91 Gateway.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($request->except(['msg91_auth_key']));
        }

        $validated = $validator->validated();
        $validated['msg91_enabled'] = $enablingGateway;
        $validated['otp_test_mode_enabled'] = $request->boolean('otp_test_mode_enabled');

        $this->configService->saveSettings($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'otp_gateway_settings_updated',
            'description' => 'Updated OTP Gateway configuration (Gateway: ' . ($enablingGateway ? 'Active' : 'Inactive') . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'OTP Gateway configuration saved securely.');
    }

    public function testConnection(Request $request)
    {
        $result = $this->msg91Service->testConnection();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'otp_gateway_connection_tested',
            'description' => 'Tested MSG91 OTP Gateway connection: ' . ($result['success'] ? 'Passed' : 'Failed'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
