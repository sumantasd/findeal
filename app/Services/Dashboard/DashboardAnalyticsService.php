<?php

namespace App\Services\Dashboard;

use App\Models\Customer;
use App\Models\LoanApplication;
use App\Models\Lead;
use App\Models\Partner;
use App\Models\PartnerKyc;
use App\Models\Employee;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\ActivityLog;
use App\Models\LoanProduct;
use App\Models\Lender;
use App\Models\ApplicationDocument;
use App\Models\SupportTicket;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DashboardAnalyticsService
{
    /**
     * Resolve Date Range and Previous Comparison Period.
     *
     * @return array [Carbon $startDate, Carbon $endDate, Carbon $prevStart, Carbon $prevEnd, string $period, string $periodLabel]
     */
    public function resolveDateRange(Request $request): array
    {
        $period = $request->query('period', '30days');
        $now = Carbon::now();

        switch ($period) {
            case 'today':
                $start = $now->copy()->startOfDay();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDay()->startOfDay();
                $prevEnd = $now->copy()->subDay()->endOfDay();
                $label = 'Today';
                break;

            case 'yesterday':
                $start = $now->copy()->subDay()->startOfDay();
                $end = $now->copy()->subDay()->endOfDay();
                $prevStart = $now->copy()->subDays(2)->startOfDay();
                $prevEnd = $now->copy()->subDays(2)->endOfDay();
                $label = 'Yesterday';
                break;

            case '7days':
            case 'last_7_days':
                $period = '7days';
                $start = $now->copy()->subDays(6)->startOfDay();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDays(13)->startOfDay();
                $prevEnd = $now->copy()->subDays(7)->endOfDay();
                $label = 'Last 7 Days';
                break;

            case 'this_month':
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfDay();
                $daysInPeriod = $start->diffInDays($end) + 1;
                $prevStart = $start->copy()->subMonth()->startOfMonth();
                $prevEnd = $prevStart->copy()->addDays($daysInPeriod - 1)->endOfDay();
                $label = 'This Month (' . $now->format('M Y') . ')';
                break;

            case 'last_month':
                $start = $now->copy()->subMonth()->startOfMonth();
                $end = $now->copy()->subMonth()->endOfMonth();
                $prevStart = $now->copy()->subMonths(2)->startOfMonth();
                $prevEnd = $now->copy()->subMonths(2)->endOfMonth();
                $label = 'Last Month (' . $start->format('M Y') . ')';
                break;

            case 'this_year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subYear()->startOfYear();
                $prevEnd = $now->copy()->subYear()->endOfYear();
                $label = 'This Year (' . $now->format('Y') . ')';
                break;

            case 'custom':
                $customStart = $request->query('start_date');
                $customEnd = $request->query('end_date');
                if ($customStart && $customEnd) {
                    try {
                        $start = Carbon::parse($customStart)->startOfDay();
                        $end = Carbon::parse($customEnd)->endOfDay();
                        if ($start->gt($end)) {
                            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                        }
                        $days = $start->diffInDays($end) + 1;
                        $prevStart = $start->copy()->subDays($days);
                        $prevEnd = $start->copy()->subSecond();
                        $label = $start->format('d M Y') . ' - ' . $end->format('d M Y');
                        break;
                    } catch (\Exception $e) {
                        // Fallback to default
                    }
                }
                // Fallthrough if invalid custom dates

            case '30days':
            case 'last_30_days':
            default:
                $period = '30days';
                $start = $now->copy()->subDays(29)->startOfDay();
                $end = $now->copy()->endOfDay();
                $prevStart = $now->copy()->subDays(59)->startOfDay();
                $prevEnd = $now->copy()->subDays(30)->endOfDay();
                $label = 'Last 30 Days';
                break;
        }

        return [$start, $end, $prevStart, $prevEnd, $period, $label];
    }

    /**
     * Compute safe percentage growth.
     */
    public function calculateGrowth(float|int $current, float|int $previous): array
    {
        if ($previous == 0) {
            $percentage = $current > 0 ? 100.0 : 0.0;
        } else {
            $percentage = round((($current - $previous) / $previous) * 100, 1);
        }

        $isPositive = $percentage >= 0;
        $sign = $isPositive ? '+' : '';

        return [
            'percentage' => abs($percentage),
            'signed' => $sign . $percentage . '%',
            'is_positive' => $isPositive,
            'is_neutral' => $percentage == 0,
        ];
    }

    /**
     * Aggregate all Overview Dashboard Data.
     */
    public function getOverviewData(Request $request): array
    {
        [$start, $end, $prevStart, $prevEnd, $period, $periodLabel] = $this->resolveDateRange($request);

        // Total Cumulative Counts (for reference)
        $totalCustomersCount = Customer::count();
        $totalApplicationsCount = LoanApplication::count();

        // 1. Total Customers in Period vs Previous
        $customersInPeriod = Customer::whereBetween('created_at', [$start, $end])->count();
        $customersPrevPeriod = Customer::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $customersGrowth = $this->calculateGrowth($customersInPeriod, $customersPrevPeriod);

        // 2. Loan Applications in Period vs Previous
        $appsInPeriod = LoanApplication::whereBetween('created_at', [$start, $end])->count();
        $appsPrevPeriod = LoanApplication::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $appsGrowth = $this->calculateGrowth($appsInPeriod, $appsPrevPeriod);

        // 3. Approved Loans in Period vs Previous
        $approvedInPeriod = LoanApplication::whereIn('status', ['Approved', 'Sanctioned', 'Disbursed'])
            ->whereBetween('created_at', [$start, $end])
            ->count();
        $approvedPrevPeriod = LoanApplication::whereIn('status', ['Approved', 'Sanctioned', 'Disbursed'])
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->count();
        $approvedGrowth = $this->calculateGrowth($approvedInPeriod, $approvedPrevPeriod);

        // 4. Disbursed Amount in Period vs Previous
        $disbursedInPeriod = (float) LoanApplication::where('status', 'Disbursed')
            ->whereBetween('created_at', [$start, $end])
            ->sum('disbursed_amount');
        $disbursedPrevPeriod = (float) LoanApplication::where('status', 'Disbursed')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->sum('disbursed_amount');
        $disbursedGrowth = $this->calculateGrowth($disbursedInPeriod, $disbursedPrevPeriod);

        // Cumulative Disbursed Total
        $totalDisbursedCumulative = (float) LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount');

        // 5. Commission (MTD or in period) vs Previous
        $commissionInPeriod = (float) Commission::whereBetween('created_at', [$start, $end])->sum('gross_commission');
        $commissionPrevPeriod = (float) Commission::whereBetween('created_at', [$prevStart, $prevEnd])->sum('gross_commission');
        $commissionGrowth = $this->calculateGrowth($commissionInPeriod, $commissionPrevPeriod);

        // Cumulative Commission Total
        $totalCommissionCumulative = (float) Commission::sum('gross_commission');

        // 6. Monthly Loan Applications & Disbursed Amount Trend for current year
        $targetYear = $start->year;
        $monthlyData = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Group applications by month
        $appsByMonth = LoanApplication::selectRaw('MONTH(created_at) as month, count(*) as count')
            ->whereYear('created_at', $targetYear)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Group disbursements by month
        $disbByMonth = LoanApplication::selectRaw('MONTH(created_at) as month, SUM(disbursed_amount) as total')
            ->where('status', 'Disbursed')
            ->whereYear('created_at', $targetYear)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $maxApps = max(array_values($appsByMonth) ?: [0]);
        if ($maxApps < 10) $maxApps = 10;
        $maxDisbCr = max(array_map(fn($v) => $v / 10000000, array_values($disbByMonth) ?: [0]));
        if ($maxDisbCr < 1) $maxDisbCr = 5;

        for ($m = 1; $m <= 12; $m++) {
            $count = $appsByMonth[$m] ?? 0;
            $disbAmount = (float) ($disbByMonth[$m] ?? 0);
            $disbCr = round($disbAmount / 10000000, 2);

            // Chart coordinate mappings (Height 220px: Y from 195 (bottom) to 35 (top))
            $barHeight = $maxApps > 0 ? round(($count / $maxApps) * 150) : 4;
            if ($barHeight < 4) $barHeight = 4;
            $barY = 195 - $barHeight;

            $pointY = $maxDisbCr > 0 ? round(195 - (($disbCr / $maxDisbCr) * 155)) : 195;
            if ($pointY < 25) $pointY = 25;
            if ($pointY > 195) $pointY = 195;

            $monthlyData[] = [
                'month_name' => $months[$m - 1],
                'month_num' => $m,
                'applications' => $count,
                'disbursed_cr' => $disbCr,
                'bar_height' => $barHeight,
                'bar_y' => $barY,
                'point_y' => $pointY,
            ];
        }

        // Build SVG Polyline points
        $svgPoints = [];
        $svgCircles = [];
        $xCoords = [50, 82, 114, 146, 178, 210, 242, 274, 306, 338, 370, 402];
        foreach ($monthlyData as $idx => $mRow) {
            $x = $xCoords[$idx] ?? (50 + $idx * 32);
            $y = $mRow['point_y'];
            $svgPoints[] = "{$x},{$y}";
            $svgCircles[] = ['x' => $x, 'y' => $y, 'cr' => $mRow['disbursed_cr']];
        }
        $polylineString = implode(' ', $svgPoints);

        // 7. Application Status Breakdown from Real Database
        $supportedStatuses = [
            'Submitted' => ['color' => '#3B82F6', 'bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'border' => 'border-sky-200'],
            'Under Review' => ['color' => '#6366F1', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200'],
            'Approved' => ['color' => '#10B981', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200'],
            'Sanctioned' => ['color' => '#059669', 'bg' => 'bg-teal-50', 'text' => 'text-teal-700', 'border' => 'border-teal-200'],
            'Disbursed' => ['color' => '#047857', 'bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'border' => 'border-emerald-300'],
            'Draft' => ['color' => '#F59E0B', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200'],
            'Rejected' => ['color' => '#EF4444', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200'],
        ];

        $statusCounts = LoanApplication::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $totalAppsForDonut = array_sum($statusCounts) ?: 1;
        $statusDonut = [];
        $circumference = 238.76; // 2 * pi * 38
        $currentOffset = 0;

        foreach ($supportedStatuses as $stName => $style) {
            $cnt = $statusCounts[$stName] ?? 0;
            $pct = round(($cnt / $totalAppsForDonut) * 100, 1);
            $strokeDash = round(($pct / 100) * $circumference, 1);

            $statusDonut[] = [
                'name' => $stName,
                'count' => $cnt,
                'percentage' => $pct,
                'color' => $style['color'],
                'bg' => $style['bg'],
                'text' => $style['text'],
                'border' => $style['border'],
                'stroke_dash' => "{$strokeDash} {$circumference}",
                'stroke_offset' => -$currentOffset,
            ];

            $currentOffset += $strokeDash;
        }

        // 8. Recent Loan Applications
        $recentApplications = LoanApplication::with(['customer.user', 'product', 'partner.user', 'lender'])
            ->latest()
            ->take(8)
            ->get();

        // 9. Recent Activities
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        // 10. Operational Pending Counts
        $unassignedLeads = Lead::whereNull('employee_id')->count();
        $pendingApps = LoanApplication::whereIn('status', ['Submitted', 'Under Review'])->count();
        $pendingKyc = PartnerKyc::where('verification_status', 'pending')->count();
        $pendingCommissions = Commission::where('status', 'Pending')->count();
        $pendingPayouts = Payout::where('status', 'Pending')->count();

        return [
            'period' => $period,
            'periodLabel' => $periodLabel,
            'startDate' => $start->toDateString(),
            'endDate' => $end->toDateString(),
            'totalCustomers' => $totalCustomersCount,
            'customersInPeriod' => $customersInPeriod,
            'customersGrowth' => $customersGrowth,
            'totalApplications' => $totalApplicationsCount,
            'appsInPeriod' => $appsInPeriod,
            'appsGrowth' => $appsGrowth,
            'approvedApps' => $approvedInPeriod,
            'approvedGrowth' => $approvedGrowth,
            'totalDisbursed' => $totalDisbursedCumulative,
            'disbursedInPeriod' => $disbursedInPeriod,
            'disbursedGrowth' => $disbursedGrowth,
            'totalCommission' => $totalCommissionCumulative,
            'commissionInPeriod' => $commissionInPeriod,
            'commissionGrowth' => $commissionGrowth,
            'monthlyData' => $monthlyData,
            'polylineString' => $polylineString,
            'svgCircles' => $svgCircles,
            'maxApps' => $maxApps,
            'maxDisbCr' => $maxDisbCr,
            'statusDonut' => $statusDonut,
            'totalAppsForDonut' => $totalApplicationsCount,
            'recentApplications' => $recentApplications,
            'recentActivities' => $recentActivities,
            'unassignedLeads' => $unassignedLeads,
            'pendingApps' => $pendingApps,
            'pendingKyc' => $pendingKyc,
            'pendingCommissions' => $pendingCommissions,
            'pendingPayouts' => $pendingPayouts,
        ];
    }

    /**
     * Aggregate Detailed KPIs & Metrics.
     */
    public function getDetailedKpis(Request $request): array
    {
        [$start, $end, $prevStart, $prevEnd, $period, $periodLabel] = $this->resolveDateRange($request);

        // 1. Customer Metrics
        $totalCustomers = Customer::count();
        $newCustomers = Customer::whereBetween('created_at', [$start, $end])->count();
        $prevCustomers = Customer::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $customerGrowth = $this->calculateGrowth($newCustomers, $prevCustomers);
        $activeCustomers = Customer::whereHas('applications')->count();
        $inactiveCustomers = max(0, $totalCustomers - $activeCustomers);

        // 2. Lead Metrics
        $totalLeads = Lead::count();
        $newLeads = Lead::where('status', 'New')->count();
        $inProgressLeads = Lead::where('status', 'In Progress')->count();
        $convertedLeads = Lead::where('status', 'Converted')->count();
        $lostLeads = Lead::where('status', 'Lost')->count();
        $conversionRate = $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0;
        
        $leadsBySource = Lead::selectRaw('COALESCE(source, "Website") as source_name, count(*) as count')
            ->groupBy('source_name')
            ->get();

        // 3. Application Metrics
        $totalApplications = LoanApplication::count();
        $submittedApps = LoanApplication::where('status', 'Submitted')->count();
        $reviewApps = LoanApplication::where('status', 'Under Review')->count();
        $disbursedApps = LoanApplication::where('status', 'Disbursed')->count();
        $rejectedApps = LoanApplication::where('status', 'Rejected')->count();
        $approvalRate = $totalApplications > 0 ? round(($disbursedApps / $totalApplications) * 100, 1) : 0;
        $rejectionRate = $totalApplications > 0 ? round(($rejectedApps / $totalApplications) * 100, 1) : 0;

        // 4. Financial Metrics
        $totalRequestedAmount = (float) LoanApplication::sum('requested_amount');
        $totalSanctionedAmount = (float) LoanApplication::sum('sanctioned_amount');
        $totalDisbursedAmount = (float) LoanApplication::sum('disbursed_amount');
        $totalGrossCommission = (float) Commission::sum('gross_commission');
        $pendingCommission = (float) Commission::where('status', 'Pending')->sum('gross_commission');
        $approvedCommission = (float) Commission::where('status', 'Approved')->sum('gross_commission');
        $totalPayout = (float) Payout::where('status', 'Paid')->sum('amount');
        $pendingPayout = (float) Payout::where('status', 'Pending')->sum('amount');

        // 5. DSA Performance Metrics
        $totalPartners = Partner::count();
        $activePartners = Partner::where('status', 'Active')->count();
        
        $topPartners = Partner::with('user')
            ->withCount('applications')
            ->withSum('applications as total_disbursed', 'disbursed_amount')
            ->orderByDesc('total_disbursed')
            ->take(5)
            ->get();

        // 6. Product & Lender Performance using direct DB joins
        $productStats = DB::table('loan_products')
            ->leftJoin('loan_applications', 'loan_products.id', '=', 'loan_applications.product_id')
            ->select(
                'loan_products.id', 
                'loan_products.name', 
                DB::raw('COUNT(loan_applications.id) as applications_count'), 
                DB::raw('COALESCE(SUM(loan_applications.requested_amount), 0) as total_volume')
            )
            ->whereNull('loan_products.deleted_at')
            ->groupBy('loan_products.id', 'loan_products.name')
            ->orderByDesc('applications_count')
            ->take(6)
            ->get();

        $lenderStats = DB::table('lenders')
            ->leftJoin('loan_applications', 'lenders.id', '=', 'loan_applications.lender_id')
            ->select(
                'lenders.id', 
                'lenders.name', 
                DB::raw('COUNT(loan_applications.id) as applications_count'), 
                DB::raw('COALESCE(SUM(CASE WHEN loan_applications.status = "Disbursed" THEN loan_applications.disbursed_amount ELSE 0 END), 0) as total_disbursed')
            )
            ->groupBy('lenders.id', 'lenders.name')
            ->orderByDesc('applications_count')
            ->take(6)
            ->get();

        return [
            'period' => $period,
            'periodLabel' => $periodLabel,
            'startDate' => $start->toDateString(),
            'endDate' => $end->toDateString(),
            'totalCustomers' => $totalCustomers,
            'newCustomers' => $newCustomers,
            'customerGrowth' => $customerGrowth,
            'activeCustomers' => $activeCustomers,
            'inactiveCustomers' => $inactiveCustomers,
            'totalLeads' => $totalLeads,
            'newLeads' => $newLeads,
            'inProgressLeads' => $inProgressLeads,
            'convertedLeads' => $convertedLeads,
            'lostLeads' => $lostLeads,
            'conversionRate' => $conversionRate,
            'leadsBySource' => $leadsBySource,
            'totalApplications' => $totalApplications,
            'submittedApps' => $submittedApps,
            'reviewApps' => $reviewApps,
            'disbursedApps' => $disbursedApps,
            'rejectedApps' => $rejectedApps,
            'approvalRate' => $approvalRate,
            'rejectionRate' => $rejectionRate,
            'totalRequestedAmount' => $totalRequestedAmount,
            'totalSanctionedAmount' => $totalSanctionedAmount,
            'totalDisbursedAmount' => $totalDisbursedAmount,
            'totalGrossCommission' => $totalGrossCommission,
            'pendingCommission' => $pendingCommission,
            'approvedCommission' => $approvedCommission,
            'totalPayout' => $totalPayout,
            'pendingPayout' => $pendingPayout,
            'totalPartners' => $totalPartners,
            'activePartners' => $activePartners,
            'topPartners' => $topPartners,
            'productStats' => $productStats,
            'lenderStats' => $lenderStats,
        ];
    }

    /**
     * Get Filtered & Paginated Activity Logs.
     */
    public function getActivities(Request $request): array
    {
        $query = ActivityLog::with('user');

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('description', 'LIKE', "%{$s}%")
                  ->orWhere('action', 'LIKE', "%{$s}%")
                  ->orWhere('ip_address', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'LIKE', "%{$s}%")
                        ->orWhere('email', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Action Type Filter
        if ($request->filled('action')) {
            $query->where('action', $request->query('action'));
        }

        // Module / Entity Type Filter
        if ($request->filled('module')) {
            $mod = $request->query('module');
            if ($mod === 'system') {
                $query->whereNull('entity_type');
            } else {
                $query->where('entity_type', 'LIKE', "%{$mod}%");
            }
        }

        // Actor Filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->query('user_id'));
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->query('date_from'))->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->query('date_to'))->endOfDay());
        }

        $activities = $query->latest()->paginate(20)->withQueryString();

        // Populate dropdown options from real database
        $distinctActions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $actors = DB::table('activity_logs')
            ->join('users', 'activity_logs.user_id', '=', 'users.id')
            ->select('users.id', 'users.name')
            ->distinct()
            ->orderBy('users.name')
            ->get();

        $distinctModules = [
            'User' => 'Users & Staff',
            'LoanApplication' => 'Loan Applications',
            'Partner' => 'DSA Partners',
            'Payout' => 'Payouts & Finance',
            'Role' => 'Roles & Security',
            'system' => 'System & Broadcasts',
        ];

        $totalActivities = ActivityLog::count();
        $todayActivities = ActivityLog::where('created_at', '>=', Carbon::today())->count();
        $uniqueActorsCount = DB::table('activity_logs')->distinct('user_id')->count('user_id');

        return [
            'activities' => $activities,
            'distinctActions' => $distinctActions,
            'distinctModules' => $distinctModules,
            'actors' => $actors,
            'totalActivities' => $totalActivities,
            'todayActivities' => $todayActivities,
            'uniqueActorsCount' => $uniqueActorsCount,
            'selectedAction' => $request->query('action', ''),
            'selectedModule' => $request->query('module', ''),
            'selectedActor' => $request->query('user_id', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
            'searchQuery' => $request->query('search', ''),
        ];
    }

    /**
     * Aggregate Live Pending Tasks Across All Operational Domains.
     */
    public function getPendingTasks(Request $request): array
    {
        $category = $request->query('category', 'all');
        $priorityFilter = $request->query('priority', 'all');
        $statusFilter = $request->query('status', 'all');
        $search = trim($request->query('search', ''));

        $allTasks = collect();

        // 1. LEAD TASKS: Unassigned Leads
        $unassignedLeads = Lead::whereNull('employee_id')->with('category')->latest()->get();
        foreach ($unassignedLeads as $lead) {
            $allTasks->push([
                'id' => 'lead_unassigned_' . $lead->id,
                'category' => 'leads',
                'category_label' => 'Lead Assignment',
                'title' => 'Unassigned Lead: ' . $lead->full_name,
                'description' => ($lead->category->name ?? 'Loan') . ' inquiry of ₹' . number_format($lead->requested_amount) . ' awaiting staff assignment.',
                'related_entity' => 'Lead #' . ($lead->lead_code ?: $lead->id),
                'related_party' => $lead->full_name . ' (' . $lead->phone . ')',
                'assigned_to' => 'Unassigned',
                'priority' => 'High',
                'priority_color' => 'rose',
                'status' => 'Pending Assignment',
                'due_date' => $lead->created_at->addHours(4)->diffForHumans(),
                'is_overdue' => $lead->created_at->addHours(4)->isPast(),
                'created_at' => $lead->created_at,
                'action_url' => route('admin.leads.assignment'),
                'action_label' => 'Assign Lead',
                'details_url' => route('admin.leads') . '?search=' . urlencode($lead->lead_code ?: $lead->phone),
            ]);
        }

        // Leads with scheduled follow-ups
        $pendingFollowups = FollowUp::whereIn('status', ['pending', 'scheduled', 'Pending', 'Scheduled'])
            ->where('follow_up_date', '<=', Carbon::now())
            ->with(['lead', 'user'])
            ->get();
        foreach ($pendingFollowups as $fu) {
            $allTasks->push([
                'id' => 'lead_followup_' . $fu->id,
                'category' => 'leads',
                'category_label' => 'Lead Follow-up',
                'title' => 'Overdue Follow-up: ' . ($fu->lead->full_name ?? 'Lead'),
                'description' => $fu->remarks ?: 'Follow-up call overdue for client loan requirement.',
                'related_entity' => 'Lead #' . ($fu->lead->lead_code ?? $fu->lead_id),
                'related_party' => ($fu->lead->full_name ?? 'Client') . ' (' . ($fu->lead->phone ?? '—') . ')',
                'assigned_to' => $fu->user->name ?? 'Staff Operations',
                'priority' => 'Medium',
                'priority_color' => 'amber',
                'status' => 'Overdue',
                'due_date' => Carbon::parse($fu->follow_up_date)->diffForHumans(),
                'is_overdue' => Carbon::parse($fu->follow_up_date)->isPast(),
                'created_at' => $fu->created_at,
                'action_url' => route('admin.leads'),
                'action_label' => 'Call Lead',
                'details_url' => route('admin.leads') . '?search=' . urlencode($fu->lead->lead_code ?? $fu->lead_id),
            ]);
        }

        // 2. APPLICATION TASKS: Submitted & Under Review
        $submittedApps = LoanApplication::whereIn('status', ['Submitted', 'Under Review'])
            ->with(['customer.user', 'product', 'lender'])
            ->latest()
            ->get();
        foreach ($submittedApps as $app) {
            $isReview = $app->status === 'Under Review';
            $allTasks->push([
                'id' => 'app_' . $app->id,
                'category' => 'applications',
                'category_label' => 'Application Review',
                'title' => ($isReview ? 'Underwriting Review: ' : 'New Application: ') . '#' . $app->application_no,
                'description' => ($app->product->name ?? 'Loan Product') . ' request for ₹' . number_format($app->requested_amount) . ' awaiting ' . ($isReview ? 'underwriter sign-off.' : 'initial verification.'),
                'related_entity' => 'App #' . $app->application_no,
                'related_party' => $app->customer->user->name ?? 'Applicant',
                'assigned_to' => 'Underwriting Desk',
                'priority' => $isReview ? 'Medium' : 'High',
                'priority_color' => $isReview ? 'amber' : 'rose',
                'status' => $app->status,
                'due_date' => $app->created_at->addDays(2)->diffForHumans(),
                'is_overdue' => $app->created_at->addDays(2)->isPast(),
                'created_at' => $app->created_at,
                'action_url' => route('admin.applications'),
                'action_label' => 'Process Loan',
                'details_url' => route('admin.applications') . '?search=' . urlencode($app->application_no),
            ]);
        }

        // 3. DOCUMENT TASKS: Documents Awaiting Verification
        $unverifiedDocs = ApplicationDocument::where('verification_status', 'Uploaded')
            ->with(['application.customer.user'])
            ->latest()
            ->get();
        foreach ($unverifiedDocs as $doc) {
            $allTasks->push([
                'id' => 'doc_' . $doc->id,
                'category' => 'documents',
                'category_label' => 'Document Verification',
                'title' => 'Verify: ' . ($doc->document_name ?: $doc->document_type),
                'description' => 'Document uploaded for Application #' . ($doc->application->application_no ?? $doc->application_id) . ' requires compliance check.',
                'related_entity' => 'Doc #' . $doc->id,
                'related_party' => $doc->application->customer->user->name ?? 'Applicant',
                'assigned_to' => 'Compliance Desk',
                'priority' => 'Medium',
                'priority_color' => 'sky',
                'status' => 'Pending Verification',
                'due_date' => $doc->created_at->addDay()->diffForHumans(),
                'is_overdue' => $doc->created_at->addDay()->isPast(),
                'created_at' => $doc->created_at,
                'action_url' => route('admin.loans.documents'),
                'action_label' => 'Verify Doc',
                'details_url' => route('admin.loans.documents'),
            ]);
        }

        // 4. DSA TASKS: Pending KYC & Partner Registration
        $pendingKycs = PartnerKyc::where('verification_status', 'pending')
            ->with('partner.user')
            ->latest()
            ->get();
        foreach ($pendingKycs as $kyc) {
            $partnerName = $kyc->partner->user->name ?? ($kyc->partner->company_name ?? 'DSA Partner');
            $allTasks->push([
                'id' => 'dsa_kyc_' . $kyc->id,
                'category' => 'dsa',
                'category_label' => 'Partner Onboarding',
                'title' => 'DSA KYC Verification: ' . $partnerName,
                'description' => 'KYC identification documents submitted for partner account activation.',
                'related_entity' => 'Partner #' . ($kyc->partner->partner_code ?? $kyc->partner_id),
                'related_party' => $partnerName,
                'assigned_to' => 'Partner Desk',
                'priority' => 'High',
                'priority_color' => 'rose',
                'status' => 'Pending KYC',
                'due_date' => $kyc->created_at->addDays(2)->diffForHumans(),
                'is_overdue' => $kyc->created_at->addDays(2)->isPast(),
                'created_at' => $kyc->created_at,
                'action_url' => route('admin.agents.kyc'),
                'action_label' => 'Review KYC',
                'details_url' => route('admin.agents.kyc'),
            ]);
        }

        $pendingPartners = Partner::where('status', 'Pending')->with('user')->get();
        foreach ($pendingPartners as $partner) {
            $allTasks->push([
                'id' => 'dsa_approval_' . $partner->id,
                'category' => 'dsa',
                'category_label' => 'DSA Registration',
                'title' => 'DSA Account Approval: ' . ($partner->user->name ?? 'Partner'),
                'description' => 'New business account registration awaiting executive sign-off.',
                'related_entity' => 'Partner #' . ($partner->partner_code ?: $partner->id),
                'related_party' => $partner->company_name ?: ($partner->user->name ?? 'Partner'),
                'assigned_to' => 'Partner Desk',
                'priority' => 'Medium',
                'priority_color' => 'amber',
                'status' => 'Pending Approval',
                'due_date' => $partner->created_at->addDays(3)->diffForHumans(),
                'is_overdue' => $partner->created_at->addDays(3)->isPast(),
                'created_at' => $partner->created_at,
                'action_url' => route('admin.agents.registrations'),
                'action_label' => 'Approve DSA',
                'details_url' => route('admin.agents.registrations'),
            ]);
        }

        // 5. FINANCIAL TASKS: Pending Commissions & Payouts
        $pendingComms = Commission::where('status', 'Pending')
            ->with(['application.customer.user', 'partner.user'])
            ->get();
        foreach ($pendingComms as $comm) {
            $allTasks->push([
                'id' => 'comm_' . $comm->id,
                'category' => 'finance',
                'category_label' => 'Commission Approval',
                'title' => 'Commission Approval: ₹' . number_format($comm->gross_commission, 2),
                'description' => 'Commission calculated for Application #' . ($comm->application->application_no ?? $comm->application_id) . ' requires finance sign-off.',
                'related_entity' => 'Comm #' . $comm->id,
                'related_party' => $comm->partner->user->name ?? 'Partner',
                'assigned_to' => 'Finance Desk',
                'priority' => 'Medium',
                'priority_color' => 'amber',
                'status' => 'Pending Approval',
                'due_date' => $comm->created_at->addDays(5)->diffForHumans(),
                'is_overdue' => $comm->created_at->addDays(5)->isPast(),
                'created_at' => $comm->created_at,
                'action_url' => route('admin.finance.commission-approval'),
                'action_label' => 'Approve Comm',
                'details_url' => route('admin.finance.commission-approval'),
            ]);
        }

        $pendingPayouts = Payout::where('status', 'Pending')->with('partner.user')->get();
        foreach ($pendingPayouts as $po) {
            $allTasks->push([
                'id' => 'payout_' . $po->id,
                'category' => 'finance',
                'category_label' => 'Payout Processing',
                'title' => 'Process Payout: ₹' . number_format($po->amount, 2),
                'description' => 'Disbursement payment request #' . $po->payout_no . ' awaiting bank UTR generation.',
                'related_entity' => 'Payout #' . $po->payout_no,
                'related_party' => $po->partner->user->name ?? 'Partner',
                'assigned_to' => 'Accounts Desk',
                'priority' => 'High',
                'priority_color' => 'rose',
                'status' => 'Pending Transfer',
                'due_date' => $po->created_at->addDays(2)->diffForHumans(),
                'is_overdue' => $po->created_at->addDays(2)->isPast(),
                'created_at' => $po->created_at,
                'action_url' => route('admin.finance.payouts'),
                'action_label' => 'Process Payout',
                'details_url' => route('admin.finance.payouts'),
            ]);
        }

        // 6. SUPPORT TASKS: Open Tickets
        $openTickets = SupportTicket::whereIn('status', ['open', 'pending'])->with('user')->get();
        foreach ($openTickets as $t) {
            $allTasks->push([
                'id' => 'ticket_' . $t->id,
                'category' => 'support',
                'category_label' => 'Helpdesk Support',
                'title' => 'Support Ticket #' . $t->ticket_no . ': ' . $t->subject,
                'description' => 'Customer query regarding ' . $t->category . ' awaiting assistance.',
                'related_entity' => 'Ticket #' . $t->ticket_no,
                'related_party' => $t->user->name ?? 'Customer',
                'assigned_to' => 'Support Desk',
                'priority' => $t->priority === 'high' ? 'High' : 'Medium',
                'priority_color' => $t->priority === 'high' ? 'rose' : 'sky',
                'status' => ucfirst($t->status),
                'due_date' => $t->created_at->addHours(12)->diffForHumans(),
                'is_overdue' => $t->created_at->addHours(12)->isPast(),
                'created_at' => $t->created_at,
                'action_url' => route('admin.support.tickets'),
                'action_label' => 'Reply Ticket',
                'details_url' => route('admin.support.tickets'),
            ]);
        }

        // Compute Total Counts for Navigation Badges across ALL categories unconditionally
        $categoryCounts = [
            'all' => $allTasks->count(),
            'leads' => $allTasks->where('category', 'leads')->count(),
            'applications' => $allTasks->where('category', 'applications')->count(),
            'documents' => $allTasks->where('category', 'documents')->count(),
            'dsa' => $allTasks->where('category', 'dsa')->count(),
            'finance' => $allTasks->where('category', 'finance')->count(),
            'support' => $allTasks->where('category', 'support')->count(),
        ];

        $priorityCounts = [
            'all' => $allTasks->count(),
            'high' => $allTasks->filter(fn($t) => strtolower($t['priority']) === 'high')->count(),
            'medium' => $allTasks->filter(fn($t) => strtolower($t['priority']) === 'medium')->count(),
            'low' => $allTasks->filter(fn($t) => strtolower($t['priority']) === 'low')->count(),
        ];

        // Apply Category Filter
        $filteredTasks = $allTasks;
        if ($category !== 'all') {
            $filteredTasks = $filteredTasks->where('category', $category);
        }

        // Apply Priority Filter
        if ($priorityFilter !== 'all') {
            $filteredTasks = $filteredTasks->filter(fn($t) => strtolower($t['priority']) === strtolower($priorityFilter));
        }

        // Apply Status Filter
        if ($statusFilter !== 'all') {
            $filteredTasks = $filteredTasks->filter(fn($t) => strtolower($t['status']) === strtolower($statusFilter));
        }

        // Apply Search Filter
        if ($search !== '') {
            $filteredTasks = $filteredTasks->filter(function ($t) use ($search) {
                $s = strtolower($search);
                return str_contains(strtolower($t['title']), $s) ||
                       str_contains(strtolower($t['description']), $s) ||
                       str_contains(strtolower($t['related_party']), $s) ||
                       str_contains(strtolower($t['related_entity']), $s);
            });
        }

        // Sort by created_at descending
        $sortedTasks = $filteredTasks->sortByDesc('created_at')->values();

        // Server-side manual pagination (12 items per page)
        $perPage = 12;
        $currentPage = (int) $request->query('page', 1);
        $total = $sortedTasks->count();
        $pagedItems = $sortedTasks->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $pagedItems,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return [
            'paginator' => $paginator,
            'categoryCounts' => $categoryCounts,
            'priorityCounts' => $priorityCounts,
            'selectedCategory' => $category,
            'selectedPriority' => $priorityFilter,
            'selectedStatus' => $statusFilter,
            'searchQuery' => $search,
            'totalTasks' => $allTasks->count(),
            'filteredTotal' => $total,
        ];
    }

    /**
     * Export KPIs to CSV Stream.
     */
    public function exportKpisCsv(Request $request, array $data)
    {
        $filename = 'findeal_kpi_metrics_' . ($data['period'] ?? '30days') . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Domain / Category', 'Metric Name', 'Value / Count', 'Unit / Details', 'Reporting Period']);

            // Customer Metrics
            fputcsv($handle, ['Customer Metrics', 'Total Registered Customers', $data['totalCustomers'], 'Accounts', $data['periodLabel']]);
            fputcsv($handle, ['Customer Metrics', 'New Customers in Period', $data['newCustomers'], 'Accounts', $data['periodLabel']]);
            fputcsv($handle, ['Customer Metrics', 'Customer Growth vs Previous Period', $data['customerGrowth']['signed'], 'Percentage', $data['periodLabel']]);
            fputcsv($handle, ['Customer Metrics', 'Active Customers (With Loans)', $data['activeCustomers'], 'Accounts', 'All Time']);
            fputcsv($handle, ['Customer Metrics', 'Inactive Customers', $data['inactiveCustomers'], 'Accounts', 'All Time']);

            // Lead Metrics
            fputcsv($handle, ['Lead Metrics', 'Total Sourced Leads', $data['totalLeads'], 'Inquiries', 'All Time']);
            fputcsv($handle, ['Lead Metrics', 'New Inbound Leads', $data['newLeads'], 'Inquiries', 'Open Queue']);
            fputcsv($handle, ['Lead Metrics', 'In Progress Leads', $data['inProgressLeads'], 'Inquiries', 'Follow-up Active']);
            fputcsv($handle, ['Lead Metrics', 'Converted to Applications', $data['convertedLeads'], 'Applications', 'Successfully Closed']);
            fputcsv($handle, ['Lead Metrics', 'Lead Conversion Rate', $data['conversionRate'] . '%', 'Percentage', 'All Time']);

            // Application Metrics
            fputcsv($handle, ['Application Metrics', 'Total Loan Applications', $data['totalApplications'], 'Files', 'All Time']);
            fputcsv($handle, ['Application Metrics', 'Submitted Applications', $data['submittedApps'], 'Files', 'Pending Verification']);
            fputcsv($handle, ['Application Metrics', 'Under Review Applications', $data['reviewApps'], 'Files', 'Underwriting Desk']);
            fputcsv($handle, ['Application Metrics', 'Disbursed Loans', $data['disbursedApps'], 'Files', 'Fully Funded']);
            fputcsv($handle, ['Application Metrics', 'Rejected Applications', $data['rejectedApps'], 'Files', 'Closed Unapproved']);
            fputcsv($handle, ['Application Metrics', 'Application Approval Rate', $data['approvalRate'] . '%', 'Percentage', 'All Time']);
            fputcsv($handle, ['Application Metrics', 'Application Rejection Rate', $data['rejectionRate'] . '%', 'Percentage', 'All Time']);

            // Financial Metrics
            fputcsv($handle, ['Financial Metrics', 'Total Requested Loan Amount', '₹' . number_format($data['totalRequestedAmount'], 2), 'INR', 'Pipeline Volume']);
            fputcsv($handle, ['Financial Metrics', 'Total Sanctioned Loan Amount', '₹' . number_format($data['totalSanctionedAmount'], 2), 'INR', 'Sanction Queue']);
            fputcsv($handle, ['Financial Metrics', 'Total Disbursed Volume', '₹' . number_format($data['totalDisbursedAmount'], 2), 'INR', 'Disbursed To Clients']);
            fputcsv($handle, ['Financial Metrics', 'Gross Partner Commission', '₹' . number_format($data['totalGrossCommission'], 2), 'INR', 'Total Revenue']);
            fputcsv($handle, ['Financial Metrics', 'Pending Commission Approval', '₹' . number_format($data['pendingCommission'], 2), 'INR', 'Awaiting Action']);
            fputcsv($handle, ['Financial Metrics', 'Paid Commission Payouts', '₹' . number_format($data['totalPayout'], 2), 'INR', 'Completed Transfers']);

            // Partner & DSA Performance
            fputcsv($handle, ['Partner Metrics', 'Total Registered Partners', $data['totalPartners'], 'DSAs', 'All Time']);
            fputcsv($handle, ['Partner Metrics', 'Active Partners', $data['activePartners'], 'DSAs', 'Productive Tier']);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
