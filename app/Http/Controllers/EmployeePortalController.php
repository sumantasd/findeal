<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\FollowUp;
use App\Models\ApplicationDocument;
use App\Models\ApplicationNote;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use App\Models\EmployeeTask;
use App\Models\PerformanceReview;
use App\Models\StatusChangeHistory;
use App\Models\SystemNotification;
use App\Models\SystemNotificationRecipient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class EmployeePortalController extends Controller
{
    /**
     * Resolve authenticated employee profile.
     */
    protected function getAuthEmployee(): ?Employee
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        $employee = $user->employee;
        if (!$employee) {
            // Auto-heal or link if missing
            $employee = Employee::where('user_id', $user->id)->first();
            if (!$employee) {
                $employee = Employee::create([
                    'user_id' => $user->id,
                    'employee_code' => 'EMP-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'department' => 'Operations',
                    'designation' => 'Operations Officer',
                    'employment_type' => 'Full-time',
                    'joining_date' => now()->toDateString(),
                    'salary' => 0.00,
                    'performance_rating' => 4.50,
                    'monthly_capacity_tasks' => 30,
                    'status' => 'active',
                ]);
            }
        }

        return $employee;
    }

    /**
     * Helper to mask sensitive strings.
     */
    protected function maskIdentifier(?string $value, int $visibleStart = 2, int $visibleEnd = 2): string
    {
        if (empty($value)) {
            return '—';
        }
        $len = strlen($value);
        if ($len <= ($visibleStart + $visibleEnd)) {
            return str_repeat('X', $len);
        }
        $start = substr($value, 0, $visibleStart);
        $end = substr($value, -$visibleEnd);
        return $start . str_repeat('X', $len - ($visibleStart + $visibleEnd)) . $end;
    }

    // =========================================================================
    // 1. DASHBOARD / WORKSPACE
    // =========================================================================
    public function dashboard()
    {
        $employee = $this->getAuthEmployee();
        $user = Auth::user();
        $empId = $employee?->id;

        // KPI Counts
        $assignedLeadsCount = Lead::where('employee_id', $empId)->count();
        $newLeadsTodayCount = Lead::where('employee_id', $empId)->whereDate('created_at', now()->toDateString())->count();

        $assignedAppsCount = LoanApplication::where('employee_id', $empId)->count();
        $activeAppsCount = LoanApplication::where('employee_id', $empId)
            ->whereNotIn('status', ['Disbursed', 'Rejected', 'Draft'])
            ->count();

        $pendingFollowUpsCount = FollowUp::where('user_id', $user->id)->where('status', 'Pending')->count();
        $todayFollowUpsCount = FollowUp::where('user_id', $user->id)
            ->where('status', 'Pending')
            ->whereDate('follow_up_date', now()->toDateString())
            ->count();
        $overdueFollowUpsCount = FollowUp::where('user_id', $user->id)
            ->where('status', 'Pending')
            ->whereDate('follow_up_date', '<', now()->toDateString())
            ->count();

        $pendingTasksCount = EmployeeTask::where('employee_id', $empId)->where('status', 'Pending')->count();

        $pendingDocsCount = ApplicationDocument::whereHas('application', function ($q) use ($empId) {
            $q->where('employee_id', $empId);
        })->where('verification_status', 'Pending')->count();

        // Today's Attendance Record
        $todayAttendance = EmployeeAttendance::where('employee_id', $empId)
            ->where('date', now()->toDateString())
            ->first();

        // Recent Assigned Applications
        $recentApps = LoanApplication::with(['customer.user', 'product', 'lender'])
            ->where('employee_id', $empId)
            ->latest()
            ->take(6)
            ->get();

        // Recent Assigned Leads
        $recentLeads = Lead::with(['category', 'partner'])
            ->where('employee_id', $empId)
            ->latest()
            ->take(6)
            ->get();

        // Today's Agenda: Follow-ups & Tasks scheduled for today or overdue
        $todayFollowUps = FollowUp::with(['lead', 'application'])
            ->where('user_id', $user->id)
            ->where('status', 'Pending')
            ->whereDate('follow_up_date', '<=', now()->toDateString())
            ->orderBy('follow_up_date', 'asc')
            ->take(5)
            ->get();

        $urgentTasks = EmployeeTask::where('employee_id', $empId)
            ->whereIn('status', ['Pending', 'In Progress'])
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        return view('employee.dashboard', compact(
            'employee',
            'assignedLeadsCount',
            'newLeadsTodayCount',
            'assignedAppsCount',
            'activeAppsCount',
            'pendingFollowUpsCount',
            'todayFollowUpsCount',
            'overdueFollowUpsCount',
            'pendingTasksCount',
            'pendingDocsCount',
            'todayAttendance',
            'recentApps',
            'recentLeads',
            'todayFollowUps',
            'urgentTasks'
        ));
    }

    // =========================================================================
    // 2. LEAD MANAGEMENT
    // =========================================================================
    public function leads(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $query = Lead::with(['category', 'partner', 'followUps'])
            ->where('employee_id', $employee?->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'LIKE', "%{$s}%")
                    ->orWhere('lead_code', 'LIKE', "%{$s}%")
                    ->orWhere('email', 'LIKE', "%{$s}%")
                    ->orWhere('phone', 'LIKE', "%{$s}%")
                    ->orWhere('city', 'LIKE', "%{$s}%");
            });
        }

        $leads = $query->latest()->paginate(15)->withQueryString();

        // Lead stage counts for tab badges
        $stageCounts = [
            'all' => Lead::where('employee_id', $employee?->id)->count(),
            'New' => Lead::where('employee_id', $employee?->id)->where('status', 'New')->count(),
            'Contacted' => Lead::where('employee_id', $employee?->id)->where('status', 'Contacted')->count(),
            'In Progress' => Lead::where('employee_id', $employee?->id)->where('status', 'In Progress')->count(),
            'Converted' => Lead::where('employee_id', $employee?->id)->where('status', 'Converted')->count(),
            'Lost' => Lead::where('employee_id', $employee?->id)->where('status', 'Lost')->count(),
        ];

        return view('employee.leads', compact('employee', 'leads', 'stageCounts'));
    }

    public function showLead($id)
    {
        $employee = $this->getAuthEmployee();
        $lead = Lead::with(['category', 'partner', 'followUps.user'])->findOrFail($id);

        // IDOR check
        if ($lead->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to lead. You are only permitted to view leads assigned to your queue.');
        }

        return response()->json([
            'id' => $lead->id,
            'lead_code' => $lead->lead_code,
            'full_name' => $lead->full_name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'city' => $lead->city,
            'employment_type' => $lead->employment_type,
            'monthly_income' => $lead->monthly_income,
            'requested_amount' => $lead->requested_amount,
            'status' => $lead->status,
            'remarks' => $lead->remarks,
            'category' => $lead->category?->name,
            'partner' => $lead->partner?->company_name ?? $lead->partner?->user?->name,
            'follow_ups' => $lead->followUps,
            'created_at' => $lead->created_at->format('d M Y, h:i A'),
        ]);
    }

    public function updateLead(Request $request, $id)
    {
        $employee = $this->getAuthEmployee();
        $lead = Lead::findOrFail($id);

        // IDOR check
        if ($lead->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. This lead is assigned to another officer.');
        }

        $request->validate([
            'status' => 'required|string|in:New,Contacted,In Progress,Converted,Lost',
            'remarks' => 'nullable|string|max:1000',
            'follow_up_date' => 'nullable|date',
            'follow_up_type' => 'nullable|string|in:Call,Email,Meeting,Document Collection,WhatsApp',
        ]);

        $oldStatus = $lead->status;
        $lead->status = $request->status;
        if ($request->filled('remarks')) {
            $lead->remarks = $request->remarks;
        }
        $lead->save();

        // Create follow-up record if requested
        if ($request->filled('follow_up_date')) {
            FollowUp::create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id(),
                'follow_up_date' => $request->follow_up_date,
                'follow_up_type' => $request->input('follow_up_type', 'Call'),
                'remarks' => $request->remarks ?? "Follow-up scheduled from Lead #{$lead->lead_code}",
                'status' => 'Pending',
            ]);
        }

        // Log status change
        StatusChangeHistory::create([
            'record_type' => 'lead',
            'record_id' => $lead->id,
            'reference_no' => $lead->lead_code,
            'module' => 'employee_leads',
            'previous_status' => $oldStatus,
            'new_status' => $lead->status,
            'changed_by' => Auth::id(),
            'user_role' => 'employee',
            'change_reason' => $request->remarks ?? "Status updated by employee to {$lead->status}",
        ]);

        return back()->with('success', "Lead #{$lead->lead_code} updated successfully.");
    }

    // =========================================================================
    // 3. LOAN APPLICATION MANAGEMENT
    // =========================================================================
    public function applications(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $query = LoanApplication::with(['customer.user', 'product', 'lender', 'documents'])
            ->where('employee_id', $employee?->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('application_no', 'LIKE', "%{$s}%")
                    ->orWhereHas('customer.user', function ($qu) use ($s) {
                        $qu->where('name', 'LIKE', "%{$s}%")
                            ->orWhere('phone', 'LIKE', "%{$s}%")
                            ->orWhere('email', 'LIKE', "%{$s}%");
                    });
            });
        }

        $applications = $query->latest()->paginate(15)->withQueryString();

        $stageCounts = [
            'all' => LoanApplication::where('employee_id', $employee?->id)->count(),
            'Submitted' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Submitted')->count(),
            'Under Verification' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Under Verification')->count(),
            'Documents Pending' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Documents Pending')->count(),
            'Underwriter Review' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Underwriter Review')->count(),
            'Sanctioned' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Sanctioned')->count(),
            'Disbursed' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Disbursed')->count(),
            'Rejected' => LoanApplication::where('employee_id', $employee?->id)->where('status', 'Rejected')->count(),
        ];

        return view('employee.applications', compact('employee', 'applications', 'stageCounts'));
    }

    public function showApplication($id)
    {
        $employee = $this->getAuthEmployee();
        $application = LoanApplication::with([
            'customer.user',
            'customer.documents',
            'product',
            'lender',
            'documents',
            'statusHistory',
            'notes.user',
            'sanction',
            'disbursement'
        ])->findOrFail($id);

        // IDOR Check
        if ($application->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access. You are only permitted to process loan applications assigned to your desk.');
        }

        return view('employee.application-detail', compact('application', 'employee'));
    }

    public function updateApplicationStatus(Request $request, $id)
    {
        $employee = $this->getAuthEmployee();
        $application = LoanApplication::findOrFail($id);

        // IDOR Check
        if ($application->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. This application is assigned to another officer.');
        }

        $request->validate([
            'status' => 'required|string|in:Submitted,Documents Pending,Under Verification,Underwriter Review,Queries Raised,Recommended for Sanction,Sanctioned,Rejected,Disbursed',
            'remarks' => 'nullable|string|max:1000',
            'sanctioned_amount' => 'nullable|numeric|min:0',
            'interest_rate' => 'nullable|numeric|min:0|max:50',
            'tenure_months' => 'nullable|integer|min:1|max:360',
        ]);

        $oldStatus = $application->status;
        $newStatus = $request->status;

        // STRICT FINANCIAL SAFETY RULE:
        // Employees CANNOT independently mark an application as Disbursed.
        // Disbursement is strictly restricted to Finance Officers and System Admins via maker-checker workflow.
        if ($newStatus === 'Disbursed') {
            return back()->with('error', 'Financial Policy Restriction: Loan Disbursement cannot be initiated from the staff workspace. Disbursement and fund release require Finance Department authorization and banking reconciliation.');
        }

        $updates = ['status' => $newStatus];
        if ($request->filled('remarks')) {
            $updates['remarks'] = $request->remarks;
        }

        if ($newStatus === 'Sanctioned') {
            $updates['sanctioned_at'] = now();
            if ($request->filled('sanctioned_amount')) {
                $updates['sanctioned_amount'] = $request->sanctioned_amount;
            } else {
                $updates['sanctioned_amount'] = $application->requested_amount;
            }
            if ($request->filled('interest_rate')) {
                $updates['interest_rate'] = $request->interest_rate;
            }
            if ($request->filled('tenure_months')) {
                $updates['tenure_months'] = $request->tenure_months;
            }
        }

        $application->update($updates);

        // Record stage transition history
        if (method_exists($application, 'statusHistory')) {
            $application->statusHistory()->create([
                'from_status' => $oldStatus,
                'to_status' => $newStatus,
                'remarks' => $request->remarks ?? "Stage updated to {$newStatus}",
                'updated_by' => Auth::id(),
            ]);
        }

        StatusChangeHistory::create([
            'record_type' => 'loan_application',
            'record_id' => $application->id,
            'reference_no' => $application->application_no,
            'module' => 'employee_application_processing',
            'previous_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => Auth::id(),
            'user_role' => 'employee',
            'change_reason' => $request->remarks ?? "Application status transitioned to {$newStatus}",
        ]);

        return back()->with('success', "Application #{$application->application_no} status transitioned to '{$newStatus}' successfully.");
    }

    public function addNote(Request $request, $id)
    {
        $employee = $this->getAuthEmployee();
        $application = LoanApplication::findOrFail($id);

        if ($application->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'note' => 'required|string|max:2000',
            'is_internal' => 'nullable|boolean',
        ]);

        ApplicationNote::create([
            'application_id' => $application->id,
            'user_id' => Auth::id(),
            'note' => $request->note,
            'is_internal' => $request->boolean('is_internal', true),
        ]);

        return back()->with('success', 'Operational case note added successfully.');
    }

    // =========================================================================
    // 4. FOLLOW-UP MANAGEMENT
    // =========================================================================
    public function followups(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $user = Auth::user();

        $tab = $request->input('tab', 'today');

        $query = FollowUp::with(['lead', 'application.customer.user'])
            ->where('user_id', $user->id);

        if ($tab === 'today') {
            $query->where('status', 'Pending')->whereDate('follow_up_date', now()->toDateString());
        } elseif ($tab === 'upcoming') {
            $query->where('status', 'Pending')->whereDate('follow_up_date', '>', now()->toDateString());
        } elseif ($tab === 'overdue') {
            $query->where('status', 'Pending')->whereDate('follow_up_date', '<', now()->toDateString());
        } elseif ($tab === 'completed') {
            $query->where('status', 'Completed');
        }

        if ($request->filled('type')) {
            $query->where('follow_up_type', $request->type);
        }

        $followups = $query->orderBy('follow_up_date', 'asc')->paginate(15)->withQueryString();

        $counts = [
            'today' => FollowUp::where('user_id', $user->id)->where('status', 'Pending')->whereDate('follow_up_date', now()->toDateString())->count(),
            'upcoming' => FollowUp::where('user_id', $user->id)->where('status', 'Pending')->whereDate('follow_up_date', '>', now()->toDateString())->count(),
            'overdue' => FollowUp::where('user_id', $user->id)->where('status', 'Pending')->whereDate('follow_up_date', '<', now()->toDateString())->count(),
            'completed' => FollowUp::where('user_id', $user->id)->where('status', 'Completed')->count(),
        ];

        // Assigned leads and applications for quick follow-up modal
        $myLeads = Lead::where('employee_id', $employee?->id)->select('id', 'lead_code', 'full_name')->get();
        $myApps = LoanApplication::where('employee_id', $employee?->id)->select('id', 'application_no')->get();

        return view('employee.followups', compact('employee', 'followups', 'counts', 'tab', 'myLeads', 'myApps'));
    }

    public function storeFollowup(Request $request)
    {
        $employee = $this->getAuthEmployee();

        $request->validate([
            'lead_id' => 'nullable|exists:leads,id',
            'application_id' => 'nullable|exists:loan_applications,id',
            'follow_up_date' => 'required|date',
            'follow_up_type' => 'required|string|in:Call,Email,Meeting,Document Collection,WhatsApp',
            'remarks' => 'required|string|max:1000',
        ]);

        // Guard against creating follow-up on unassigned entities
        if ($request->filled('lead_id')) {
            $lead = Lead::findOrFail($request->lead_id);
            if ($lead->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized. Lead is not assigned to you.');
            }
        }

        if ($request->filled('application_id')) {
            $app = LoanApplication::findOrFail($request->application_id);
            if ($app->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized. Loan application is not assigned to you.');
            }
        }

        FollowUp::create([
            'lead_id' => $request->lead_id,
            'application_id' => $request->application_id,
            'user_id' => Auth::id(),
            'follow_up_date' => $request->follow_up_date,
            'follow_up_type' => $request->follow_up_type,
            'remarks' => $request->remarks,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Follow-up scheduled successfully.');
    }

    public function completeFollowup(Request $request, $id)
    {
        $followup = FollowUp::findOrFail($id);

        // IDOR Check
        if ($followup->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to follow-up item.');
        }

        $request->validate([
            'outcome_remarks' => 'nullable|string|max:1000',
        ]);

        $remarks = $followup->remarks;
        if ($request->filled('outcome_remarks')) {
            $remarks .= " | Resolution: " . $request->outcome_remarks;
        }

        $followup->update([
            'status' => 'Completed',
            'remarks' => $remarks,
        ]);

        return back()->with('success', 'Follow-up marked as Completed.');
    }

    public function rescheduleFollowup(Request $request, $id)
    {
        $followup = FollowUp::findOrFail($id);

        if ($followup->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'follow_up_date' => 'required|date|after_or_equal:today',
            'reason' => 'nullable|string|max:500',
        ]);

        $remarks = $followup->remarks;
        if ($request->filled('reason')) {
            $remarks .= " [Rescheduled: {$request->reason}]";
        }

        $followup->update([
            'follow_up_date' => $request->follow_up_date,
            'remarks' => $remarks,
            'status' => 'Pending',
        ]);

        return back()->with('success', "Follow-up rescheduled to {$request->follow_up_date}.");
    }

    // =========================================================================
    // 5. DOCUMENT VERIFICATION DESK
    // =========================================================================
    public function documents(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;

        $query = ApplicationDocument::with(['application.customer.user', 'application.product', 'verifier'])
            ->whereHas('application', function ($q) use ($empId) {
                $q->where('employee_id', $empId);
            });

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('document_type', $request->type);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('document_name', 'LIKE', "%{$s}%")
                    ->orWhere('document_type', 'LIKE', "%{$s}%")
                    ->orWhereHas('application', function ($qu) use ($s) {
                        $qu->where('application_no', 'LIKE', "%{$s}%")
                            ->orWhereHas('customer.user', function ($quu) use ($s) {
                                $quu->where('name', 'LIKE', "%{$s}%");
                            });
                    });
            });
        }

        $documents = $query->latest()->paginate(15)->withQueryString();

        $statusCounts = [
            'all' => ApplicationDocument::whereHas('application', function ($q) use ($empId) {
                $q->where('employee_id', $empId);
            })->count(),
            'Pending' => ApplicationDocument::whereHas('application', function ($q) use ($empId) {
                $q->where('employee_id', $empId);
            })->where('verification_status', 'Pending')->count(),
            'Verified' => ApplicationDocument::whereHas('application', function ($q) use ($empId) {
                $q->where('employee_id', $empId);
            })->whereIn('verification_status', ['Verified', 'Approved'])->count(),
            'Rejected' => ApplicationDocument::whereHas('application', function ($q) use ($empId) {
                $q->where('employee_id', $empId);
            })->where('verification_status', 'Rejected')->count(),
        ];

        return view('employee.documents', compact('employee', 'documents', 'statusCounts'));
    }

    public function verifyDocument(Request $request, $id)
    {
        $employee = $this->getAuthEmployee();
        $doc = ApplicationDocument::with('application')->findOrFail($id);

        // IDOR Check
        if ($doc->application && $doc->application->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to document verification.');
        }

        $request->validate([
            'status' => 'required|in:Verified,Approved,Rejected',
            'rejection_reason' => 'required_if:status,Rejected|nullable|string|max:1000',
        ]);

        $finalStatus = ($request->status === 'Approved') ? 'Verified' : $request->status;

        $doc->update([
            'verification_status' => $finalStatus,
            'rejection_reason' => ($finalStatus === 'Rejected') ? $request->rejection_reason : null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Audit Trail
        StatusChangeHistory::create([
            'record_type' => 'application_document',
            'record_id' => $doc->id,
            'reference_no' => $doc->document_name,
            'module' => 'employee_document_verification',
            'previous_status' => 'Pending',
            'new_status' => $finalStatus,
            'changed_by' => Auth::id(),
            'user_role' => 'employee',
            'change_reason' => ($finalStatus === 'Rejected')
                ? "Document rejected: {$request->rejection_reason}"
                : "Document verified & authenticated by staff officer.",
        ]);

        return back()->with('success', "Document '{$doc->document_name}' has been marked as {$finalStatus}.");
    }

    // =========================================================================
    // 6. CUSTOMER MANAGEMENT
    // =========================================================================
    public function customers(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;

        // Fetch customers associated with employee's assigned loan applications
        $customerIds = LoanApplication::where('employee_id', $empId)->pluck('customer_id')->unique()->filter();

        $query = Customer::with(['user', 'applications' => function ($q) use ($empId) {
            $q->where('employee_id', $empId);
        }])->whereIn('id', $customerIds);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('city', 'LIKE', "%{$s}%")
                    ->orWhere('pan_number', 'LIKE', "%{$s}%")
                    ->orWhereHas('user', function ($qu) use ($s) {
                        $qu->where('name', 'LIKE', "%{$s}%")
                            ->orWhere('email', 'LIKE', "%{$s}%")
                            ->orWhere('phone', 'LIKE', "%{$s}%");
                    });
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('employee.customers', compact('employee', 'customers'));
    }

    public function showCustomer($id)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;

        $customer = Customer::with(['user', 'applications' => function ($q) use ($empId) {
            $q->where('employee_id', $empId)->with(['product', 'lender']);
        }, 'documents'])->findOrFail($id);

        // IDOR Check: Ensure customer belongs to this employee's assigned applications
        $hasAccess = LoanApplication::where('employee_id', $empId)->where('customer_id', $customer->id)->exists();
        if (!$hasAccess && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to customer record. This customer has no active cases assigned to your desk.');
        }

        return view('employee.customer-detail', compact('employee', 'customer'));
    }

    // =========================================================================
    // 7. TASK MANAGEMENT
    // =========================================================================
    public function tasks(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;

        $query = EmployeeTask::with(['lead', 'application', 'assigner'])
            ->where('employee_id', $empId);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('title', 'LIKE', "%{$s}%")
                    ->orWhere('description', 'LIKE', "%{$s}%");
            });
        }

        $tasks = $query->orderBy('due_date', 'asc')->paginate(15)->withQueryString();

        $counts = [
            'all' => EmployeeTask::where('employee_id', $empId)->count(),
            'Pending' => EmployeeTask::where('employee_id', $empId)->where('status', 'Pending')->count(),
            'In Progress' => EmployeeTask::where('employee_id', $empId)->where('status', 'In Progress')->count(),
            'Completed' => EmployeeTask::where('employee_id', $empId)->where('status', 'Completed')->count(),
            'Overdue' => EmployeeTask::where('employee_id', $empId)->where('status', 'Pending')->whereDate('due_date', '<', now()->toDateString())->count(),
        ];

        $myLeads = Lead::where('employee_id', $empId)->select('id', 'lead_code', 'full_name')->get();
        $myApps = LoanApplication::where('employee_id', $empId)->select('id', 'application_no')->get();

        return view('employee.tasks', compact('employee', 'tasks', 'counts', 'myLeads', 'myApps'));
    }

    public function storeTask(Request $request)
    {
        $employee = $this->getAuthEmployee();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'task_type' => 'required|string|in:Verification,Follow-up,Underwriting,Documentation,Customer Contact,General',
            'priority' => 'required|string|in:High,Medium,Normal,Low',
            'due_date' => 'required|date',
            'lead_id' => 'nullable|exists:leads,id',
            'application_id' => 'nullable|exists:loan_applications,id',
        ]);

        // IDOR check for linked lead / application
        if ($request->filled('lead_id')) {
            $lead = Lead::findOrFail($request->lead_id);
            if ($lead->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized.');
            }
        }
        if ($request->filled('application_id')) {
            $app = LoanApplication::findOrFail($request->application_id);
            if ($app->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized.');
            }
        }

        EmployeeTask::create([
            'employee_id' => $employee->id,
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'task_type' => $request->task_type,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'status' => 'Pending',
            'lead_id' => $request->lead_id,
            'application_id' => $request->application_id,
            'assigned_by' => Auth::id(),
        ]);

        return back()->with('success', 'Work task added successfully.');
    }

    public function updateTaskStatus(Request $request, $id)
    {
        $employee = $this->getAuthEmployee();
        $task = EmployeeTask::findOrFail($id);

        if ($task->employee_id !== $employee?->id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to task.');
        }

        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
            'completion_remarks' => 'nullable|string|max:1000',
        ]);

        $updates = ['status' => $request->status];
        if ($request->filled('completion_remarks')) {
            $updates['completion_remarks'] = $request->completion_remarks;
        }

        if ($request->status === 'Completed') {
            $updates['completed_at'] = now();
        }

        $task->update($updates);

        return back()->with('success', "Task status updated to {$request->status}.");
    }

    // =========================================================================
    // 8. ATTENDANCE & WORK LOG
    // =========================================================================
    public function attendance(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;

        $today = now()->toDateString();
        $todayAttendance = EmployeeAttendance::where('employee_id', $empId)
            ->where('date', $today)
            ->first();

        // Monthly records
        $currentMonth = $request->input('month', now()->format('Y-m'));
        [$year, $month] = explode('-', $currentMonth);

        $attendances = EmployeeAttendance::where('employee_id', $empId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->get();

        // Attendance stats for selected month
        $stats = [
            'present_days' => $attendances->whereIn('status', ['Present', 'Completed'])->count(),
            'late_days' => $attendances->where('status', 'Late')->count(),
            'half_days' => $attendances->where('status', 'Half Day')->count(),
            'total_hours' => round($attendances->sum('total_hours'), 1),
            'avg_daily_hours' => ($attendances->count() > 0) ? round($attendances->sum('total_hours') / $attendances->count(), 1) : 0,
        ];

        return view('employee.attendance', compact('employee', 'todayAttendance', 'attendances', 'stats', 'currentMonth'));
    }

    public function checkIn(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;
        $today = now()->toDateString();

        $existing = EmployeeAttendance::where('employee_id', $empId)->where('date', $today)->first();
        if ($existing && $existing->check_in_at !== null) {
            return back()->with('error', "Duplicate check-in blocked: You already checked in today at {$existing->check_in_at->format('h:i A')}.");
        }

        $now = now();
        $status = ($now->format('H:i') > '10:15') ? 'Late' : 'Present';

        EmployeeAttendance::updateOrCreate(
            ['employee_id' => $empId, 'date' => $today],
            [
                'user_id' => Auth::id(),
                'check_in_at' => $now,
                'check_in_ip' => $request->ip(),
                'status' => $status,
            ]
        );

        return back()->with('success', "Good day, {$employee->user?->name}! Morning Check-In recorded at {$now->format('h:i A')} ({$status}).");
    }

    public function checkOut(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;
        $today = now()->toDateString();

        $record = EmployeeAttendance::where('employee_id', $empId)->where('date', $today)->first();
        if (!$record || !$record->check_in_at) {
            return back()->with('error', 'You must check-in first before submitting check-out.');
        }

        if ($record->check_out_at !== null) {
            return back()->with('error', "You have already completed check-out today at {$record->check_out_at->format('h:i A')}.");
        }

        $now = now();
        $diffMinutes = $record->check_in_at->diffInMinutes($now);
        $totalHours = round($diffMinutes / 60, 2);

        $finalStatus = ($totalHours < 4.0) ? 'Half Day' : 'Completed';

        $record->update([
            'check_out_at' => $now,
            'check_out_ip' => $request->ip(),
            'total_hours' => $totalHours,
            'status' => $finalStatus,
        ]);

        return back()->with('success', "Evening Check-Out recorded at {$now->format('h:i A')}. Total logged duration: {$totalHours} hours ({$finalStatus}).");
    }

    public function storeWorkLog(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;
        $today = now()->toDateString();

        $request->validate([
            'work_summary' => 'required|string|max:2000',
        ]);

        $record = EmployeeAttendance::firstOrCreate(
            ['employee_id' => $empId, 'date' => $today],
            [
                'user_id' => Auth::id(),
                'status' => 'Present',
            ]
        );

        $record->update([
            'work_summary' => $request->work_summary,
        ]);

        return back()->with('success', 'Daily operational work summary submitted successfully.');
    }

    // =========================================================================
    // 9. PERFORMANCE TRACKING
    // =========================================================================
    public function performance()
    {
        $employee = $this->getAuthEmployee();
        $empId = $employee?->id;
        $userId = Auth::id();

        // Real-time Operational Statistics
        $totalLeads = Lead::where('employee_id', $empId)->count();
        $convertedLeads = Lead::where('employee_id', $empId)->where('status', 'Converted')->count();
        $leadConversionRate = ($totalLeads > 0) ? round(($convertedLeads / $totalLeads) * 100, 1) : 0;

        $totalApps = LoanApplication::where('employee_id', $empId)->count();
        $sanctionedApps = LoanApplication::where('employee_id', $empId)->whereIn('status', ['Sanctioned', 'Disbursed'])->count();
        $disbursedVolume = LoanApplication::where('employee_id', $empId)->where('status', 'Disbursed')->sum('disbursed_amount');

        $verifiedDocsCount = ApplicationDocument::where('verified_by', $userId)->count();

        $totalFollowUps = FollowUp::where('user_id', $userId)->count();
        $completedFollowUps = FollowUp::where('user_id', $userId)->where('status', 'Completed')->count();
        $followUpCompletionRate = ($totalFollowUps > 0) ? round(($completedFollowUps / $totalFollowUps) * 100, 1) : 0;

        // Formal Performance Reviews from Admin / Manager
        $reviews = PerformanceReview::with(['reviewer'])
            ->where('employee_id', $empId)
            ->latest()
            ->get();

        $metrics = [
            'rating' => $employee->performance_rating ?? 4.50,
            'total_leads' => $totalLeads,
            'converted_leads' => $convertedLeads,
            'conversion_rate' => $leadConversionRate,
            'total_apps' => $totalApps,
            'sanctioned_apps' => $sanctionedApps,
            'disbursed_volume' => $disbursedVolume,
            'verified_docs' => $verifiedDocsCount,
            'total_followups' => $totalFollowUps,
            'completed_followups' => $completedFollowUps,
            'followup_rate' => $followUpCompletionRate,
        ];

        return view('employee.performance', compact('employee', 'metrics', 'reviews'));
    }

    // =========================================================================
    // 10. NOTIFICATIONS
    // =========================================================================
    public function notifications(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $user = Auth::user();

        $query = SystemNotificationRecipient::with('notification')
            ->where('user_id', $user->id);

        if ($request->input('filter') === 'unread') {
            $query->whereNull('read_at');
        }

        $notifications = $query->latest()->paginate(15)->withQueryString();
        $unreadCount = SystemNotificationRecipient::where('user_id', $user->id)->whereNull('read_at')->count();

        return view('employee.notifications', compact('employee', 'notifications', 'unreadCount'));
    }

    public function markNotificationAsRead($id)
    {
        $item = SystemNotificationRecipient::where('user_id', Auth::id())->findOrFail($id);
        $item->update(['read_at' => now(), 'status' => 'read']);

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllNotificationsAsRead()
    {
        SystemNotificationRecipient::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'status' => 'read']);

        return back()->with('success', 'All notifications marked as read.');
    }

    // =========================================================================
    // 11. PROFILE MANAGEMENT
    // =========================================================================
    public function profile()
    {
        $employee = $this->getAuthEmployee();
        $user = Auth::user();

        return view('employee.profile', compact('employee', 'user'));
    }

    public function updateProfile(Request $request)
    {
        $employee = $this->getAuthEmployee();
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'address' => 'nullable|string|max:500',
        ]);

        // User personal updates
        $user->name = $request->name;
        if ($request->filled('phone')) {
            $user->phone = $request->phone;
        }
        $user->save();

        // Employee address update
        if ($request->has('address')) {
            $employee->address = $request->address;
            $employee->save();
        }

        return back()->with('success', 'Profile information updated successfully.');
    }

    // =========================================================================
    // 12. SECURITY SETTINGS
    // =========================================================================
    public function security()
    {
        $employee = $this->getAuthEmployee();
        $user = Auth::user();

        return view('employee.security', compact('employee', 'user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password successfully changed and secured.');
    }
}
