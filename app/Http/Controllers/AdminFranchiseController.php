<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Partner;
use App\Models\PartnerFranchiseApplication;
use App\Models\PartnerFranchisePayment;
use App\Models\PartnerKyc;
use App\Services\Franchise\FranchiseConfigurationService;
use App\Services\Franchise\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminFranchiseController extends Controller
{
    public function __construct(
        protected FranchiseConfigurationService $configService,
        protected RazorpayService $razorpayService
    ) {}

    public function index(Request $request)
    {
        $query = PartnerFranchiseApplication::with(['partner', 'payments', 'successfulPayment'])
            ->where('application_status', '!=', 'Draft');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('application_no', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('business_name', 'like', "%{$search}%");
            });
        }

        foreach (['applicant_category', 'state', 'district', 'block', 'gram_panchayat', 'application_status', 'payment_status', 'kyc_status', 'agreement_status'] as $filter) {
            if ($val = $request->input($filter)) {
                $query->where($filter, $val);
            }
        }

        if ($pcStatus = $request->input('partner_code_status')) {
            if ($pcStatus === 'activated') {
                $query->whereNotNull('partner_code');
            } elseif ($pcStatus === 'pending') {
                $query->whereNull('partner_code');
            }
        }

        $applications = $query->latest('submitted_at')->latest('id')->paginate(20)->withQueryString();

        $kpis = [
            'total'                  => PartnerFranchiseApplication::where('application_status', '!=', 'Draft')->count(),
            'new_applications'       => PartnerFranchiseApplication::where('application_status', '!=', 'Draft')
                                          ->where('submitted_at', '>=', now()->subDays(7))->count(),
            'pending_kyc'            => PartnerFranchiseApplication::whereIn('kyc_status', ['Pending', 'Submitted'])
                                          ->where('application_status', '!=', 'Draft')->count(),
            'agreement_completed'    => PartnerFranchiseApplication::whereIn('agreement_status', ['Signed', 'Accepted'])
                                          ->where('application_status', '!=', 'Draft')->count(),
            'paid_count'             => PartnerFranchiseApplication::where('payment_status', 'Successful')->count(),
            'payment_failed'         => PartnerFranchiseApplication::where('payment_status', 'Failed')->count(),
            'approved'               => PartnerFranchiseApplication::where('application_status', 'Approved')->count(),
            'rejected'               => PartnerFranchiseApplication::where('application_status', 'Rejected')->count(),
            'partner_code_activated' => PartnerFranchiseApplication::where('application_status', '!=', 'Draft')
                                          ->whereNotNull('partner_code')->count(),
            'partner_code_pending'   => PartnerFranchiseApplication::where('application_status', '!=', 'Draft')
                                          ->whereNull('partner_code')->count(),
            'total_revenue'          => (float) PartnerFranchisePayment::where('status', 'successful')->sum('total_amount'),
        ];

        $geoQuery = PartnerFranchiseApplication::where('application_status', '!=', 'Draft');
        foreach (['state', 'district', 'block'] as $geoFilter) {
            if ($val = $request->input($geoFilter)) {
                $geoQuery->where($geoFilter, $val);
            }
        }
        $districtBlockStats = $geoQuery
            ->selectRaw('state, district, block, COUNT(*) as total_apps, SUM(CASE WHEN application_status = ? THEN 1 ELSE 0 END) as approved_count', ['Approved'])
            ->groupBy('state', 'district', 'block')
            ->orderByDesc('total_apps')
            ->paginate(10, ['*'], 'geo_page')
            ->withQueryString();

        $categories = $this->configService->getApplicantCategories();

        return view('admin.franchise.index', compact('applications', 'kpis', 'categories', 'districtBlockStats'));
    }

    public function export(Request $request)
    {
        $query = PartnerFranchiseApplication::with(['partner', 'successfulPayment'])
            ->where('application_status', '!=', 'Draft');

        foreach (['applicant_category', 'state', 'district', 'block', 'gram_panchayat', 'application_status', 'payment_status', 'kyc_status'] as $filter) {
            if ($val = $request->input($filter)) {
                $query->where($filter, $val);
            }
        }

        $rows = $query->latest('id')->get();
        $filename = 'franchise-applications-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Application ID', 'Applicant Name', 'Mobile', 'Email', 'Category',
                'Business Name', 'State', 'District', 'Block', 'Gram Panchayat',
                'Masked Aadhaar', 'Application Status', 'KYC Status', 'Payment Status',
                'Fee Paid (INR)', 'Partner Code', 'Submitted At',
            ]);
            foreach ($rows as $app) {
                fputcsv($out, [
                    $app->application_no,
                    $app->full_name,
                    $app->phone,
                    $app->email,
                    $app->applicant_category,
                    $app->business_name,
                    $app->state,
                    $app->district,
                    $app->block,
                    $app->gram_panchayat,
                    $app->masked_aadhaar,
                    $app->application_status,
                    $app->kyc_status,
                    $app->payment_status,
                    $app->successfulPayment?->total_amount ?? '0.00',
                    $app->partner_code ?? $app->partner?->partner_code ?? 'Pending Activation',
                    $app->submitted_at?->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function show(int $id)
    {
        $application = PartnerFranchiseApplication::with(['partner', 'user', 'reviewer', 'payments', 'agreementConfirmation', 'successfulPayment'])
            ->findOrFail($id);

        $user = Auth::user();
        $canViewFullAadhaar = $user->isSuperAdmin() || $user->hasPermission('agents.approve');

        return view('admin.franchise.show', compact('application', 'canViewFullAadhaar'));
    }

    public function document(int $id, string $docType, Request $request)
    {
        $map = [
            'pan_doc'             => 'pan_doc_path',
            'aadhaar_doc'         => 'aadhaar_doc_path',
            'selfie_doc'          => 'selfie_doc_path',
            'bank_proof_doc'      => 'bank_proof_doc_path',
            'trade_license_doc'   => 'trade_license_doc_path',
            'gst_certificate_doc' => 'gst_certificate_doc_path',
        ];
        abort_unless(isset($map[$docType]), 404);

        $user = Auth::user();
        if ($docType === 'aadhaar_doc' && !$user->isSuperAdmin() && !$user->hasPermission('agents.approve')) {
            abort(403, 'Unauthorized to view full Aadhaar document.');
        }

        $application = PartnerFranchiseApplication::findOrFail($id);
        $path = $application->{$map[$docType]};
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        ActivityLog::create([
            'user_id'     => $user->id,
            'action'      => 'franchise_kyc_document_accessed',
            'description' => "Accessed {$docType} for franchise application {$application->application_no}",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'entity_type' => PartnerFranchiseApplication::class,
            'entity_id'   => $application->id,
        ]);

        if ($request->boolean('preview')) {
            return response()->file(Storage::disk('local')->path($path));
        }

        return Storage::disk('local')->download($path, $application->application_no . '-' . $docType . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }

    public function approve(int $id, Request $request)
    {
        $application = PartnerFranchiseApplication::with('partner')->findOrFail($id);

        if ($application->payment_status !== 'Successful' || !$application->isAgreementSigned()) {
            return back()->with('error', 'Cannot approve application before Franchise Fee payment and Agreement eSign verification are completed.');
        }

        $remarks = $request->input('remarks');
        $prefix  = $this->configService->getPartnerCodePrefix();

        DB::transaction(function () use ($application, $remarks, $prefix) {
            $partner = $application->partner;
            $partnerCode = $partner?->partner_code ?: $application->partner_code;

            if (!$partnerCode) {
                $nextNum = (Partner::max('id') ?? 0) + 1001;
                do {
                    $candidate = $prefix . '-' . str_pad((string) $nextNum, 5, '0', STR_PAD_LEFT);
                    $nextNum++;
                } while (Partner::where('partner_code', $candidate)->exists());
                $partnerCode = $candidate;
            }

            $application->update([
                'application_status'        => 'Approved',
                'kyc_status'                => 'Verified',
                'partner_code'              => $partnerCode,
                'partner_code_activated_at' => now(),
                'activated_by'              => Auth::id(),
                'admin_remarks'             => $remarks,
                'reviewed_by'               => Auth::id(),
                'reviewed_at'               => now(),
            ]);

            if ($partner) {
                $partner->update([
                    'partner_code'              => $partnerCode,
                    'status'                    => 'Approved',
                    'franchise_status'          => 'approved',
                    'kyc_status'                => 'Verified',
                    'partner_code_activated_at' => now(),
                    'activated_by'              => Auth::id(),
                ]);

                PartnerKyc::where('partner_id', $partner->id)->update([
                    'verification_status' => 'Verified',
                    'verified_by'         => Auth::id(),
                    'verified_at'         => now(),
                ]);
            }

            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'franchise_partner_approved',
                'description' => "Approved Franchise Application {$application->application_no} and activated Partner Code {$partnerCode}",
                'ip_address'  => request()->ip(),
                'user_agent'  => request()->userAgent(),
                'entity_type' => PartnerFranchiseApplication::class,
                'entity_id'   => $application->id,
            ]);
        });

        return back()->with('success', "Franchise Application {$application->application_no} approved and Partner Code activated.");
    }

    public function reject(int $id, Request $request)
    {
        $request->validate(['remarks' => 'required|string|max:1000']);
        $application = PartnerFranchiseApplication::with('partner')->findOrFail($id);

        $application->update([
            'application_status' => 'Rejected',
            'kyc_status'         => 'Rejected',
            'admin_remarks'      => $request->input('remarks'),
            'reviewed_by'        => Auth::id(),
            'reviewed_at'        => now(),
        ]);

        if ($application->partner) {
            $application->partner->update([
                'franchise_status' => 'rejected',
                'status'           => 'Rejected',
            ]);
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'franchise_partner_rejected',
            'description' => "Rejected Franchise Application {$application->application_no}: {$request->input('remarks')}",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'entity_type' => PartnerFranchiseApplication::class,
            'entity_id'   => $application->id,
        ]);

        return back()->with('success', "Franchise Application {$application->application_no} marked as Rejected.");
    }

    public function requestCorrection(int $id, Request $request)
    {
        $request->validate(['remarks' => 'required|string|max:1000']);
        $application = PartnerFranchiseApplication::with('partner')->findOrFail($id);

        $application->update([
            'application_status' => 'Correction Required',
            'kyc_status'         => 'Correction Required',
            'admin_remarks'      => $request->input('remarks'),
            'reviewed_by'        => Auth::id(),
            'reviewed_at'        => now(),
        ]);

        if ($application->partner) {
            $application->partner->update([
                'franchise_status' => 'correction_required',
            ]);
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'franchise_correction_requested',
            'description' => "Requested correction on {$application->application_no}: {$request->input('remarks')}",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'entity_type' => PartnerFranchiseApplication::class,
            'entity_id'   => $application->id,
        ]);

        return back()->with('success', "Correction request sent for {$application->application_no}.");
    }

    public function payments(Request $request)
    {
        $query = PartnerFranchisePayment::with('franchiseApplication');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('razorpay_order_id', 'like', "%{$search}%")
                  ->orWhere('razorpay_payment_id', 'like', "%{$search}%")
                  ->orWhereHas('franchiseApplication', fn($aq) => $aq->where('application_no', 'like', "%{$search}%"));
            });
        }

        $payments = $query->latest('id')->paginate(25)->withQueryString();
        $totalPaid = (float) PartnerFranchisePayment::where('status', 'successful')->sum('total_amount');
        $totalRefunded = (float) PartnerFranchisePayment::where('refund_status', 'processed')->sum('refund_amount');

        return view('admin.franchise.payments', compact('payments', 'totalPaid', 'totalRefunded'));
    }

    public function refund(int $paymentId, Request $request)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $payment = PartnerFranchisePayment::with('franchiseApplication')->findOrFail($paymentId);

        $result = $this->razorpayService->initiateRefund($payment, Auth::id(), $request->input('reason'));
        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'franchise_fee_refunded',
            'description' => "Refunded Franchise Fee payment #{$payment->razorpay_payment_id} ({$payment->franchiseApplication?->application_no}): {$request->input('reason')}",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'entity_type' => PartnerFranchisePayment::class,
            'entity_id'   => $payment->id,
        ]);

        return back()->with('success', $result['message']);
    }

    public function settings()
    {
        $fee = $this->configService->getFeeBreakdown();
        $categories = implode("\n", $this->configService->getApplicantCategories());
        $agreementVersion = $this->configService->getAgreementVersion();
        $agreementContent = $this->configService->getAgreementTemplate();
        $locationsJson = json_encode($this->configService->getLocationTree(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $partnerCodePrefix = $this->configService->getPartnerCodePrefix();
        $razorpayKeyId = $this->configService->getRazorpayKeyId();
        $maskedKeySecret = $this->configService->maskSecret($this->configService->getRazorpayKeySecret());
        $maskedWebhookSecret = $this->configService->maskSecret($this->configService->getRazorpayWebhookSecret());
        $leegalityEnabled = $this->configService->isLeegalityEnabled();
        $leegalityBaseUrl = $this->configService->getLeegalityBaseUrl();
        $leegalityWorkflowId = $this->configService->getLeegalityWorkflowId();
        $maskedLeegalityAuthToken = $this->configService->maskSecret($this->configService->getLeegalityAuthToken());
        $maskedLeegalityWebhookSecret = $this->configService->maskSecret($this->configService->getLeegalityWebhookSecret());

        return view('admin.franchise.settings', compact(
            'fee', 'categories', 'agreementVersion', 'agreementContent',
            'locationsJson', 'partnerCodePrefix', 'razorpayKeyId',
            'maskedKeySecret', 'maskedWebhookSecret',
            'leegalityEnabled', 'leegalityBaseUrl', 'leegalityWorkflowId',
            'maskedLeegalityAuthToken', 'maskedLeegalityWebhookSecret'
        ));
    }

    public function saveSettings(Request $request)
    {
        $validated = $request->validate([
            'franchise_fee_base'             => 'required|numeric|min:0|max:1000000',
            'franchise_gst_rate'             => 'required|numeric|min:0|max:50',
            'franchise_agreement_version'    => 'required|string|max:20',
            'franchise_agreement_content'    => 'required|string|min:50',
            'franchise_applicant_categories' => 'required|string',
            'franchise_locations_json'       => 'nullable|string',
            'partner_code_prefix'            => 'required|string|max:10',
            'razorpay_key_id'                => 'nullable|string|max:120',
            'razorpay_key_secret'            => 'nullable|string|max:120',
            'razorpay_webhook_secret'        => 'nullable|string|max:120',
            'leegality_enabled'              => 'nullable|boolean',
            'leegality_base_url'             => 'nullable|url|max:255',
            'leegality_workflow_id'          => 'nullable|string|max:120',
            'leegality_auth_token'           => 'nullable|string|max:255',
            'leegality_webhook_secret'       => 'nullable|string|max:255',
        ]);

        if (!empty($validated['franchise_locations_json'])) {
            json_decode($validated['franchise_locations_json'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withInput()->withErrors(['franchise_locations_json' => 'Location JSON must be valid JSON.']);
            }
        }

        $categories = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['franchise_applicant_categories']))));
        if (empty($categories)) {
            return back()->withInput()->withErrors(['franchise_applicant_categories' => 'At least one applicant category is required.']);
        }

        $payload = [
            'franchise_fee_base'             => $validated['franchise_fee_base'],
            'franchise_gst_rate'             => $validated['franchise_gst_rate'],
            'franchise_agreement_version'    => $validated['franchise_agreement_version'],
            'franchise_agreement_content'    => $validated['franchise_agreement_content'],
            'franchise_applicant_categories' => implode("\n", $categories),
            'franchise_partner_code_prefix'  => strtoupper(trim($validated['partner_code_prefix'])),
            'razorpay_key_id'                => $validated['razorpay_key_id'] ?? '',
            'razorpay_key_secret'            => $validated['razorpay_key_secret'] ?? '',
            'razorpay_webhook_secret'        => $validated['razorpay_webhook_secret'] ?? '',
            'leegality_enabled'              => $request->boolean('leegality_enabled'),
            'leegality_base_url'             => $validated['leegality_base_url'] ?? '',
            'leegality_workflow_id'          => $validated['leegality_workflow_id'] ?? '',
            'leegality_auth_token'           => $validated['leegality_auth_token'] ?? '',
            'leegality_webhook_secret'       => $validated['leegality_webhook_secret'] ?? '',
        ];
        if ($request->has('franchise_locations_json')) {
            $payload['franchise_locations_json'] = $validated['franchise_locations_json'] ?? '';
        }

        $this->configService->saveSettings($payload);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'franchise_settings_updated',
            'description' => 'Updated Partner Franchise configuration, fee/GST, agreement template, and Razorpay settings',
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);

        return back()->with('success', 'Partner Franchise Settings saved successfully.');
    }
}
