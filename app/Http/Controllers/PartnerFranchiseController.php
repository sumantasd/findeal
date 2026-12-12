<?php

namespace App\Http\Controllers;

use App\Mail\FranchiseAgreementMail;
use App\Mail\FranchiseSubmissionConfirmationMail;
use App\Models\ActivityLog;
use App\Models\OtpVerification;
use App\Models\Partner;
use App\Models\PartnerAgreementConfirmation;
use App\Models\PartnerFranchiseApplication;
use App\Models\PartnerFranchisePayment;
use App\Models\PartnerKyc;
use App\Models\User;
use App\Services\Franchise\FranchiseConfigurationService;
use App\Services\Franchise\LeegalityService;
use App\Services\Franchise\RazorpayService;
use App\Services\Otp\OtpManagerService;
use App\Services\Otp\OtpPurpose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PartnerFranchiseController extends Controller
{
    public const SESSION_APP_ID = 'franchise_app_id';
    public const SESSION_APP_TOKEN = 'franchise_app_token';

    public const DOC_FIELD_MAP = [
        'pan_doc' => 'pan_doc_path',
        'aadhaar_doc' => 'aadhaar_doc_path',
        'selfie_doc' => 'selfie_doc_path',
        'bank_proof_doc' => 'bank_proof_doc_path',
        'trade_license_doc' => 'trade_license_doc_path',
        'gst_certificate_doc' => 'gst_certificate_doc_path',
    ];

    public function __construct(
        protected FranchiseConfigurationService $configService,
        protected RazorpayService $razorpayService,
        protected OtpManagerService $otpManager,
        protected LeegalityService $leegalityService
    ) {
    }

    public function landing()
    {
        $fee = $this->configService->getFeeBreakdown();
        $categories = $this->configService->getApplicantCategories();

        return view('public.partner-franchise-landing', compact('fee', 'categories'));
    }

    public function showApply(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if ($application && $application->current_step >= 6 && $application->payment_status !== 'Successful') {
            if ($this->razorpayService->reconcilePendingOrder($application)) {
                $application->refresh();
            }
        }
        $categories = $this->configService->getApplicantCategories();
        $fee = $this->configService->getFeeBreakdown();
        $locationTree = $this->configService->getLocationTree();
        $agreementVersion = $this->configService->getAgreementVersion();
        $renderedAgreement = $application
            ? ($application->agreement_snapshot ?: $this->configService->renderAgreementForApplication($application))
            : '';
        $razorpayKeyId = $this->configService->getRazorpayKeyId();
        $leegalityConfigured = $this->leegalityService->isConfigured();

        return view('public.partner-franchise-apply', compact(
            'application',
            'categories',
            'fee',
            'locationTree',
            'agreementVersion',
            'renderedAgreement',
            'razorpayKeyId',
            'leegalityConfigured'
        ));
    }

    public function saveDetails(Request $request)
    {
        $categories = $this->configService->getApplicantCategories();
        $application = $this->resolveActiveApplication($request);

        $rawPhone = $this->otpManager->normalizePhone((string) $request->input('phone', ''));
        $rawAltPhone = $request->filled('alternate_phone')
            ? $this->otpManager->normalizePhone((string) $request->input('alternate_phone'))
            : null;
        $rawPan = $request->filled('pan_number')
            ? strtoupper(trim((string) $request->input('pan_number')))
            : null;
        $rawAadhaar = $request->filled('aadhaar_number')
            ? preg_replace('/\D+/', '', (string) $request->input('aadhaar_number'))
            : null;

        $rawDob = trim((string) $request->input('dob', ''));
        $normalizedDob = null;
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $rawDob, $m)) {
            if (checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                $normalizedDob = "{$m[3]}-{$m[2]}-{$m[1]}";
            } else {
                $normalizedDob = 'invalid-calendar-date';
            }
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDob)) {
            $parts = explode('-', $rawDob);
            $normalizedDob = checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]) ? $rawDob : 'invalid-calendar-date';
        } elseif ($rawDob !== '') {
            $normalizedDob = 'invalid-dob-format';
        }

        $request->merge([
            'phone' => $rawPhone,
            'alternate_phone' => $rawAltPhone,
            'pan_number' => $rawPan,
            'aadhaar_number' => $rawAadhaar,
            'dob' => $normalizedDob,
        ]);

        $ignoreUserId = Auth::id() ?? $application?->user_id;

        $validated = $request->validate([
            'applicant_category' => ['nullable', 'string', Rule::in($categories)],
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'father_name' => ['required', 'string', 'min:2', 'max:255'],
            'dob' => ['required', 'date_format:Y-m-d', 'before:today', 'before:-18 years'],
            'gender' => ['required', 'string', Rule::in(['Male', 'Female', 'Other'])],
            'phone' => [
                'required',
                'string',
                'regex:/^[6-9]\d{9}$/',
                Rule::unique('users', 'phone')->ignore($ignoreUserId),
            ],
            'alternate_phone' => ['nullable', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($ignoreUserId),
            ],
            'residential_address' => ['required', 'string', 'min:5', 'max:500'],
            'state' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'block' => ['nullable', 'string', 'max:100'],
            'gram_panchayat' => ['required', 'string', 'max:100'],
            'village_town' => ['required', 'string', 'max:120'],
            'pincode' => ['required', 'string', 'regex:/^[1-9]\d{5}$/'],
            'business_name' => ['required', 'string', 'min:2', 'max:255'],
            'business_address' => ['required', 'string', 'min:5', 'max:500'],
            'pan_number' => ['nullable', 'string', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'aadhaar_number' => ['nullable', 'string', 'regex:/^\d{12}$/'],
        ], [
            'dob.required' => 'Please enter your Date of Birth in DD/MM/YYYY format.',
            'dob.date_format' => 'Please enter a valid Date of Birth in DD/MM/YYYY format (e.g. 27/01/1998).',
            'dob.before' => 'Applicant must be at least 18 years old and Date of Birth cannot be in the future.',
            'gram_panchayat.required' => 'Please enter your Gram Panchayat / Municipality.',
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'phone.unique' => 'This mobile number is already registered with a FINDEAL account. Please sign in.',
            'pincode.regex' => 'Please enter a valid 6-digit Indian PIN code.',
            'pan_number.regex' => 'Please enter a valid 10-character PAN number.',
            'aadhaar_number.regex' => 'Please enter a valid 12-digit Aadhaar number.',
        ]);

        if (!$application) {
            $token = Str::random(64);
            $application = DB::transaction(function () use ($validated, $token) {
                return PartnerFranchiseApplication::create(array_merge($validated, [
                    'application_no' => $this->generateUniqueApplicationNo(),
                    'user_id' => Auth::id(),
                    'current_step' => 2,
                    'application_status' => 'Draft',
                    'session_token' => $token,
                ]));
            });

            $request->session()->put(self::SESSION_APP_ID, $application->id);
            $request->session()->put(self::SESSION_APP_TOKEN, $token);
        } else {
            if ($application->submitted_at !== null) {
                return back()->withErrors(['application' => 'This franchise application has already been submitted.']);
            }
            $application->update(array_merge($validated, [
                'current_step' => max((int) $application->current_step, 2),
            ]));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'application_no' => $application->application_no,
                'current_step' => $application->current_step,
                'agreement_text' => $this->configService->renderAgreementForApplication($application),
            ]);
        }

        return redirect()->route('register.partner', ['step' => 2])
            ->with('success', 'Applicant details saved. Please select your Applicant Category.');
    }

    public function saveCategory(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return redirect()->route('register.partner')->withErrors(['application' => 'Please complete Step 1 details first.']);
        }
        if ($application->submitted_at !== null) {
            return back()->withErrors(['application' => 'This application has already been submitted.']);
        }

        $categories = $this->configService->getApplicantCategories();
        $validated = $request->validate([
            'applicant_category' => ['required', 'string', Rule::in($categories)],
        ]);

        $application->update([
            'applicant_category' => $validated['applicant_category'],
            'current_step' => max((int) $application->current_step, 3),
        ]);

        return redirect()->route('register.partner', ['step' => 3])
            ->with('success', 'Applicant category saved. Please verify your mobile number via OTP.');
    }

    public function sendRegistrationOtp(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Please complete Step 1 and Step 2 first.'], 404);
        }
        if (empty($application->applicant_category)) {
            return response()->json(['success' => false, 'message' => 'Please select an Applicant Category first.'], 422);
        }

        $result = $this->otpManager->send(
            $application->phone,
            OtpPurpose::PARTNER_REGISTRATION,
            Auth::id(),
            $request->ip(),
            $request->userAgent()
        );

        $status = $result['success'] ? 200 : (($result['error_code'] ?? '') === 'SERVICE_UNAVAILABLE' ? 503 : 422);
        return response()->json($result, $status);
    }

    public function verifyRegistrationOtp(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return redirect()->route('register.partner')->withErrors(['application' => 'Application session not found.']);
        }
        if (empty($application->applicant_category)) {
            return redirect()->route('register.partner', ['step' => 2])->withErrors(['applicant_category' => 'Please select your Applicant Category first.']);
        }

        $request->validate([
            'otp_code' => ['required', 'string', 'regex:/^\d{4,8}$/'],
        ], [
            'otp_code.required' => 'Please enter the Registration OTP sent to your mobile.',
            'otp_code.regex' => 'Please enter a valid 6-digit OTP.',
        ]);

        $verification = $this->otpManager->verify(
            $application->phone,
            OtpPurpose::PARTNER_REGISTRATION,
            (string) $request->input('otp_code'),
            Auth::id(),
            $request->ip(),
            $request->userAgent()
        );

        if (!$verification['success']) {
            return back()->withErrors(['reg_otp_code' => $verification['message']]);
        }

        $application->update([
            'registration_otp_verification_id' => $verification['verification_id'] ?? null,
            'registration_otp_verified_at' => now(),
            'current_step' => max((int) $application->current_step, 4),
        ]);

        return redirect()->route('register.partner', ['step' => 4])
            ->with('success', 'Mobile number verified successfully. Please upload your KYC documents.');
    }

    public function uploadKyc(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return redirect()->route('register.partner')->withErrors(['application' => 'Please complete Step 1 details first.']);
        }
        if ($application->registration_otp_verified_at === null) {
            return redirect()->route('register.partner', ['step' => 3])
                ->withErrors(['reg_otp_code' => 'Please verify your mobile number via Registration OTP before uploading KYC documents.']);
        }
        if ($application->submitted_at !== null) {
            return back()->withErrors(['application' => 'Documents cannot be modified after final submission.']);
        }

        $rules = [
            'pan_doc' => [empty($application->pan_doc_path) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'aadhaar_doc' => [empty($application->aadhaar_doc_path) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'selfie_doc' => [empty($application->selfie_doc_path) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'bank_proof_doc' => [empty($application->bank_proof_doc_path) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'trade_license_doc' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'gst_certificate_doc' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ];

        $request->validate($rules, [
            'pan_doc.required' => 'PAN Card document is mandatory.',
            'aadhaar_doc.required' => 'Aadhaar Card document is mandatory.',
            'selfie_doc.required' => 'Applicant Selfie / Passport Size Photograph is mandatory.',
            'bank_proof_doc.required' => 'Cancelled Cheque or Bank Account Proof is mandatory.',
        ]);

        $updates = [];
        $dir = "private/franchise_kyc/{$application->application_no}";

        foreach (self::DOC_FIELD_MAP as $inputKey => $column) {
            if ($request->hasFile($inputKey)) {
                $updates[$column] = $request->file($inputKey)->store($dir, 'local');
            }
        }

        if (!empty($updates) || $application->hasAllMandatoryKycDocs()) {
            $updates['kyc_status'] = $application->hasAllMandatoryKycDocs() || (
                (!empty($updates['pan_doc_path'] ?? $application->pan_doc_path))
                && (!empty($updates['aadhaar_doc_path'] ?? $application->aadhaar_doc_path))
                && (!empty($updates['selfie_doc_path'] ?? $application->selfie_doc_path))
                && (!empty($updates['bank_proof_doc_path'] ?? $application->bank_proof_doc_path))
            ) ? 'Submitted' : 'Pending';
            $updates['current_step'] = max((int) $application->current_step, 5);
            $application->update($updates);
        }

        return redirect()->route('register.partner', ['step' => 5])
            ->with('success', 'KYC documents uploaded securely. Please review and accept the Franchise Agreement.');
    }

    public function previewKycDoc(string $docType, Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application || !isset(self::DOC_FIELD_MAP[$docType])) {
            abort(403, 'Unauthorized document access.');
        }

        $column = self::DOC_FIELD_MAP[$docType];
        $path = $application->{$column};

        if (empty($path) || !Storage::disk('local')->exists($path)) {
            abort(404, 'Document not found.');
        }

        return Storage::disk('local')->response($path);
    }

    public function deleteKycDoc(string $docType, Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application || !isset(self::DOC_FIELD_MAP[$docType])) {
            abort(403, 'Unauthorized document action.');
        }
        if ($application->submitted_at !== null) {
            return back()->withErrors(['application' => 'Cannot delete KYC documents after final submission.']);
        }

        $column = self::DOC_FIELD_MAP[$docType];
        $application->update([
            $column => null,
            'kyc_status' => 'Pending',
        ]);

        return redirect()->route('register.partner', ['step' => 4])
            ->with('success', 'Document removed. You may upload a replacement before final submission.');
    }

    public function sendAgreementOtp(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application session not found.'], 404);
        }
        if (!$application->hasAllMandatoryKycDocs()) {
            return response()->json(['success' => false, 'message' => 'Please upload all mandatory KYC documents before agreement verification.'], 422);
        }

        $result = $this->otpManager->send(
            $application->phone,
            OtpPurpose::PARTNER_AGREEMENT,
            Auth::id(),
            $request->ip(),
            $request->userAgent()
        );

        $status = $result['success'] ? 200 : (($result['error_code'] ?? '') === 'SERVICE_UNAVAILABLE' ? 503 : 422);
        return response()->json($result, $status);
    }

    public function verifyAgreementOtp(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return redirect()->route('register.partner')->withErrors(['application' => 'Application session not found.']);
        }
        if (!$application->hasAllMandatoryKycDocs()) {
            return redirect()->route('register.partner', ['step' => 4])
                ->withErrors(['kyc' => 'Mandatory KYC documents must be uploaded before accepting the agreement.']);
        }

        $request->validate([
            'accept_terms' => ['accepted'],
            'otp_code' => ['required', 'string', 'regex:/^\d{4,8}$/'],
        ], [
            'accept_terms.accepted' => 'You must confirm acceptance of the FINDEAL Franchise Agreement.',
            'otp_code.required' => 'Please enter the 6-digit Agreement Verification OTP.',
        ]);

        $verification = $this->otpManager->verify(
            $application->phone,
            OtpPurpose::PARTNER_AGREEMENT,
            (string) $request->input('otp_code'),
            Auth::id(),
            $request->ip(),
            $request->userAgent()
        );

        if (!$verification['success']) {
            return back()->withErrors(['otp_code' => $verification['message']]);
        }

        $version = $this->configService->getAgreementVersion();
        $snapshot = $this->configService->renderAgreementForApplication($application);

        $application->update([
            'agreement_status' => 'Accepted',
            'agreement_version' => $version,
            'agreement_snapshot' => $snapshot,
            'current_step' => max((int) $application->current_step, 6),
        ]);

        // Store OTP verification reference & metadata cleanly in session/snapshot for final confirmation record
        $request->session()->put('franchise_agreement_otp_' . $application->id, [
            'otp_verification_id' => $verification['verification_id'],
            'verified_phone' => $verification['phone'],
            'gateway' => $verification['gateway'],
            'accepted_at' => now()->toDateTimeString(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Immediately dispatch accepted Agreement Copy to applicant's registered email without blocking on mail errors
        $this->dispatchAgreementEmail($application, $snapshot);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'franchise_agreement_accepted',
            'description' => "Franchise Application #{$application->application_no} accepted Agreement {$version} via mobile OTP.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => PartnerFranchiseApplication::class,
            'entity_id' => $application->id,
        ]);

        return redirect()->route('register.partner', ['step' => 6])
            ->with('success', 'Franchise Agreement accepted and verified via OTP. Proceed to Franchise Fee payment.');
    }

    public function retryAgreementEmail(Request $request, ?string $applicationNo = null)
    {
        $application = $applicationNo
            ? PartnerFranchiseApplication::where('application_no', $applicationNo)->firstOrFail()
            : $this->resolveActiveApplication($request);

        if (!$application || $application->agreement_status !== 'Accepted') {
            return back()->withErrors(['agreement' => 'Verified agreement not found for email dispatch.']);
        }

        if ($application->user_id && Auth::id() !== $application->user_id && !(Auth::user()?->isAdmin() || Auth::user()?->isSuperAdmin())) {
            if ($request->session()->get(self::SESSION_APP_ID) !== $application->id) {
                abort(403, 'Unauthorized.');
            }
        }

        $content = $application->agreement_snapshot ?: $this->configService->renderAgreementForApplication($application);
        $sent = $this->dispatchAgreementEmail($application, $content);

        return back()->with(
            $sent ? 'success' : 'error',
            $sent ? 'Accepted Franchise Agreement copy sent to ' . $application->email : 'Email dispatch failed. Please try again later.'
        );
    }

    protected function dispatchAgreementEmail(PartnerFranchiseApplication $application, string $agreementContent): bool
    {
        try {
            Mail::to($application->email)->send(new FranchiseAgreementMail($application, $agreementContent));
            $application->update([
                'agreement_email_status' => 'sent',
                'agreement_email_sent_at' => now(),
                'agreement_email_error' => null,
            ]);
            return true;
        } catch (\Throwable $e) {
            Log::warning('Franchise Agreement email dispatch failed.', [
                'application_no' => $application->application_no,
                'email' => $application->email,
                'error' => $e->getMessage(),
            ]);
            $application->update([
                'agreement_email_status' => 'failed',
                'agreement_email_error' => substr($e->getMessage(), 0, 500),
            ]);
            return false;
        }
    }

    public function initiateLeegalityEsign(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application session not found.'], 404);
        }
        if (!$application->hasAllMandatoryKycDocs()) {
            return response()->json(['success' => false, 'message' => 'Please upload all mandatory KYC documents before signing the Agreement.'], 422);
        }

        $request->validate([
            'terms_accepted' => 'accepted',
        ], [
            'terms_accepted.accepted' => 'Please accept the Franchise Agreement Terms & Conditions before proceeding to Aadhaar eSign.',
        ]);

        if ($application->isAgreementSigned()) {
            return response()->json([
                'success' => true,
                'already_signed' => true,
                'message' => 'Franchise Agreement is already signed.',
                'agreement_status' => $application->agreement_status,
            ]);
        }

        $agreementText = $application->agreement_snapshot ?: $this->configService->renderAgreementForApplication($application);
        $callbackUrl = route('partner.franchise.agreement.leegality.verify');
        $result = $this->leegalityService->initiateEsign($application, $agreementText, $callbackUrl);

        if ($result['success']) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'franchise_agreement_esign_initiated',
                'description' => "Initiated Leegality Aadhaar OTP eSign for Franchise Application #{$application->application_no}.",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'entity_type' => PartnerFranchiseApplication::class,
                'entity_id' => $application->id,
            ]);
        }

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function verifyLeegalityEsign(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        $documentId = $request->input('document_id') ?? $request->input('documentId');

        if (!$application && !empty($documentId)) {
            $application = PartnerFranchiseApplication::where('esign_document_id', (string) $documentId)->first();
        }

        if (!$application) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Application session not found.'], 404);
            }
            return redirect()->route('register.partner', ['step' => 5])->withErrors(['agreement' => 'Application session not found.']);
        }

        $result = $this->leegalityService->verifyAndCompleteEsign($application);

        if (!$result['success']) {
            if ($request->expectsJson()) {
                return response()->json($result, 422);
            }
            return redirect()->route('register.partner', ['step' => 5])->withErrors(['agreement' => $result['message']]);
        }

        $freshApp = $application->fresh();
        $agreementContent = $freshApp->agreement_snapshot ?: $this->configService->renderAgreementForApplication($freshApp);
        $this->dispatchAgreementEmail($freshApp, $agreementContent);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'franchise_agreement_esigned',
            'description' => "Completed Leegality Aadhaar OTP eSign for Franchise Application #{$application->application_no}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => PartnerFranchiseApplication::class,
            'entity_id' => $application->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()->route('register.partner', ['step' => 6])
            ->with('success', $result['message']);
    }

    public function leegalityWebhook(Request $request)
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('X-Leegality-Signature') ?? $request->header('X-Webhook-Signature');

        if (!$this->leegalityService->verifyWebhookSignature($rawPayload, $signature)) {
            return response()->json(['message' => 'Invalid Leegality webhook signature.'], 401);
        }

        $payload = json_decode($rawPayload, true);
        if (!is_array($payload)) {
            return response()->json(['message' => 'Invalid JSON payload.'], 400);
        }

        $documentId = (string) ($payload['documentId'] ?? ($payload['data']['documentId'] ?? ''));
        $status = strtoupper((string) ($payload['status'] ?? ($payload['event'] ?? ($payload['data']['status'] ?? ''))));

        if ($documentId !== '' && in_array($status, ['COMPLETED', 'SIGNED', 'SUCCESS', 'DOCUMENT.SIGNED', 'DOCUMENT_SIGNED'], true)) {
            $application = PartnerFranchiseApplication::where('esign_document_id', $documentId)->first();
            if ($application && !$application->isAgreementSigned()) {
                $this->leegalityService->markApplicationSigned($application, $payload);
                $freshApp = $application->fresh();
                $agreementContent = $freshApp->agreement_snapshot ?: $this->configService->renderAgreementForApplication($freshApp);
                $this->dispatchAgreementEmail($freshApp, $agreementContent);
            }
        }

        return response()->json(['status' => 'ok']);
    }

    public function downloadAgreement(Request $request, ?string $applicationNo = null)
    {
        $application = $applicationNo
            ? PartnerFranchiseApplication::where('application_no', $applicationNo)->firstOrFail()
            : $this->resolveActiveApplication($request);

        if (!$application) {
            abort(404, 'Application not found.');
        }

        // Authorization check
        if ($application->user_id && Auth::id() !== $application->user_id && !(Auth::user()?->isAdmin() || Auth::user()?->isSuperAdmin())) {
            if ($request->session()->get(self::SESSION_APP_ID) !== $application->id) {
                abort(403, 'Unauthorized agreement download.');
            }
        }

        $content = $application->agreement_snapshot ?: $this->configService->renderAgreementForApplication($application);
        $html = view('public.partner-franchise-agreement-download', compact('application', 'content'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"FINDEAL_Franchise_Agreement_{$application->application_no}.html\"",
        ]);
    }

    public function createPaymentOrder(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application session not found.'], 404);
        }
        if (!$application->hasAllMandatoryKycDocs() || !$application->isAgreementSigned()) {
            return response()->json(['success' => false, 'message' => 'Complete KYC upload and Agreement eSign before paying the Franchise Fee.'], 422);
        }

        $order = $this->razorpayService->createFranchiseFeeOrder($application);
        return response()->json($order, $order['success'] ? 200 : 422);
    }

    public function verifyPayment(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application session not found.'], 404);
        }

        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:100'],
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
        ]);

        $payment = PartnerFranchisePayment::where('franchise_application_id', $application->id)
            ->where('razorpay_order_id', $validated['razorpay_order_id'])
            ->first();

        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Payment order does not match this application.'], 404);
        }

        if (strtoupper((string) $payment->currency) !== 'INR' || (float) $payment->total_amount <= 0) {
            return response()->json(['success' => false, 'message' => 'Invalid payment order currency or amount.'], 422);
        }

        // Idempotent guard for duplicate browser callbacks
        if ($payment->status === 'successful' && $payment->razorpay_payment_id === $validated['razorpay_payment_id']) {
            return response()->json([
                'success' => true,
                'message' => 'Franchise Fee payment already verified.',
                'payment_status' => 'Successful',
            ]);
        }

        if (!$this->razorpayService->verifyPaymentSignature(
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature']
        )) {
            $this->razorpayService->markPaymentFailed($payment, 'Invalid Razorpay payment signature.');
            return response()->json(['success' => false, 'message' => 'Payment signature verification failed.'], 422);
        }

        $this->razorpayService->markPaymentSuccessful(
            $payment,
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature'],
            null,
            ['verified_via' => 'checkout_callback']
        );

        $application->update(['current_step' => max((int) $application->current_step, 6)]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'franchise_fee_verified',
            'description' => "Verified Franchise Fee payment #{$validated['razorpay_payment_id']} for Application #{$application->application_no}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => PartnerFranchisePayment::class,
            'entity_id' => $payment->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Franchise Fee payment verified successfully.',
            'payment_status' => 'Successful',
        ]);
    }

    public function cancelPayment(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Application session not found.'], 404);
        }

        $orderId = (string) $request->input('razorpay_order_id', '');
        $payment = $application->payments()
            ->when($orderId !== '', fn ($q) => $q->where('razorpay_order_id', $orderId))
            ->latest('id')
            ->first();

        if ($payment && $payment->status !== 'successful') {
            $this->razorpayService->markPaymentCancelled($payment);
        }

        return response()->json([
            'success' => true,
            'payment_status' => $application->fresh()->payment_status,
            'message' => 'Payment cancelled. Your application progress is preserved and you may retry anytime.',
        ]);
    }

    public function webhook(Request $request)
    {
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');

        if (!$this->razorpayService->verifyWebhookSignature($rawBody, $signature)) {
            return response()->json(['status' => 'invalid_signature'], 400);
        }

        $payload = json_decode($rawBody, true) ?? [];
        $event = $payload['event'] ?? '';
        $eventId = (string) ($request->header('X-Razorpay-Event-Id') ?: ($payload['payload']['payment']['entity']['id'] ?? '') . '_' . $event);
        $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
        $orderId = $paymentEntity['order_id'] ?? ($payload['payload']['order']['entity']['id'] ?? null);
        $paymentId = $paymentEntity['id'] ?? null;

        if (!$orderId) {
            return response()->json(['status' => 'ignored']);
        }

        $payment = PartnerFranchisePayment::where('razorpay_order_id', $orderId)->first();
        if (!$payment) {
            return response()->json(['status' => 'order_not_found']);
        }

        // Duplicate webhook idempotency check
        if ($payment->webhook_event_id === $eventId && $payment->status === 'successful') {
            return response()->json(['status' => 'duplicate_ignored']);
        }

        if (in_array($event, ['payment.captured', 'order.paid'], true) && $paymentId) {
            $this->razorpayService->markPaymentSuccessful(
                $payment,
                $paymentId,
                null,
                $eventId,
                ['webhook_event' => $event]
            );
        } elseif ($event === 'payment.failed') {
            $this->razorpayService->markPaymentFailed(
                $payment,
                $paymentEntity['error_description'] ?? 'Payment failed at gateway',
                $eventId
            );
        }

        return response()->json(['status' => 'ok']);
    }

    public function submitFinal(Request $request)
    {
        $application = $this->resolveActiveApplication($request);
        if (!$application) {
            return redirect()->route('register.partner')->withErrors(['application' => 'Application session not found.']);
        }

        if ($application->submitted_at !== null) {
            return redirect()->route('partner.franchise.success', $application->application_no);
        }

        if (empty($application->full_name)) {
            return redirect()->route('register.partner', ['step' => 1])->withErrors(['details' => 'Please complete your personal and business details.']);
        }
        if (empty($application->applicant_category)) {
            return redirect()->route('register.partner', ['step' => 2])->withErrors(['applicant_category' => 'Please select your Applicant Category.']);
        }
        if ($application->registration_otp_verified_at === null) {
            return redirect()->route('register.partner', ['step' => 3])->withErrors(['reg_otp_code' => 'Please verify your mobile number via Registration OTP.']);
        }
        if (!$application->hasAllMandatoryKycDocs()) {
            return redirect()->route('register.partner', ['step' => 4])->withErrors(['kyc' => 'Please upload all mandatory KYC documents.']);
        }
        if (!$application->isAgreementSigned()) {
            return redirect()->route('register.partner', ['step' => 5])->withErrors(['agreement' => 'Please complete Agreement signing via Leegality Aadhaar OTP eSign.']);
        }
        if ($application->payment_status !== 'Successful') {
            return redirect()->route('register.partner', ['step' => 6])->withErrors(['payment' => 'Franchise Fee payment must be verified before final submission.']);
        }

        if ($application->submitted_at !== null) {
            return redirect()->route('partner.franchise.success', $application->application_no);
        }

        if (!Auth::check()) {
            $request->validate([
                'password' => ['required', 'confirmed', Password::defaults()],
            ]);
        }

        $agreementOtpData = $request->session()->get('franchise_agreement_otp_' . $application->id, []);

        $outcome = DB::transaction(function () use ($request, $application, $agreementOtpData) {
            $lockedApp = PartnerFranchiseApplication::where('id', $application->id)->lockForUpdate()->firstOrFail();

            if ($lockedApp->submitted_at !== null) {
                return ['already_submitted' => true, 'user' => $lockedApp->user];
            }

            if (!$lockedApp->isAgreementSigned() || $lockedApp->payment_status !== 'Successful') {
                abort(422, 'Agreement signing and Franchise Fee payment must be completed before final submission.');
            }

            $user = Auth::user();

            if (!$user) {
                $existingPhone = User::where('phone', $lockedApp->phone)->first();
                if ($existingPhone) {
                    abort(422, 'Mobile number already associated with an existing account.');
                }

                $user = User::create([
                    'name' => $lockedApp->full_name,
                    'email' => $lockedApp->email,
                    'phone' => $lockedApp->phone,
                    'role' => 'partner',
                    'code' => null,
                    'status' => 'active',
                    'password' => Hash::make((string) $request->input('password')),
                ]);
            }

            $partner = $user->partner;
            if (!$partner) {
                $partner = Partner::create([
                    'user_id' => $user->id,
                    'partner_code' => null,
                    'company_name' => $lockedApp->business_name ?: ($lockedApp->full_name . ' Centre'),
                    'business_type' => $lockedApp->applicant_category,
                    'applicant_category' => $lockedApp->applicant_category,
                    'pan_number' => $lockedApp->pan_number,
                    'status' => 'pending',
                    'franchise_status' => 'pending_verification',
                ]);
            }

            PartnerKyc::updateOrCreate(
                ['partner_id' => $partner->id],
                [
                    'pan_file' => $lockedApp->pan_doc_path,
                    'aadhaar_front' => $lockedApp->aadhaar_doc_path,
                    'cancelled_cheque' => $lockedApp->bank_proof_doc_path,
                    'gst_certificate' => $lockedApp->trade_license_doc_path,
                    'verification_status' => 'pending',
                ]
            );

            $isLeegality = $lockedApp->esign_provider === 'leegality';
            $confirmation = PartnerAgreementConfirmation::create([
                'partner_id' => $partner->id,
                'user_id' => $user->id,
                'otp_verification_id' => $isLeegality ? null : ($agreementOtpData['otp_verification_id'] ?? null),
                'agreement_code' => $lockedApp->application_no,
                'agreement_version' => $lockedApp->agreement_version ?: $this->configService->getAgreementVersion(),
                'verified_phone' => $lockedApp->phone,
                'ip_address' => $agreementOtpData['ip_address'] ?? $request->ip(),
                'user_agent' => $agreementOtpData['user_agent'] ?? $request->userAgent(),
                'metadata' => [
                    'gateway' => $isLeegality ? 'leegality' : ($agreementOtpData['gateway'] ?? 'otp'),
                    'verification_method' => $isLeegality ? 'aadhaar_otp_esign' : 'mobile_otp',
                    'document_id' => $lockedApp->esign_document_id,
                    'note' => $isLeegality
                        ? 'Electronically signed via Leegality Aadhaar OTP eSign.'
                        : 'Electronic OTP acceptance confirmation.',
                ],
                'confirmed_at' => $lockedApp->esign_signed_at ?? now(),
            ]);

            $lockedApp->payments()->update([
                'partner_id' => $partner->id,
                'user_id' => $user->id,
            ]);

            $lockedApp->update([
                'user_id' => $user->id,
                'partner_id' => $partner->id,
                'agreement_confirmation_id' => $confirmation->id,
                'kyc_status' => 'Submitted',
                'application_status' => 'Under Verification',
                'current_step' => 7,
                'submitted_at' => now(),
                'session_token' => null,
            ]);

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'franchise_application_submitted',
                'description' => "Submitted Franchise Application #{$lockedApp->application_no} (Under Verification).",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'entity_type' => PartnerFranchiseApplication::class,
                'entity_id' => $lockedApp->id,
            ]);

            return ['already_submitted' => false, 'user' => $user];
        });

        $user = $outcome['user'];
        if ($outcome['already_submitted']) {
            return redirect()->route('partner.franchise.success', $application->application_no);
        }

        $request->session()->forget([self::SESSION_APP_ID, self::SESSION_APP_TOKEN, 'franchise_agreement_otp_' . $application->id]);

        // Dispatch submission confirmation email safely
        try {
            Mail::to($application->email)->send(new FranchiseSubmissionConfirmationMail($application->fresh()));
        } catch (\Throwable $e) {
            Log::warning('Franchise submission confirmation email failed.', [
                'application_no' => $application->application_no,
                'error' => $e->getMessage(),
            ]);
        }

        if (!Auth::check()) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        return redirect()->route('partner.franchise.success', $application->application_no);
    }

    public function success(string $applicationNo)
    {
        $application = PartnerFranchiseApplication::with(['successfulPayment', 'agreementConfirmation'])
            ->where('application_no', $applicationNo)
            ->firstOrFail();

        if ($application->user_id !== Auth::id() && !(Auth::user()?->isAdmin() || Auth::user()?->isSuperAdmin())) {
            abort(403, 'Unauthorized access.');
        }

        return view('public.partner-franchise-success', compact('application'));
    }

    public function downloadReceipt(string $applicationNo)
    {
        $application = PartnerFranchiseApplication::with('successfulPayment')
            ->where('application_no', $applicationNo)
            ->firstOrFail();

        if ($application->user_id !== Auth::id() && !(Auth::user()?->isAdmin() || Auth::user()?->isSuperAdmin())) {
            abort(403, 'Unauthorized access.');
        }

        $payment = $application->successfulPayment;
        if (!$payment) {
            abort(404, 'No verified Franchise Fee payment found.');
        }

        $html = view('public.partner-franchise-receipt', compact('application', 'payment'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"FINDEAL_Franchise_Fee_Receipt_{$payment->receipt_no}.html\"",
        ]);
    }

    protected function resolveActiveApplication(Request $request): ?PartnerFranchiseApplication
    {
        if (Auth::check() && Auth::user()->isPartner()) {
            $app = PartnerFranchiseApplication::where('user_id', Auth::id())->latest('id')->first();
            if ($app) {
                return $app;
            }
        }

        $id = $request->session()->get(self::SESSION_APP_ID);
        $token = $request->session()->get(self::SESSION_APP_TOKEN);

        if (!$id || !$token) {
            return null;
        }

        return PartnerFranchiseApplication::where('id', $id)
            ->where('session_token', $token)
            ->first();
    }

    protected function generateUniqueApplicationNo(): string
    {
        $prefix = 'FININD';
        $existingNumbers = PartnerFranchiseApplication::withTrashed()
            ->where('application_no', 'like', $prefix . '%')
            ->lockForUpdate()
            ->pluck('application_no');

        $maxSequence = 1000;
        foreach ($existingNumbers as $appNo) {
            if (preg_match('/^FININD(\d+)$/', (string) $appNo, $matches)) {
                $seq = (int) $matches[1];
                if ($seq > $maxSequence) {
                    $maxSequence = $seq;
                }
            }
        }

        return $prefix . ($maxSequence + 1);
    }
}
