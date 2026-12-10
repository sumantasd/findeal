<?php

namespace App\Services\LeadManagement;

use App\Models\Lead;
use App\Models\Customer;
use App\Models\User;
use App\Models\Employee;
use App\Models\Partner;
use App\Models\LoanCategory;
use App\Models\LoanProduct;
use App\Models\LoanApplication;
use App\Models\FollowUp;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadManagementService
{
    /**
     * Get All Inbound Leads with search, multi-filters, KPIs and pagination.
     */
    public function getAllLeadsData(Request $request): array
    {
        $query = Lead::with(['category', 'partner.user', 'employee.user', 'followUps']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'LIKE', "%{$s}%")
                  ->orWhere('full_name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%")
                  ->orWhere('city', 'LIKE', "%{$s}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Source Filter
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        // Loan Category Filter
        if ($request->filled('category_id')) {
            $query->where('loan_category_id', $request->category_id);
        }

        // Assigned Employee Filter
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Assigned DSA Filter
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Export CSV check
        if ($request->query('export') === 'csv') {
            return [
                'exportResponse' => $this->exportLeadsCsv($query->latest()->get(), 'all_inbound_leads')
            ];
        }

        // Summary KPI Metrics
        $totalLeads = Lead::count();
        $newLeads = Lead::where('status', 'New')->count();
        $inProgressLeads = Lead::whereIn('status', ['In Progress', 'Contacted'])->count();
        $convertedLeads = Lead::where('status', 'Converted')->count();
        $websiteLeads = Lead::where('source', 'Website')->count();
        $dsaLeads = Lead::whereNotNull('partner_id')->count();
        $totalRequestedVolume = Lead::sum('requested_amount');

        $leads = $query->latest()->paginate(15)->withQueryString();
        $categories = LoanCategory::orderBy('name')->get();
        $employees = Employee::with('user')->where('status', 'active')->get();
        $partners = Partner::with('user')->where('status', 'Approved')->get();

        return [
            'leads' => $leads,
            'totalLeads' => $totalLeads,
            'newLeads' => $newLeads,
            'inProgressLeads' => $inProgressLeads,
            'convertedLeads' => $convertedLeads,
            'websiteLeads' => $websiteLeads,
            'dsaLeads' => $dsaLeads,
            'totalRequestedVolume' => $totalRequestedVolume,
            'categories' => $categories,
            'employees' => $employees,
            'partners' => $partners,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'selectedSource' => $request->query('source', ''),
            'selectedCategory' => $request->query('category_id', ''),
            'selectedEmployee' => $request->query('employee_id', ''),
            'selectedPartner' => $request->query('partner_id', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Website Inquiries Data.
     */
    public function getWebsiteInquiriesData(Request $request): array
    {
        $query = Lead::with(['category', 'employee.user', 'customer.user', 'loanApplication', 'followUps'])
            ->where(function ($q) {
                $q->where('source', 'Website')
                  ->orWhereNull('partner_id');
            });

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'LIKE', "%{$s}%")
                  ->orWhere('full_name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%")
                  ->orWhere('remarks', 'LIKE', "%{$s}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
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
        $totalInquiries = Lead::where(fn($q) => $q->where('source', 'Website')->orWhereNull('partner_id'))->count();
        $newInquiries = Lead::where(fn($q) => $q->where('source', 'Website')->orWhereNull('partner_id'))->where('status', 'New')->count();
        $inProgressInquiries = Lead::where(fn($q) => $q->where('source', 'Website')->orWhereNull('partner_id'))->whereIn('status', ['In Progress', 'Contacted'])->count();
        $convertedInquiries = Lead::where(fn($q) => $q->where('source', 'Website')->orWhereNull('partner_id'))->where('status', 'Converted')->count();

        $inquiries = $query->latest()->paginate(15)->withQueryString();
        $employees = Employee::with('user')->where('status', 'active')->get();
        $categories = LoanCategory::orderBy('name')->get();

        return [
            'inquiries' => $inquiries,
            'totalInquiries' => $totalInquiries,
            'newInquiries' => $newInquiries,
            'inProgressInquiries' => $inProgressInquiries,
            'convertedInquiries' => $convertedInquiries,
            'employees' => $employees,
            'categories' => $categories,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Agent Submitted Leads Data.
     */
    public function getAgentSubmittedLeadsData(Request $request): array
    {
        $query = Lead::with(['category', 'partner.user', 'employee.user', 'followUps'])
            ->whereNotNull('partner_id');

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'LIKE', "%{$s}%")
                  ->orWhere('full_name', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%")
                  ->orWhereHas('partner', function ($pq) use ($s) {
                      $pq->where('partner_code', 'LIKE', "%{$s}%")
                         ->orWhere('company_name', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Partner Filter
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }

        // Status Filter
        if ($request->filled('status')) {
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
        $totalAgentLeads = Lead::whereNotNull('partner_id')->count();
        $newAgentLeads = Lead::whereNotNull('partner_id')->where('status', 'New')->count();
        $inProgressAgentLeads = Lead::whereNotNull('partner_id')->whereIn('status', ['In Progress', 'Contacted'])->count();
        $convertedAgentLeads = Lead::whereNotNull('partner_id')->where('status', 'Converted')->count();
        $totalAgentVolume = Lead::whereNotNull('partner_id')->sum('requested_amount');

        $leads = $query->latest()->paginate(15)->withQueryString();
        $partners = Partner::with('user')->where('status', 'Approved')->get();
        $employees = Employee::with('user')->where('status', 'active')->get();
        $categories = LoanCategory::orderBy('name')->get();

        return [
            'leads' => $leads,
            'totalAgentLeads' => $totalAgentLeads,
            'newAgentLeads' => $newAgentLeads,
            'inProgressAgentLeads' => $inProgressAgentLeads,
            'convertedAgentLeads' => $convertedAgentLeads,
            'totalAgentVolume' => $totalAgentVolume,
            'partners' => $partners,
            'employees' => $employees,
            'categories' => $categories,
            'searchQuery' => $request->query('search', ''),
            'selectedPartner' => $request->query('partner_id', ''),
            'selectedStatus' => $request->query('status', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Customer Profiles Data.
     */
    public function getCustomerProfilesData(Request $request): array
    {
        $query = Customer::with(['user', 'applications', 'kyc', 'documents'])
            ->withCount('applications')
            ->withSum('applications as total_disbursed', 'disbursed_amount');

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('pan_number', 'LIKE', "%{$s}%")
                  ->orWhere('aadhaar_number', 'LIKE', "%{$s}%")
                  ->orWhere('city', 'LIKE', "%{$s}%")
                  ->orWhere('company_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // KYC Filter
        if ($request->filled('kyc_status')) {
            $kyc = $request->kyc_status;
            if ($kyc === 'verified') {
                $query->whereHas('kyc', fn($kq) => $kq->where('pan_status', 'verified')->where('aadhaar_status', 'verified'));
            } else {
                $query->where(function ($q) {
                    $q->doesntHave('kyc')
                      ->orWhereHas('kyc', fn($kq) => $kq->where('pan_status', '!=', 'verified')->orWhere('aadhaar_status', '!=', 'verified'));
                });
            }
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Export CSV check
        if ($request->query('export') === 'csv') {
            return [
                'exportResponse' => $this->exportCustomersCsv($query->latest()->get())
            ];
        }

        // Summary KPI Metrics
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();
        $customersWithLoans = Customer::has('applications')->count();
        $totalDisbursedToCustomers = LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount');

        $customers = $query->latest()->paginate(15)->withQueryString();

        return [
            'customers' => $customers,
            'totalCustomers' => $totalCustomers,
            'activeCustomers' => $activeCustomers,
            'customersWithLoans' => $customersWithLoans,
            'totalDisbursedToCustomers' => $totalDisbursedToCustomers,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'selectedKyc' => $request->query('kyc_status', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get 360-Degree Customer Dossier.
     */
    public function getCustomer360Details(int $customerId): ?Customer
    {
        return Customer::with([
            'user',
            'applications.product',
            'applications.lender',
            'applications.sanction',
            'applications.disbursement',
            'documents',
            'kyc'
        ])->find($customerId);
    }

    /**
     * Get Lead Assignment Dashboard & Queue Data.
     */
    public function getLeadAssignmentData(Request $request): array
    {
        // Unassigned leads queue
        $query = Lead::with(['category', 'partner.user', 'employee.user'])
            ->whereNull('employee_id');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('lead_code', 'LIKE', "%{$s}%")
                  ->orWhere('full_name', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%");
            });
        }

        $unassignedLeads = $query->latest()->paginate(15)->withQueryString();

        // Assignment Metrics
        $totalUnassigned = Lead::whereNull('employee_id')->count();
        $totalAssigned = Lead::whereNotNull('employee_id')->count();
        $overdueFollowUps = FollowUp::where('status', 'Pending')
            ->where('follow_up_date', '<', now())
            ->count();

        // Employee Workload Distribution
        $employeeWorkload = Employee::with('user')
            ->where('status', 'active')
            ->get()
            ->map(function ($emp) {
                $assignedCount = Lead::where('employee_id', $emp->id)->count();
                $convertedCount = Lead::where('employee_id', $emp->id)->where('status', 'Converted')->count();
                $conversionRate = $assignedCount > 0 ? round(($convertedCount / $assignedCount) * 100, 1) : 0;
                
                return [
                    'id' => $emp->id,
                    'code' => $emp->employee_code,
                    'name' => $emp->user->name ?? 'Employee #' . $emp->id,
                    'email' => $emp->user->email ?? 'N/A',
                    'department' => $emp->department,
                    'designation' => $emp->designation,
                    'active_leads' => $assignedCount,
                    'converted_leads' => $convertedCount,
                    'conversion_rate' => $conversionRate,
                ];
            });

        // DSA Pipeline Distribution
        $dsaPipeline = Partner::with('user')
            ->where('status', 'Approved')
            ->get()
            ->map(function ($ptr) {
                $submittedCount = Lead::where('partner_id', $ptr->id)->count();
                $convertedCount = Lead::where('partner_id', $ptr->id)->where('status', 'Converted')->count();
                
                return [
                    'id' => $ptr->id,
                    'code' => $ptr->partner_code,
                    'company' => $ptr->company_name ?? ($ptr->user->name ?? 'DSA Partner'),
                    'rep_name' => $ptr->user->name ?? 'N/A',
                    'phone' => $ptr->user->phone ?? 'N/A',
                    'submitted_leads' => $submittedCount,
                    'converted_leads' => $convertedCount,
                ];
            })
            ->sortByDesc('submitted_leads')
            ->values();

        $activeEmployees = Employee::with('user')->where('status', 'active')->get();
        $activePartners = Partner::with('user')->where('status', 'Approved')->get();

        return [
            'unassignedLeads' => $unassignedLeads,
            'totalUnassigned' => $totalUnassigned,
            'totalAssigned' => $totalAssigned,
            'overdueFollowUps' => $overdueFollowUps,
            'employeeWorkload' => $employeeWorkload,
            'dsaPipeline' => $dsaPipeline,
            'activeEmployees' => $activeEmployees,
            'activePartners' => $activePartners,
            'searchQuery' => $request->query('search', ''),
        ];
    }

    /**
     * Export Leads to CSV.
     */
    public function exportLeadsCsv($leadsCollection, string $filenamePrefix = 'findeal_leads'): StreamedResponse
    {
        $filename = $filenamePrefix . '_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($leadsCollection) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Lead Code', 'Applicant Name', 'Mobile Number', 'Email', 'City',
                'Employment Type', 'Monthly Income (INR)', 'Loan Category',
                'Requested Amount (INR)', 'Source', 'Assigned DSA', 'Assigned Officer',
                'Status', 'Created Date'
            ]);

            foreach ($leadsCollection as $l) {
                fputcsv($handle, [
                    $l->lead_code,
                    $l->full_name,
                    $l->phone,
                    $l->email,
                    $l->city ?: 'N/A',
                    $l->employment_type ?: 'N/A',
                    $l->monthly_income,
                    $l->category?->name ?: 'General',
                    $l->requested_amount,
                    $l->source,
                    $l->partner?->partner_code ?: 'Direct',
                    $l->employee?->user?->name ?: 'Unassigned',
                    $l->status,
                    $l->created_at ? $l->created_at->format('Y-m-d H:i') : 'N/A',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export Customers to CSV.
     */
    public function exportCustomersCsv($customersCollection): StreamedResponse
    {
        $filename = 'findeal_customers_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($customersCollection) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Customer ID', 'Full Name', 'Mobile Number', 'Email', 'City', 'State',
                'Employment Type', 'Monthly Income', 'PAN (Masked)', 'Total Applications',
                'Total Disbursed (INR)', 'Account Status', 'Registration Date'
            ]);

            foreach ($customersCollection as $c) {
                $maskedPan = $c->pan_number ? substr($c->pan_number, 0, 2) . '••••' . substr($c->pan_number, -2) : 'N/A';
                fputcsv($handle, [
                    '#CUST-' . $c->id,
                    $c->user?->name ?? 'Customer',
                    $c->user?->phone ?? 'N/A',
                    $c->user?->email ?? 'N/A',
                    $c->city ?: 'N/A',
                    $c->state ?: 'N/A',
                    $c->employment_type ?: 'N/A',
                    $c->monthly_income,
                    $maskedPan,
                    $c->applications_count ?? 0,
                    $c->total_disbursed ?? 0,
                    ucfirst($c->status),
                    $c->created_at ? $c->created_at->format('Y-m-d H:i') : 'N/A',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}

