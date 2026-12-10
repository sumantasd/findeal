<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PartnerAgreementConfirmation;
use App\Services\Otp\OtpManagerService;
use App\Services\Otp\OtpPurpose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerAgreementController extends Controller
{
    public const AGREEMENT_CODE = 'FINDEAL-PRT-AGR-2026';
    public const AGREEMENT_VERSION = 'v2.0';

    public function __construct(protected OtpManagerService $otpManager)
    {
    }

    public function index()
    {
        $user = Auth::user();
        $partner = $user->partner;

        if (!$partner) {
            abort(403, 'FINDEAL Partner profile not found.');
        }

        $franchiseApp = $partner->franchiseApplication;
        $confirmation = PartnerAgreementConfirmation::where('partner_id', $partner->id)
            ->latest('confirmed_at')
            ->first();

        $isAccepted = ($franchiseApp && $franchiseApp->agreement_status === 'Accepted') || ($confirmation !== null);
        $agreementCode = $confirmation?->agreement_code ?? $franchiseApp?->application_no ?? self::AGREEMENT_CODE;
        $agreementVersion = $confirmation?->agreement_version ?? $franchiseApp?->agreement_version ?? self::AGREEMENT_VERSION;
        $agreementContent = $franchiseApp?->agreement_snapshot;

        return view('partner.agreement', [
            'user' => $user,
            'partner' => $partner,
            'franchiseApp' => $franchiseApp,
            'confirmation' => $confirmation,
            'isAccepted' => $isAccepted,
            'agreementCode' => $agreementCode,
            'agreementVersion' => $agreementVersion,
            'agreementContent' => $agreementContent,
        ]);
    }

    public function sendOtp(Request $request)
    {
        $user = Auth::user();
        $partner = $user->partner;

        if (!$partner) {
            return response()->json(['success' => false, 'message' => 'Partner profile not found.'], 403);
        }

        if (($partner->franchiseApplication && $partner->franchiseApplication->agreement_status === 'Accepted')
            || PartnerAgreementConfirmation::where('partner_id', $partner->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Your Partner Agreement is already accepted and verified.'], 422);
        }

        $result = $this->otpManager->send(
            (string) $user->phone,
            OtpPurpose::PARTNER_AGREEMENT,
            $user->id,
            $request->ip(),
            $request->userAgent()
        );

        $status = $result['success'] ? 200 : (($result['error_code'] ?? '') === 'SERVICE_UNAVAILABLE' ? 503 : 422);

        return response()->json($result, $status);
    }

    public function confirm(Request $request)
    {
        $user = Auth::user();
        $partner = $user->partner;

        if (!$partner) {
            abort(403, 'Partner profile not found.');
        }

        $request->validate([
            'otp_code' => ['required', 'string', 'regex:/^\d{4,8}$/'],
            'accept_terms' => ['accepted'],
        ], [
            'accept_terms.accepted' => 'Please confirm that you have read and accepted the FINDEAL Partner Agreement.',
        ]);

        $verification = $this->otpManager->verify(
            (string) $user->phone,
            OtpPurpose::PARTNER_AGREEMENT,
            (string) $request->input('otp_code'),
            $user->id,
            $request->ip(),
            $request->userAgent()
        );

        if (!$verification['success']) {
            return back()->withErrors(['otp_code' => $verification['message']]);
        }

        $confirmation = PartnerAgreementConfirmation::create([
            'partner_id' => $partner->id,
            'user_id' => $user->id,
            'otp_verification_id' => $verification['verification_id'],
            'agreement_code' => self::AGREEMENT_CODE,
            'agreement_version' => self::AGREEMENT_VERSION,
            'verified_phone' => $verification['phone'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => [
                'gateway' => $verification['gateway'],
                'verification_method' => 'mobile_otp',
                'note' => 'Electronic OTP acceptance confirmation (not a legally recognized digital signature).',
            ],
            'confirmed_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'partner_agreement_confirmed',
            'description' => "Partner #{$partner->partner_code} confirmed agreement " . self::AGREEMENT_CODE . ' (' . self::AGREEMENT_VERSION . ') via mobile OTP.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => PartnerAgreementConfirmation::class,
            'entity_id' => $confirmation->id,
        ]);

        return back()->with('success', 'Partner Agreement confirmed and recorded securely.');
    }
}
