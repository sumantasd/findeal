<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Otp\OtpManagerService;
use App\Services\Otp\OtpPurpose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    public function __construct(protected OtpManagerService $otpManager)
    {
    }

    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'string', 'max:20'],
            'purpose' => ['required', 'string', 'in:' . implode(',', OtpPurpose::PUBLIC_AUTH_PURPOSES)],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $purpose = $request->input('purpose');
        $cleanPhone = $this->otpManager->normalizePhone((string) $request->input('phone'));

        if (!$this->otpManager->isValidIndianMobile($cleanPhone)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid 10-digit Indian mobile number.',
            ], 422);
        }

        if ($purpose === OtpPurpose::CUSTOMER_REGISTRATION) {
            $exists = User::where('phone', $cleanPhone)->exists();
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'This mobile number is already registered. Please sign in instead.',
                ], 422);
            }
        } elseif ($purpose === OtpPurpose::CUSTOMER_LOGIN) {
            $exists = User::where('phone', $cleanPhone)->where('role', 'customer')->where('status', 'active')->exists();
            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active Customer account found with this mobile number.',
                ], 422);
            }
        } elseif ($purpose === OtpPurpose::PARTNER_LOGIN) {
            $exists = User::where('phone', $cleanPhone)->where('role', 'partner')->where('status', 'active')->exists();
            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active Partner account found with this mobile number.',
                ], 422);
            }
        }

        $result = $this->otpManager->send(
            $cleanPhone,
            $purpose,
            null,
            $request->ip(),
            $request->userAgent()
        );

        $status = $result['success'] ? 200 : (($result['error_code'] ?? '') === 'SERVICE_UNAVAILABLE' ? 503 : 422);

        return response()->json($result, $status);
    }
}
