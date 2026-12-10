<?php

namespace App\Services\Reports;

use App\Models\LoanApplication;
use App\Models\Disbursement;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\Partner;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\Department;
use App\Models\FollowUp;
use App\Models\Lender;
use App\Models\LoanProduct;
use App\Models\DataExport;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ReportingService
{
    /**
     * Build financial reporting ledger aggregations.
     */
    public function getFinancialReport(array $filters = []): array
    {
        $appQuery = LoanApplication::query();
        $disbQuery = Disbursement::query();
        $commQuery = Commission::query();
        $payoutQuery = Payout::query();

        // Apply date filtering
        $this->applyDateFilter($appQuery, $filters, 'loan_applications.created_at');
        $this->applyDateFilter($disbQuery, $filters, 'disbursements.disbursement_date');
        $this->applyDateFilter($commQuery, $filters, 'commissions.created_at');
        $this->applyDateFilter($payoutQuery, $filters, 'payouts.created_at');

        // Apply lender filter
        if (!empty($filters['lender_id'])) {
            $appQuery->where('lender_id', $filters['lender_id']);
            $commQuery->where('lender_id', $filters['lender_id']);
            $disbQuery->whereHas('application', fn($q) => $q->where('lender_id', $filters['lender_id']));
        }

        // Apply product filter
        if (!empty($filters['product_id'])) {
            $appQuery->where('product_id', $filters['product_id']);
            $commQuery->where('product_id', $filters['product_id']);
            $disbQuery->whereHas('application', fn($q) => $q->where('product_id', $filters['product_id']));
        }

        // Apply partner filter
        if (!empty($filters['partner_id'])) {
            $appQuery->where('partner_id', $filters['partner_id']);
            $commQuery->where('partner_id', $filters['partner_id']);
            $payoutQuery->where('partner_id', $filters['partner_id']);
        }

        // 1. Loan Volume Aggregations
        $sanctionedAmount = (clone $appQuery)->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount');
        
        // Actual disbursed amount across all tranches
        $actualDisbursedAmount = (clone $disbQuery)->where('status', 'Completed')->sum('disbursed_amount');
        if ($actualDisbursedAmount == 0) {
            $actualDisbursedAmount = (clone $appQuery)->where('status', 'Disbursed')->sum('disbursed_amount');
        }

        // Verified disbursed amount (STRICT: only verified tranches count)
        $verifiedDisbursedAmount = (clone $disbQuery)->where('status', 'Completed')
            ->whereNotNull('verified_at')
            ->sum('disbursed_amount');

        $pendingDisbursementAmount = max(0, $sanctionedAmount - $verifiedDisbursedAmount);

        // 2. Commission Metrics (strictly from Commission ledger snapshots)
        $grossCommission = (clone $commQuery)->sum('gross_commission');
        $tdsDeducted = (clone $commQuery)->sum('tds_amount');
        $netPayable = (clone $commQuery)->sum('net_payable');
        $commissionApproved = (clone $commQuery)->where('status', 'Approved')->sum('gross_commission');
        $commissionPendingApproval = (clone $commQuery)->where('status', 'Pending Approval')->sum('gross_commission');
        $commissionPaid = (clone $commQuery)->sum('paid_amount');

        // 3. Payout Settlement Metrics
        $payoutPending = (clone $payoutQuery)->where('status', 'Pending')->sum('amount');
        $payoutCompleted = (clone $payoutQuery)->where('status', 'Completed')->sum('amount');

        // 4. Lender-wise breakdown
        $lenderBreakdown = Lender::withCount('applications')
            ->get()
            ->map(function ($lender) {
                $sanctioned = LoanApplication::where('lender_id', $lender->id)->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount');
                $verifiedDisbursed = Disbursement::whereHas('application', fn($q) => $q->where('lender_id', $lender->id))
                    ->where('status', 'Completed')
                    ->whereNotNull('verified_at')
                    ->sum('disbursed_amount');
                $commEarned = Commission::where('lender_id', $lender->id)->sum('gross_commission');

                return [
                    'lender_name' => $lender->name,
                    'applications_count' => $lender->applications_count,
                    'sanctioned_amount' => $sanctioned,
                    'verified_disbursed_amount' => $verifiedDisbursed,
                    'commission_earned' => $commEarned,
                ];
            });

        // 5. Product-wise breakdown
        $productBreakdown = LoanProduct::withCount('applications')
            ->get()
            ->map(function ($prod) {
                $sanctioned = LoanApplication::where('product_id', $prod->id)->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount');
                $commEarned = Commission::where('product_id', $prod->id)->sum('gross_commission');

                return [
                    'product_name' => $prod->name,
                    'category' => $prod->category?->name ?? 'General',
                    'applications_count' => $prod->applications_count,
                    'sanctioned_amount' => $sanctioned,
                    'commission_earned' => $commEarned,
                ];
            });

        // 6. Period Comparisons (Today, This Week, This Month, All Time)
        $periods = [
            'today' => [
                'sanctioned' => LoanApplication::whereDate('created_at', Carbon::today())->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount'),
                'disbursed' => Disbursement::whereDate('disbursement_date', Carbon::today())->where('status', 'Completed')->whereNotNull('verified_at')->sum('disbursed_amount'),
                'commission' => Commission::whereDate('created_at', Carbon::today())->sum('gross_commission'),
            ],
            'this_week' => [
                'sanctioned' => LoanApplication::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount'),
                'disbursed' => Disbursement::whereBetween('disbursement_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('status', 'Completed')->whereNotNull('verified_at')->sum('disbursed_amount'),
                'commission' => Commission::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('gross_commission'),
            ],
            'this_month' => [
                'sanctioned' => LoanApplication::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount'),
                'disbursed' => Disbursement::whereMonth('disbursement_date', Carbon::now()->month)->whereYear('disbursement_date', Carbon::now()->year)->where('status', 'Completed')->whereNotNull('verified_at')->sum('disbursed_amount'),
                'commission' => Commission::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('gross_commission'),
            ],
        ];

        return [
            'metrics' => [
                'sanctioned_amount' => (float)$sanctionedAmount,
                'actual_disbursed_amount' => (float)$actualDisbursedAmount,
                'verified_disbursed_amount' => (float)$verifiedDisbursedAmount,
                'pending_disbursement_amount' => (float)$pendingDisbursementAmount,
                'gross_commission' => (float)$grossCommission,
                'tds_deducted' => (float)$tdsDeducted,
                'net_payable' => (float)$netPayable,
                'commission_approved' => (float)$commissionApproved,
                'commission_pending_approval' => (float)$commissionPendingApproval,
                'commission_paid' => (float)$commissionPaid,
                'payout_pending' => (float)$payoutPending,
                'payout_completed' => (float)$payoutCompleted,
            ],
            'lender_breakdown' => $lenderBreakdown,
            'product_breakdown' => $productBreakdown,
            'periods' => $periods,
        ];
    }

    /**
     * Build comprehensive Loan Portfolio Analytics.
     */
    public function getLoanAnalytics(array $filters = []): array
    {
        $query = LoanApplication::with(['customer.user', 'product', 'lender', 'partner.user']);
        $this->applyDateFilter($query, $filters);

        if (!empty($filters['lender_id'])) {
            $query->where('lender_id', $filters['lender_id']);
        }
        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }
        if (!empty($filters['partner_id'])) {
            $query->where('partner_id', $filters['partner_id']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $allApps = (clone $query)->get();

        $totalCount = $allApps->count();
        $draftCount = $allApps->where('status', 'Draft')->count();
        $submittedCount = $allApps->where('status', 'Submitted')->count();
        $underReviewCount = $allApps->where('status', 'Under Review')->count();
        $approvedCount = $allApps->where('status', 'Approved')->count();
        $sanctionedCount = $allApps->where('status', 'Sanctioned')->count();
        $disbursedCount = $allApps->where('status', 'Disbursed')->count();
        $rejectedCount = $allApps->where('status', 'Rejected')->count();

        // Disbursal tranches stats
        $pendingDisbursements = Disbursement::where('status', 'Pending')->count();
        $completedDisbursements = Disbursement::where('status', 'Completed')->count();

        // Conversion rate: Disbursed / (Total Submitted)
        $eligibleForConversion = $totalCount - $draftCount;
        $conversionRate = ($eligibleForConversion > 0) ? round(($disbursedCount / $eligibleForConversion) * 100, 1) : 0.0;

        // Ticket size slabs
        $slabs = [
            'under_5l' => $allApps->where('requested_amount', '<', 500000)->count(),
            '5l_to_15l' => $allApps->whereBetween('requested_amount', [500000, 1500000])->count(),
            '15l_to_50l' => $allApps->whereBetween('requested_amount', [1500001, 5000000])->count(),
            'above_50l' => $allApps->where('requested_amount', '>', 5000000)->count(),
        ];

        // Total volumes
        $sanctionedVolume = $allApps->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount');
        $disbursedVolume = $allApps->where('status', 'Disbursed')->sum('disbursed_amount');

        // Product-wise distribution
        $productStats = LoanProduct::withCount('applications')->get()->map(function ($p) {
            $apps = LoanApplication::where('product_id', $p->id);
            return [
                'name' => $p->name,
                'count' => $p->applications_count,
                'volume' => $apps->sum('requested_amount'),
                'disbursed' => $apps->where('status', 'Disbursed')->sum('disbursed_amount'),
            ];
        });

        // Lender-wise distribution
        $lenderStats = Lender::withCount('applications')->get()->map(function ($l) {
            $apps = LoanApplication::where('lender_id', $l->id);
            return [
                'name' => $l->name,
                'count' => $l->applications_count,
                'sanctioned' => $apps->whereIn('status', ['Sanctioned', 'Disbursed'])->sum('sanctioned_amount'),
                'disbursed' => $apps->where('status', 'Disbursed')->sum('disbursed_amount'),
            ];
        });

        // Monthly application trend (last 6 months)
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = LoanApplication::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $disbAmt = Disbursement::whereMonth('disbursement_date', $month->month)
                ->whereYear('disbursement_date', $month->year)
                ->where('status', 'Completed')
                ->whereNotNull('verified_at')
                ->sum('disbursed_amount');

            $monthlyTrend[] = [
                'month' => $month->format('M Y'),
                'count' => $count,
                'disbursed_amount' => (float)$disbAmt,
            ];
        }

        return [
            'counts' => [
                'total' => $totalCount,
                'draft' => $draftCount,
                'submitted' => $submittedCount,
                'under_review' => $underReviewCount,
                'approved' => $approvedCount,
                'sanctioned' => $sanctionedCount,
                'disbursed' => $disbursedCount,
                'rejected' => $rejectedCount,
                'pending_disbursements' => $pendingDisbursements,
                'completed_disbursements' => $completedDisbursements,
            ],
            'rates' => [
                'conversion_rate' => $conversionRate,
            ],
            'volumes' => [
                'sanctioned_volume' => (float)$sanctionedVolume,
                'disbursed_volume' => (float)$disbursedVolume,
            ],
            'slabs' => $slabs,
            'product_stats' => $productStats,
            'lender_stats' => $lenderStats,
            'monthly_trend' => $monthlyTrend,
        ];
    }

    /**
     * Build Agent / DSA Performance Leaderboard & Metrics.
     */
    public function getAgentPerformance(array $filters = []): array
    {
        $query = Partner::with(['user', 'applications', 'commissions']);

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('partner_code', 'LIKE', "%{$s}%")
                  ->orWhere('agency_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $partners = $query->get();

        $totalAgents = $partners->count();
        $activeAgents = $partners->where('status', 'Approved')->count();
        $inactiveAgents = $partners->where('status', 'Suspended')->count();
        $newAgents = $partners->filter(fn($p) => $p->created_at >= Carbon::now()->startOfMonth())->count();

        $agentRows = [];
        $totalCommissionEarnedAll = 0;
        $totalCommissionPaidAll = 0;

        foreach ($partners as $p) {
            $apps = $p->applications;
            $appCount = $apps->count();
            $approvedCount = $apps->where('status', 'Approved')->count();
            $sanctionedCount = $apps->where('status', 'Sanctioned')->count();
            $disbursedCount = $apps->where('status', 'Disbursed')->count();

            // Verified disbursement volume for this partner
            $verifiedDisbursed = Disbursement::whereHas('application', fn($q) => $q->where('partner_id', $p->id))
                ->where('status', 'Completed')
                ->whereNotNull('verified_at')
                ->sum('disbursed_amount');

            $convRate = ($appCount > 0) ? round(($disbursedCount / $appCount) * 100, 1) : 0.0;

            // Commission figures strictly from Commission snapshots
            $commEarned = Commission::where('partner_id', $p->id)->sum('partner_commission');
            $commApproved = Commission::where('partner_id', $p->id)->where('status', 'Approved')->sum('partner_commission');
            $commPaid = Commission::where('partner_id', $p->id)->sum('paid_amount');
            $commPending = max(0, $commEarned - $commPaid);

            $totalCommissionEarnedAll += $commEarned;
            $totalCommissionPaidAll += $commPaid;

            $agentRows[] = [
                'partner' => $p,
                'applications_count' => $appCount,
                'approved_count' => $approvedCount,
                'sanctioned_count' => $sanctionedCount,
                'disbursed_count' => $disbursedCount,
                'verified_disbursed_amount' => (float)$verifiedDisbursed,
                'conversion_rate' => $convRate,
                'commission_earned' => (float)$commEarned,
                'commission_approved' => (float)$commApproved,
                'commission_paid' => (float)$commPaid,
                'commission_pending' => (float)$commPending,
            ];
        }

        // Sort by verified volume descending
        usort($agentRows, fn($a, $b) => $b['verified_disbursed_amount'] <=> $a['verified_disbursed_amount']);

        return [
            'summary' => [
                'total_agents' => $totalAgents,
                'active_agents' => $activeAgents,
                'inactive_agents' => $inactiveAgents,
                'new_agents' => $newAgents,
                'total_commission_earned' => $totalCommissionEarnedAll,
                'total_commission_paid' => $totalCommissionPaidAll,
            ],
            'agents' => $agentRows,
        ];
    }

    /**
     * Build Staff Productivity Analytics.
     */
    public function getStaffProductivity(array $filters = []): array
    {
        $query = Employee::with(['user', 'departmentRel', 'subordinates'])->where('status', 'active');

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        $staff = $query->get();

        $rows = [];
        $totalCompletedAll = 0;
        $totalPendingAll = 0;
        $totalOverdueAll = 0;

        foreach ($staff as $emp) {
            $userId = $emp->user_id;

            $assigned = FollowUp::where('user_id', $userId)->count();
            $completed = FollowUp::where('user_id', $userId)->where('status', 'Completed')->count();
            $pending = FollowUp::where('user_id', $userId)->where('status', 'Pending')->count();
            $overdue = FollowUp::where('user_id', $userId)->where('status', 'Pending')
                ->where('follow_up_date', '<', now()->toDateString())->count();

            $completionRate = ($assigned > 0) ? round(($completed / $assigned) * 100, 1) : 0.0;

            // Turnaround time: average hours between created_at and updated_at for completed follow ups
            $completedTasks = FollowUp::where('user_id', $userId)->where('status', 'Completed')->get();
            $avgHours = 0;
            if ($completedTasks->count() > 0) {
                $totalHours = $completedTasks->reduce(function ($carry, $item) {
                    return $carry + $item->created_at->diffInHours($item->updated_at);
                }, 0);
                $avgHours = round($totalHours / $completedTasks->count(), 1);
            }

            $disbursedApps = LoanApplication::where('employee_id', $emp->id)->where('status', 'Disbursed')->count();
            $disbursedAmt = LoanApplication::where('employee_id', $emp->id)->where('status', 'Disbursed')->sum('disbursed_amount');

            $totalCompletedAll += $completed;
            $totalPendingAll += $pending;
            $totalOverdueAll += $overdue;

            $rows[] = [
                'employee' => $emp,
                'assigned_tasks' => $assigned,
                'completed_tasks' => $completed,
                'pending_tasks' => $pending,
                'overdue_tasks' => $overdue,
                'completion_rate' => $completionRate,
                'avg_turnaround_hours' => $avgHours,
                'disbursed_count' => $disbursedApps,
                'disbursed_amount' => (float)$disbursedAmt,
                'performance_rating' => $emp->performance_rating ?? 4.0,
            ];
        }

        return [
            'summary' => [
                'total_staff' => count($staff),
                'total_completed' => $totalCompletedAll,
                'total_pending' => $totalPendingAll,
                'total_overdue' => $totalOverdueAll,
            ],
            'staff' => $rows,
        ];
    }

    /**
     * Generate secure CSV export for authorized categories.
     */
    public function generateExport(string $category, array $filters, int $userId): array
    {
        $cleanCategory = strtolower(trim($category));
        $filename = "findeal_{$cleanCategory}_export_" . date('Ymd_His') . ".csv";
        $storageDir = storage_path('app/exports');
        if (!file_exists($storageDir)) {
            mkdir($storageDir, 0755, true);
        }
        $fullPath = $storageDir . '/' . $filename;

        $handle = fopen($fullPath, 'w');
        fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel compatibility

        $formatDt = function ($dt, bool $withTime = true): string {
            if (!$dt) return '';
            if ($dt instanceof \DateTimeInterface) {
                return $dt->format($withTime ? 'Y-m-d H:i:s' : 'Y-m-d');
            }
            $str = (string)$dt;
            return $withTime ? $str : substr($str, 0, 10);
        };

        $rowCount = 0;

        switch ($cleanCategory) {
            case 'employees':
                fputcsv($handle, ['Employee Code', 'Full Name', 'Email', 'Phone', 'Department', 'Designation', 'Employment Type', 'Status', 'Joining Date', 'Monthly Capacity Tasks']);
                $records = Employee::with(['user', 'departmentRel'])->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->employee_code,
                        $r->user?->name ?? 'N/A',
                        $r->user?->email ?? 'N/A',
                        $r->user?->phone ?? 'N/A',
                        $r->department,
                        $r->designation,
                        $r->employment_type,
                        $r->status,
                        $formatDt($r->joining_date, false),
                        $r->monthly_capacity_tasks,
                    ]);
                    $rowCount++;
                }
                break;

            case 'departments':
                fputcsv($handle, ['Department Code', 'Department Name', 'Description', 'Head of Department', 'Status', 'Headcount']);
                $records = Department::with(['head.user'])->withCount('employees')->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->code,
                        $r->name,
                        $r->description,
                        $r->head?->user?->name ?? 'Unassigned',
                        $r->status,
                        $r->employees_count,
                    ]);
                    $rowCount++;
                }
                break;

            case 'partners':
                fputcsv($handle, ['Partner Code', 'Firm Name', 'Partner Name', 'Email', 'Phone', 'PAN', 'Status', 'Total Earnings (₹)']);
                $records = Partner::with('user')->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->partner_code,
                        $r->agency_name ?? 'Individual Partner',
                        $r->user?->name ?? 'N/A',
                        $r->user?->email ?? 'N/A',
                        $r->user?->phone ?? 'N/A',
                        $r->pan_number ?? '',
                        $r->status,
                        number_format($r->total_earnings, 2, '.', ''),
                    ]);
                    $rowCount++;
                }
                break;

            case 'customers':
                fputcsv($handle, ['Customer ID', 'Full Name', 'Email', 'Phone', 'PAN', 'Aadhar', 'Employment Type', 'Monthly Income (₹)']);
                $records = Customer::with('user')->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->id,
                        $r->user?->name ?? 'N/A',
                        $r->user?->email ?? 'N/A',
                        $r->user?->phone ?? 'N/A',
                        $r->pan ?? '',
                        $r->aadhar ?? '',
                        $r->employment_type ?? '',
                        number_format($r->monthly_income ?? 0, 2, '.', ''),
                    ]);
                    $rowCount++;
                }
                break;

            case 'applications':
                fputcsv($handle, ['Application No', 'Customer Name', 'Product', 'Lender', 'FINDEAL Partner', 'Requested Amount (₹)', 'Sanctioned Amount (₹)', 'Disbursed Amount (₹)', 'Status', 'Application Date']);
                $records = LoanApplication::with(['customer.user', 'product', 'lender', 'partner.user'])->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->application_no,
                        $r->customer?->user?->name ?? 'N/A',
                        $r->product?->name ?? 'N/A',
                        $r->lender?->name ?? 'Unassigned',
                        $r->partner?->user?->name ?? 'Direct',
                        number_format($r->requested_amount, 2, '.', ''),
                        number_format($r->sanctioned_amount ?? 0, 2, '.', ''),
                        number_format($r->disbursed_amount ?? 0, 2, '.', ''),
                        $r->status,
                        $formatDt($r->created_at),
                    ]);
                    $rowCount++;
                }
                break;

            case 'disbursements':
                fputcsv($handle, ['Disbursement ID', 'Application No', 'Tranche No', 'Disbursed Amount (₹)', 'Bank Reference / UTR', 'Status', 'Is Verified', 'Verified At', 'Disbursed Date']);
                $records = Disbursement::with('application')->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->id,
                        $r->application?->application_no ?? 'N/A',
                        $r->tranche_no ?? 1,
                        number_format($r->disbursed_amount, 2, '.', ''),
                        $r->reference_no ?? '',
                        $r->status,
                        $r->is_verified ? 'Yes' : 'No',
                        $formatDt($r->verified_at),
                        $formatDt($r->disbursement_date, false),
                    ]);
                    $rowCount++;
                }
                break;

            case 'commissions':
                fputcsv($handle, ['Commission ID', 'Application No', 'FINDEAL Partner', 'Lender', 'Disbursed Amount (₹)', 'Rate %', 'Gross Commission (₹)', 'TDS Rate %', 'TDS Amount (₹)', 'Net Payable (₹)', 'Paid Amount (₹)', 'Status']);
                $records = Commission::with(['application', 'partner.user', 'lender'])->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->id,
                        $r->application?->application_no ?? 'N/A',
                        $r->partner?->user?->name ?? 'N/A',
                        $r->lender?->name ?? 'N/A',
                        number_format($r->disbursed_amount, 2, '.', ''),
                        number_format($r->applied_rate_percentage ?? 0, 2, '.', '') . '%',
                        number_format($r->gross_commission, 2, '.', ''),
                        number_format($r->tds_rate_percentage ?? 5.0, 2, '.', '') . '%',
                        number_format($r->tds_amount, 2, '.', ''),
                        number_format($r->net_payable ?? 0, 2, '.', ''),
                        number_format($r->paid_amount, 2, '.', ''),
                        $r->status,
                    ]);
                    $rowCount++;
                }
                break;

            case 'payouts':
                fputcsv($handle, ['Payout ID', 'Voucher / Payout No', 'FINDEAL Partner', 'Amount (₹)', 'TDS Deducted (₹)', 'Net Amount (₹)', 'Bank Reference / UTR', 'Payment Mode', 'Status', 'Payout Date']);
                $records = Payout::with('partner.user')->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->id,
                        $r->payout_no ?? ('PAY-' . $r->id),
                        $r->partner?->user?->name ?? 'N/A',
                        number_format($r->amount ?? 0, 2, '.', ''),
                        number_format($r->tds_amount ?? 0, 2, '.', ''),
                        number_format($r->net_amount ?? $r->amount ?? 0, 2, '.', ''),
                        $r->reference_no ?? '',
                        $r->payment_mode ?? 'NEFT/RTGS',
                        $r->status,
                        $formatDt($r->payout_date ?? $r->created_at),
                    ]);
                    $rowCount++;
                }
                break;

            case 'tasks':
                fputcsv($handle, ['Task ID', 'Assigned Officer', 'Lead / Customer', 'Task Type', 'Status', 'Follow-up Date', 'Notes']);
                $records = FollowUp::with(['user', 'lead'])->get();
                foreach ($records as $r) {
                    fputcsv($handle, [
                        $r->id,
                        $r->user?->name ?? 'Unassigned',
                        $r->lead?->name ?? 'General',
                        $r->type ?? 'Follow Up',
                        $r->status,
                        $formatDt($r->follow_up_date, false),
                        $r->notes ?? '',
                    ]);
                    $rowCount++;
                }
                break;

            case 'financials':
            default:
                fputcsv($handle, ['Section', 'Metric Item', 'Amount / Value (₹)']);
                $fin = $this->getFinancialReport($filters);
                foreach ($fin['metrics'] as $key => $val) {
                    fputcsv($handle, ['Financial Ledger', ucwords(str_replace('_', ' ', $key)), number_format($val, 2, '.', '')]);
                    $rowCount++;
                }
                break;
        }

        fclose($handle);

        $fileSize = file_exists($fullPath) ? filesize($fullPath) : 0;

        // Record in DataExport ledger
        $export = DataExport::create([
            'user_id' => $userId,
            'category' => $cleanCategory,
            'format' => 'csv',
            'filters' => $filters,
            'filename' => $filename,
            'file_path' => 'exports/' . $filename,
            'row_count' => $rowCount,
            'file_size_bytes' => $fileSize,
            'status' => 'Completed',
        ]);

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'data_exported',
            'description' => "Exported {$rowCount} rows of {$cleanCategory} records to CSV ({$filename}).",
            'entity_type' => DataExport::class,
            'entity_id' => $export->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return [
            'export' => $export,
            'full_path' => $fullPath,
            'filename' => $filename,
        ];
    }

    /**
     * Helper to apply common date filters.
     */
    protected function applyDateFilter($query, array $filters, string $column = 'created_at')
    {
        if (!empty($filters['period'])) {
            switch ($filters['period']) {
                case 'today':
                    $query->whereDate($column, Carbon::today());
                    break;
                case 'yesterday':
                    $query->whereDate($column, Carbon::yesterday());
                    break;
                case 'this_week':
                    $query->whereBetween($column, [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereMonth($column, Carbon::now()->month)->whereYear($column, Carbon::now()->year);
                    break;
                case 'previous_month':
                    $prev = Carbon::now()->subMonth();
                    $query->whereMonth($column, $prev->month)->whereYear($column, $prev->year);
                    break;
            }
        }

        if (!empty($filters['from_date'])) {
            $query->whereDate($column, '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate($column, '<=', $filters['to_date']);
        }
    }
}
