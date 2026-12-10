<?php

namespace App\Services\LoanManagement;

use App\Models\LoanApplication;
use App\Models\ApplicationDocument;
use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationNote;
use App\Models\Sanction;
use App\Models\Disbursement;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\LoanProduct;
use App\Models\LoanCategory;
use App\Models\Lender;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Partner;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LoanManagementService
{
    /**
     * Get All Loan Applications with filters, KPIs, and eager loaded relations.
     */
    public function getAllApplicationsData(Request $request): array
    {
        $query = LoanApplication::with([
            'customer.user',
            'product',
            'category',
            'lender',
            'partner.user',
            'employee.user',
            'sanction',
            'disbursement',
            'documents'
        ]);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('customer.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  })
                  ->orWhereHas('partner', function ($qp) use ($s) {
                      $qp->where('partner_code', 'LIKE', "%{$s}%")
                         ->orWhere('company_name', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Product Filter
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Category Filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lender Filter
        if ($request->filled('lender_id')) {
            $query->where('lender_id', $request->lender_id);
        }

        // Partner Filter
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }

        // Employee Filter
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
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
                'exportResponse' => $this->exportApplicationsCsv($query->latest()->get())
            ];
        }

        // Summary KPI Metrics
        $totalApplications = LoanApplication::count();
        $submittedCount = LoanApplication::where('status', 'Submitted')->count();
        $underReviewCount = LoanApplication::where('status', 'Under Review')->count();
        $sanctionedCount = LoanApplication::where('status', 'Sanctioned')->count();
        $disbursedCount = LoanApplication::where('status', 'Disbursed')->count();
        $totalDisbursedVolume = LoanApplication::where('status', 'Disbursed')->sum('disbursed_amount');
        $totalRequestedVolume = LoanApplication::sum('requested_amount');

        $applications = $query->latest()->paginate(15)->withQueryString();
        $products = LoanProduct::orderBy('name')->get();
        $categories = LoanCategory::orderBy('name')->get();
        $lenders = Lender::orderBy('name')->get();
        $partners = Partner::with('user')->where('status', 'Approved')->get();
        $employees = Employee::with('user')->where('status', 'active')->get();

        return [
            'applications' => $applications,
            'totalApplications' => $totalApplications,
            'submittedCount' => $submittedCount,
            'underReviewCount' => $underReviewCount,
            'sanctionedCount' => $sanctionedCount,
            'disbursedCount' => $disbursedCount,
            'totalDisbursedVolume' => $totalDisbursedVolume,
            'totalRequestedVolume' => $totalRequestedVolume,
            'products' => $products,
            'categories' => $categories,
            'lenders' => $lenders,
            'partners' => $partners,
            'employees' => $employees,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'selectedProduct' => $request->query('product_id', ''),
            'selectedCategory' => $request->query('category_id', ''),
            'selectedLender' => $request->query('lender_id', ''),
            'selectedPartner' => $request->query('partner_id', ''),
            'selectedEmployee' => $request->query('employee_id', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Application Master 18-Section Details Dossier.
     */
    public function getApplicationMasterDetails(int $id): ?LoanApplication
    {
        return LoanApplication::with([
            'customer.user',
            'customer.documents',
            'customer.kyc',
            'product',
            'category',
            'lender',
            'partner.user',
            'employee.user',
            'documents.verifier',
            'statusHistory.user',
            'notes.user',
            'sanction.lender',
            'disbursement',
            'queries.user',
            'queries.messages.user'
        ])->find($id);
    }

    /**
     * Get Application Timeline event stream.
     */
    public function getTimelineData(Request $request): array
    {
        $query = ApplicationStatusHistory::with(['application.customer.user', 'application.product', 'user']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('from_status', 'LIKE', "%{$s}%")
                  ->orWhere('to_status', 'LIKE', "%{$s}%")
                  ->orWhere('remarks', 'LIKE', "%{$s}%")
                  ->orWhereHas('application', function ($qa) use ($s) {
                      $qa->where('application_no', 'LIKE', "%{$s}%");
                  })
                  ->orWhereHas('application.customer.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('to_status')) {
            $query->where('to_status', $request->to_status);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // Timeline KPI Metrics
        $totalTransitions = ApplicationStatusHistory::count();
        $transitionsToday = ApplicationStatusHistory::where('created_at', '>=', Carbon::today())->count();
        $disbursedEvents = ApplicationStatusHistory::where('to_status', 'Disbursed')->count();
        $sanctionedEvents = ApplicationStatusHistory::where('to_status', 'Sanctioned')->count();

        $timelines = $query->latest()->paginate(20)->withQueryString();

        return [
            'timelines' => $timelines,
            'totalTransitions' => $totalTransitions,
            'transitionsToday' => $transitionsToday,
            'disbursedEvents' => $disbursedEvents,
            'sanctionedEvents' => $sanctionedEvents,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('to_status', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Verification Queue Data with completion ratios and readiness gating.
     */
    public function getVerificationQueueData(Request $request): array
    {
        $query = LoanApplication::with([
            'customer.user',
            'customer.kyc',
            'product',
            'lender',
            'partner.user',
            'employee.user',
            'documents'
        ])->whereIn('status', ['Submitted', 'Under Review', 'Verification']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'LIKE', "%{$s}%")
                  ->orWhereHas('customer.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('phone', 'LIKE', "%{$s}%");
                  });
            });
        }

        $allApps = $query->latest()->paginate(15)->withQueryString();

        // Attach dynamic document verification metrics to each application
        $allApps->getCollection()->transform(function ($app) {
            $docs = $app->documents;
            $totalDocs = $docs->count();
            $approvedDocs = $docs->where('verification_status', 'Approved')->count();
            $rejectedDocs = $docs->where('verification_status', 'Rejected')->count();
            $pendingDocs = $totalDocs - $approvedDocs - $rejectedDocs;

            $app->verification_stats = [
                'total' => $totalDocs,
                'approved' => $approvedDocs,
                'rejected' => $rejectedDocs,
                'pending' => $pendingDocs,
                'percentage' => $totalDocs > 0 ? round(($approvedDocs / $totalDocs) * 100) : 0,
                'is_ready' => ($totalDocs > 0 && $approvedDocs === $totalDocs),
            ];

            return $app;
        });

        // KPI Summary Metrics
        $totalInReview = LoanApplication::whereIn('status', ['Submitted', 'Under Review'])->count();
        $pendingDocumentsCount = ApplicationDocument::where('verification_status', 'Pending')->count();
        $verifiedDocumentsCount = ApplicationDocument::where('verification_status', 'Approved')->count();
        $rejectedDocumentsCount = ApplicationDocument::where('verification_status', 'Rejected')->count();

        $employees = Employee::with('user')->where('status', 'active')->get();

        return [
            'unverifiedApps' => $allApps,
            'totalInReview' => $totalInReview,
            'pendingDocumentsCount' => $pendingDocumentsCount,
            'verifiedDocumentsCount' => $verifiedDocumentsCount,
            'rejectedDocumentsCount' => $rejectedDocumentsCount,
            'employees' => $employees,
            'searchQuery' => $request->query('search', ''),
        ];
    }

    /**
     * Get Loan Documents Desk Data.
     */
    public function getLoanDocumentsData(Request $request): array
    {
        $query = ApplicationDocument::with(['application.customer.user', 'application.product', 'verifier']);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('document_type', 'LIKE', "%{$s}%")
                  ->orWhere('document_name', 'LIKE', "%{$s}%")
                  ->orWhereHas('application', function ($qa) use ($s) {
                      $qa->where('application_no', 'LIKE', "%{$s}%");
                  })
                  ->orWhereHas('application.customer.user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        // Document Type Filter
        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        // Date Range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        // KPI Metrics
        $totalDocs = ApplicationDocument::count();
        $approvedDocs = ApplicationDocument::where('verification_status', 'Approved')->count();
        $pendingDocs = ApplicationDocument::where('verification_status', 'Pending')->count();
        $rejectedDocs = ApplicationDocument::where('verification_status', 'Rejected')->count();
        $reuploadDocs = ApplicationDocument::where('verification_status', 'Re-upload Requested')->count();

        $documents = $query->latest()->paginate(15)->withQueryString();
        $distinctTypes = ApplicationDocument::select('document_type')->distinct()->pluck('document_type');

        return [
            'documents' => $documents,
            'totalDocs' => $totalDocs,
            'approvedDocs' => $approvedDocs,
            'pendingDocs' => $pendingDocs,
            'rejectedDocs' => $rejectedDocs,
            'reuploadDocs' => $reuploadDocs,
            'distinctTypes' => $distinctTypes,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'selectedType' => $request->query('document_type', ''),
            'dateFrom' => $request->query('date_from', ''),
            'dateTo' => $request->query('date_to', ''),
        ];
    }

    /**
     * Get Underwriter Queries Data.
     */
    public function getUnderwriterQueriesData(Request $request): array
    {
        $query = SupportTicket::with([
            'application.customer.user',
            'application.product',
            'user',
            'assignedEmployee.user',
            'messages.user'
        ]);

        // Search Filter
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('ticket_no', 'LIKE', "%{$s}%")
                  ->orWhere('subject', 'LIKE', "%{$s}%")
                  ->orWhereHas('user', function ($qu) use ($s) {
                      $qu->where('name', 'LIKE', "%{$s}%")
                         ->orWhere('email', 'LIKE', "%{$s}%");
                  })
                  ->orWhereHas('application', function ($qa) use ($s) {
                      $qa->where('application_no', 'LIKE', "%{$s}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Priority Filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // KPI Metrics
        $totalQueries = SupportTicket::count();
        $openQueries = SupportTicket::where('status', 'Open')->count();
        $inProgressQueries = SupportTicket::where('status', 'In Progress')->count();
        $resolvedQueries = SupportTicket::whereIn('status', ['Resolved', 'Closed'])->count();

        $queries = $query->latest()->paginate(15)->withQueryString();
        $applications = LoanApplication::with('customer.user')->latest()->take(30)->get();
        $employees = Employee::with('user')->where('status', 'active')->get();

        return [
            'queries' => $queries,
            'totalQueries' => $totalQueries,
            'openQueries' => $openQueries,
            'inProgressQueries' => $inProgressQueries,
            'resolvedQueries' => $resolvedQueries,
            'applications' => $applications,
            'employees' => $employees,
            'searchQuery' => $request->query('search', ''),
            'selectedStatus' => $request->query('status', ''),
            'selectedPriority' => $request->query('priority', ''),
        ];
    }

    /**
     * Export Applications to CSV.
     */
    public function exportApplicationsCsv($appsCollection): StreamedResponse
    {
        $filename = 'findeal_applications_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($appsCollection) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Application No', 'Customer Name', 'Mobile Number', 'Email',
                'Loan Product', 'Banking Institution', 'Requested Amount (INR)',
                'Sanctioned Amount (INR)', 'Disbursed Amount (INR)', 'Partner Code',
                'Assigned Officer', 'Application Status', 'Submission Date', 'Last Updated'
            ]);

            foreach ($appsCollection as $app) {
                fputcsv($handle, [
                    $app->application_no,
                    $app->customer?->user?->name ?? 'N/A',
                    $app->customer?->user?->phone ?? 'N/A',
                    $app->customer?->user?->email ?? 'N/A',
                    $app->product?->name ?: ($app->category?->name ?: 'General'),
                    $app->lender?->name ?: 'Unassigned',
                    $app->requested_amount,
                    $app->sanctioned_amount,
                    $app->disbursed_amount,
                    $app->partner?->partner_code ?: 'Direct',
                    $app->employee?->user?->name ?: 'Unassigned',
                    $app->status,
                    $app->submitted_at ? $app->submitted_at->format('Y-m-d H:i') : ($app->created_at ? $app->created_at->format('Y-m-d H:i') : 'N/A'),
                    $app->updated_at ? $app->updated_at->format('Y-m-d H:i') : 'N/A',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}

