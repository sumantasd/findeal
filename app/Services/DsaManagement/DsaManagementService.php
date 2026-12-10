<?php

namespace App\Services\DsaManagement;

use App\Models\Partner;
use App\Models\PartnerKyc;
use App\Models\LoanApplication;
use App\Models\Commission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DsaManagementService
{
    /**
     * Get Active Approved DSA Partners directory with performance aggregates.
     */
    public function getActiveDsaData(Request $request): array
    {
        $query = Partner::with(['user', 'kyc', 'leads', 'applications', 'commissions'])
            ->where('status', 'Approved');

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhere('pan_number', 'LIKE', "%{$s}%")
                  ->orWhere('gst_number', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        // KYC Status Filter
        if ($request->filled('kyc_status')) {
            $kycStatus = $request->kyc_status;
            $query->whereHas('kyc', fn($kq) => $kq->where('verification_status', $kycStatus));
        }

        // Business Type Filter
        if ($request->filled('business_type')) {
            $query->where('business_type', $request->business_type);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Summary KPI Metrics
        $totalActive = Partner::where('status', 'Approved')->count();
        $totalDisbursed = LoanApplication::whereNotNull('partner_id')->where('status', 'Disbursed')->sum('disbursed_amount');
        $totalCommissions = Commission::sum('gross_commission');
        $kycVerifiedCount = Partner::where('status', 'Approved')
            ->whereHas('kyc', fn($q) => $q->where('verification_status', 'verified'))
            ->count();

        // Check for CSV Export
        if ($request->query('export') === 'csv') {
            return [
                'exportResponse' => $this->exportDsaCsv($query->latest()->get(), 'active_dsa_partners')
            ];
        }

        $activeAgents = $query->latest()->paginate(15)->withQueryString();

        return [
            'activeAgents' => $activeAgents,
            'totalActive' => $totalActive,
            'totalDisbursed' => $totalDisbursed,
            'totalCommissions' => $totalCommissions,
            'kycVerifiedCount' => $kycVerifiedCount,
            'searchQuery' => $request->query('search', ''),
            'selectedKyc' => $request->query('kyc_status', ''),
            'selectedBusinessType' => $request->query('business_type', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Agent Registrations Directory (Lifecycle tracking).
     */
    public function getRegistrationsData(Request $request): array
    {
        $query = Partner::with(['user', 'kyc', 'applications']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhere('pan_number', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Summary KPI Metrics
        $totalRegistrations = Partner::count();
        $pendingRegistrations = Partner::where('status', 'Pending')->count();
        $approvedRegistrations = Partner::where('status', 'Approved')->count();
        $suspendedRegistrations = Partner::where('status', 'Suspended')->count();

        $registrations = $query->latest()->paginate(15)->withQueryString();

        return [
            'registrations' => $registrations,
            'totalRegistrations' => $totalRegistrations,
            'pendingRegistrations' => $pendingRegistrations,
            'approvedRegistrations' => $approvedRegistrations,
            'suspendedRegistrations' => $suspendedRegistrations,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', 'all'),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get KYC Verification Audit Queue.
     */
    public function getKycData(Request $request): array
    {
        $query = PartnerKyc::with(['partner.user', 'verifier']);

        // Search Filter (safely querying through partner relation)
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->whereHas('partner', function ($pq) use ($s) {
                $pq->where('partner_code', 'LIKE', "%{$s}%")
                   ->orWhere('company_name', 'LIKE', "%{$s}%")
                   ->orWhere('pan_number', 'LIKE', "%{$s}%")
                   ->orWhereHas('user', function ($qu) use ($s) {
                       $qu->where('name', 'LIKE', "%{$s}%")
                          ->orWhere('email', 'LIKE', "%{$s}%")
                          ->orWhere('phone', 'LIKE', "%{$s}%");
                   });
            });
        }

        // Verification Status Filter
        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Summary KPI Metrics
        $totalKyc = PartnerKyc::count();
        $pendingKyc = PartnerKyc::where('verification_status', 'pending')->count();
        $verifiedKyc = PartnerKyc::where('verification_status', 'verified')->count();
        $rejectedKyc = PartnerKyc::where('verification_status', 'rejected')->count();

        $kycRecords = $query->latest()->paginate(15)->withQueryString();

        return [
            'kycRecords' => $kycRecords,
            'totalKyc' => $totalKyc,
            'pendingKyc' => $pendingKyc,
            'verifiedKyc' => $verifiedKyc,
            'rejectedKyc' => $rejectedKyc,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Agent Verification Readiness Checklist Queue.
     */
    public function getVerificationQueueData(Request $request): array
    {
        $query = Partner::with(['user', 'kyc', 'applications']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        $allPartners = $query->latest()->paginate(15)->withQueryString();

        // Compute verification checklist items for each partner
        $allPartners->getCollection()->transform(function ($partner) {
            $hasName = !empty($partner->user?->name);
            $hasEmail = !empty($partner->user?->email);
            $hasPhone = !empty($partner->user?->phone);
            $hasAddress = !empty($partner->company_name) || !empty($partner->business_type);
            $isKycVerified = $partner->kyc && $partner->kyc->verification_status === 'verified';
            $hasBank = !empty($partner->bank_name) && !empty($partner->account_number) && !empty($partner->ifsc_code);
            $hasPan = !empty($partner->pan_number);

            $checksPassed = 0;
            if ($hasName) $checksPassed++;
            if ($hasEmail) $checksPassed++;
            if ($hasPhone) $checksPassed++;
            if ($hasAddress) $checksPassed++;
            if ($isKycVerified) $checksPassed++;
            if ($hasBank) $checksPassed++;
            if ($hasPan) $checksPassed++;

            $partner->checklist = [
                'personal_verified' => $hasName && $hasEmail,
                'mobile_verified' => $hasPhone,
                'address_verified' => $hasAddress,
                'kyc_verified' => $isKycVerified,
                'bank_verified' => $hasBank,
                'pan_verified' => $hasPan,
                'checks_passed' => $checksPassed,
                'total_checks' => 7,
                'is_ready' => ($checksPassed >= 6 && $isKycVerified && $hasBank),
            ];

            return $partner;
        });

        // KPI Metrics
        $totalInQueue = Partner::count();
        $pendingVerificationCount = Partner::where('status', 'Pending')->count();
        $approvedCount = Partner::where('status', 'Approved')->count();
        $kycPendingCount = PartnerKyc::where('verification_status', 'pending')->count();

        return [
            'partners' => $allPartners,
            'totalInQueue' => $totalInQueue,
            'pendingVerificationCount' => $pendingVerificationCount,
            'approvedCount' => $approvedCount,
            'kycPendingCount' => $kycPendingCount,
            'searchQuery' => $request->query('search', ''),
        ];
    }

    /**
     * Get Suspended Agents directory.
     */
    public function getSuspendedDsaData(Request $request): array
    {
        $query = Partner::with(['user', 'kyc', 'applications', 'commissions'])
            ->where('status', 'Suspended');

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('updated_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('updated_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        $totalSuspended = Partner::where('status', 'Suspended')->count();
        $totalActive = Partner::where('status', 'Approved')->count();

        $suspendedAgents = $query->latest()->paginate(15)->withQueryString();

        return [
            'suspendedAgents' => $suspendedAgents,
            'totalSuspended' => $totalSuspended,
            'totalActive' => $totalActive,
            'searchQuery' => $request->query('search', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Export DSA Partners list to CSV Stream.
     */
    public function exportDsaCsv($partnersCollection, $prefix = 'dsa_partners'): StreamedResponse
    {
        $filename = "findeal_{$prefix}_" . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($partnersCollection) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Partner ID', 'Partner Code', 'Name', 'Email', 'Mobile', 'Company / Firm', 'Business Type', 'PAN Number', 'GST Number', 'Bank Name', 'Account Number', 'IFSC Code', 'Total Earnings (₹)', 'KYC Status', 'Account Status', 'Registration Date']);

            foreach ($partnersCollection as $p) {
                fputcsv($handle, [
                    '#DSA-' . $p->id,
                    $p->partner_code,
                    $p->user->name ?? 'N/A',
                    $p->user->email ?? 'N/A',
                    $p->user->phone ?? 'N/A',
                    $p->company_name ?: 'Individual',
                    $p->business_type ?: 'Individual',
                    $p->pan_number ?: 'N/A',
                    $p->gst_number ?: 'N/A',
                    $p->bank_name ?: 'N/A',
                    $p->account_number ? '••••' . substr($p->account_number, -4) : 'N/A',
                    $p->ifsc_code ?: 'N/A',
                    number_format($p->total_earnings ?? 0, 2),
                    ucfirst($p->kyc?->verification_status ?? 'Pending'),
                    $p->status,
                    $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}

