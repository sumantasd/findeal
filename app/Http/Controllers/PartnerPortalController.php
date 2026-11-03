<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LoanApplication;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\LoanCategory;
use App\Models\LoanProduct;
use App\Models\Customer;
use App\Models\User;
use App\Models\PartnerKyc;
use App\Models\FollowUp;
use App\Models\ApplicationDocument;
use App\Models\ApplicationStatusHistory;
use App\Models\ApplicationNote;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PartnerPortalController extends Controller
{
    /**
     * Get authenticated Partner model with IDOR protection.
     */
    private function getPartner()
    {
        $partner = Auth::user()->partner;
        if (!$partner) {
            abort(403, 'DSA / Partner profile not found.');
        }
        return $partner;
    }

    /**
     * DSA Dashboard with full metrics & recent activity.
     */
    public function dashboard()
    {
        $partner = $this->getPartner();

        // Lead metrics
        $totalLeads = $partner->leads()->count();
        $newLeads = $partner->leads()->where('status', 'New')->count();
        $contactedLeads = $partner->leads()->where('status', 'Contacted')->count();
        $followUpLeads = $partner->leads()->where('status', 'Follow-up')->count();
        $convertedLeads = $partner->leads()->where('status', 'Converted')->count();

        // Application metrics
        $totalApps = $partner->applications()->count();
        $pendingApps = $partner->applications()->whereIn('status', ['Submitted', 'Pending', 'In Progress'])->count();
        $verificationApps = $partner->applications()->where('status', 'Under Verification')->count();
        $queryApps = $partner->applications()->where('status', 'Query Raised')->count();
        $sanctionedApps = $partner->applications()->where('status', 'Sanctioned')->count();
        $rejectedApps = $partner->applications()->where('status', 'Rejected')->count();
        $disbursedApps = $partner->applications()->where('status', 'Disbursed')->count();

        // Financial & Earnings metrics
        $totalDisbursedAmount = $partner->applications()->where('status', 'Disbursed')->sum('disbursed_amount');
        $totalCommission = $partner->commissions()->sum('partner_commission');
        $pendingCommission = $partner->commissions()->where('status', 'Pending')->sum('partner_commission');
        $approvedCommission = $partner->commissions()->where('status', 'Approved')->sum('partner_commission');
        $paidCommission = $partner->commissions()->where('status', 'Paid')->sum('partner_commission');
        $pendingPayout = $partner->payouts()->where('status', 'Pending')->sum('amount');
        $paidPayout = $partner->payouts()->where('status', 'Paid')->sum('amount');

        // Recent Activity Lists
        $recentLeads = $partner->leads()->with('category')->latest()->take(5)->get();
        $recentApplications = $partner->applications()->with(['customer.user', 'product', 'lender'])->latest()->take(5)->get();
        $recentCommissions = $partner->commissions()->with(['application.customer.user', 'application.lender'])->latest()->take(5)->get();
        $recentPayouts = $partner->payouts()->latest()->take(5)->get();

        // Upcoming follow-ups
        $upcomingFollowUps = FollowUp::whereIn('lead_id', $partner->leads()->pluck('id'))
            ->where('status', 'Pending')
            ->orderBy('follow_up_date', 'asc')
            ->take(5)
            ->get();

        return view('partner.dashboard', compact(
            'partner', 'totalLeads', 'newLeads', 'contactedLeads', 'followUpLeads', 'convertedLeads',
            'totalApps', 'pendingApps', 'verificationApps', 'queryApps', 'sanctionedApps', 'rejectedApps', 'disbursedApps',
            'totalDisbursedAmount', 'totalCommission', 'pendingCommission', 'approvedCommission', 'paidCommission',
            'pendingPayout', 'paidPayout', 'recentLeads', 'recentApplications', 'recentCommissions', 'recentPayouts', 'upcomingFollowUps'
        ));
    }

    /**
     * List DSA Leads with filters.
     */
    public function leads(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->leads()->with(['category', 'followUps'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('loan_category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('lead_code', 'like', "%{$s}%");
            });
        }

        $leads = $query->paginate(15);
        $categories = LoanCategory::where('is_active', true)->get();

        return view('partner.leads', compact('partner', 'leads', 'categories'));
    }

    /**
     * Store new lead.
     */
    public function storeLead(Request $request)
    {
        $partner = $this->getPartner();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'city' => 'nullable|string|max:100',
            'loan_category_id' => 'required|exists:loan_categories,id',
            'requested_amount' => 'required|numeric|min:10000',
            'employment_type' => 'required|string',
            'monthly_income' => 'required|numeric',
            'remarks' => 'nullable|string',
        ]);

        $leadCode = 'FLD-DSA-' . rand(10000, 99999);

        Lead::create(array_merge($validated, [
            'lead_code' => $leadCode,
            'source' => 'Partner Portal',
            'partner_id' => $partner->id,
            'status' => 'New',
        ]));

        return back()->with('success', "Lead #{$leadCode} created successfully under your DSA portal!");
    }

    /**
     * View Lead detail with IDOR protection.
     */
    public function showLead($id)
    {
        $partner = $this->getPartner();
        $lead = $partner->leads()->with(['category', 'followUps.user'])->findOrFail($id);
        $categories = LoanCategory::where('is_active', true)->get();

        return view('partner.lead-detail', compact('partner', 'lead', 'categories'));
    }

    /**
     * Edit Lead view with IDOR protection.
     */
    public function editLead($id)
    {
        $partner = $this->getPartner();
        $lead = $partner->leads()->with('category')->findOrFail($id);
        $categories = LoanCategory::where('is_active', true)->get();

        return view('partner.lead-edit', compact('partner', 'lead', 'categories'));
    }

    /**
     * Update Lead info with IDOR protection.
     */
    public function updateLead(Request $request, $id)
    {
        $partner = $this->getPartner();
        $lead = $partner->leads()->findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'city' => 'nullable|string|max:100',
            'loan_category_id' => 'required|exists:loan_categories,id',
            'requested_amount' => 'required|numeric|min:10000',
            'employment_type' => 'required|string',
            'monthly_income' => 'required|numeric',
            'remarks' => 'nullable|string',
        ]);

        $lead->update($validated);

        return redirect()->route('partner.leads.show', $lead->id)->with('success', 'Lead details updated successfully!');
    }

    /**
     * Update Lead status and log history.
     */
    public function updateLeadStatus(Request $request, $id)
    {
        $partner = $this->getPartner();
        $lead = $partner->leads()->findOrFail($id);

        $request->validate([
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $oldStatus = $lead->status;
        $lead->status = $request->status;
        if ($request->filled('remarks')) {
            $lead->remarks = $lead->remarks ? ($lead->remarks . "\n[" . now()->format('Y-m-d H:i') . "] Status: " . $request->status . " - " . $request->remarks) : $request->remarks;
        }
        $lead->save();

        if ($request->filled('remarks')) {
            FollowUp::create([
                'lead_id' => $lead->id,
                'user_id' => Auth::id(),
                'follow_up_date' => now(),
                'follow_up_type' => 'Status Change',
                'remarks' => "Status changed from {$oldStatus} to {$request->status}: " . $request->remarks,
                'status' => 'Completed',
            ]);
        }

        return back()->with('success', "Lead status updated to {$request->status}!");
    }

    /**
     * Schedule a follow-up for a lead.
     */
    public function storeLeadFollowUp(Request $request, $id)
    {
        $partner = $this->getPartner();
        $lead = $partner->leads()->findOrFail($id);

        $request->validate([
            'follow_up_date' => 'required|date',
            'follow_up_type' => 'required|string',
            'remarks' => 'required|string',
        ]);

        FollowUp::create([
            'lead_id' => $lead->id,
            'user_id' => Auth::id(),
            'follow_up_date' => $request->follow_up_date,
            'follow_up_type' => $request->follow_up_type,
            'remarks' => $request->remarks,
            'status' => 'Pending',
        ]);

        $lead->update(['status' => 'Follow-up']);

        return back()->with('success', 'Follow-up scheduled successfully!');
    }

    /**
     * Convert Lead to Customer.
     */
    public function convertLeadToCustomer(Request $request, $id)
    {
        $partner = $this->getPartner();
        $lead = $partner->leads()->findOrFail($id);

        DB::beginTransaction();
        try {
            // Check existing user by email or phone
            $user = User::where('email', $lead->email)->orWhere('phone', $lead->phone)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $lead->full_name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                    'role' => 'customer',
                    'status' => 'active',
                    'password' => Hash::make('Findeal@2026!'),
                ]);
            }

            // Check existing customer
            $customer = Customer::where('user_id', $user->id)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'city' => $lead->city,
                    'employment_type' => $lead->employment_type,
                    'monthly_income' => $lead->monthly_income,
                    'status' => 'Active',
                ]);
            }

            $lead->update(['status' => 'Converted']);

            DB::commit();

            return redirect()->route('partner.applications.apply', ['customer_id' => $customer->id, 'lead_id' => $lead->id])
                ->with('success', "Lead converted to Customer successfully! You can now submit a loan application for {$user->name}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to convert lead: ' . $e->getMessage());
        }
    }

    /**
     * DSA Loan Applications list with filters.
     */
    public function applications(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->applications()->with(['customer.user', 'product', 'lender', 'documents'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('application_no', 'like', "%{$s}%")
                  ->orWhereHas('customer.user', function($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%");
                  });
            });
        }

        $applications = $query->paginate(15);
        $categories = LoanCategory::where('is_active', true)->get();

        return view('partner.applications', compact('partner', 'applications', 'categories'));
    }

    /**
     * Apply for Loan form.
     */
    public function showApplyForm(Request $request)
    {
        $partner = $this->getPartner();
        $categories = LoanCategory::where('is_active', true)->get();
        $products = LoanProduct::where('is_active', true)->get();
        
        $customer = null;
        if ($request->filled('customer_id')) {
            $customer = Customer::with('user')->find($request->customer_id);
        }

        $lead = null;
        if ($request->filled('lead_id')) {
            $lead = $partner->leads()->find($request->lead_id);
        }

        // Get all customers linked to this partner's leads/applications
        $partnerCustomerIds = LoanApplication::where('partner_id', $partner->id)->pluck('customer_id')->toArray();
        $leadEmails = $partner->leads()->pluck('email')->toArray();
        $leadPhones = $partner->leads()->pluck('phone')->toArray();
        $userCustomerIds = Customer::whereHas('user', function($q) use ($leadEmails, $leadPhones) {
            $q->whereIn('email', $leadEmails)->orWhereIn('phone', $leadPhones);
        })->pluck('id')->toArray();

        $allCustomerIds = array_unique(array_merge($partnerCustomerIds, $userCustomerIds));
        $customers = Customer::with('user')->whereIn('id', $allCustomerIds)->orWhere('id', $customer?->id)->get();

        return view('partner.apply', compact('partner', 'categories', 'products', 'customer', 'lead', 'customers'));
    }

    /**
     * Store new Loan Application and auto-generate Document Checklist Engine items.
     */
    public function storeApplication(Request $request)
    {
        $partner = $this->getPartner();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'category_id' => 'required|exists:loan_categories,id',
            'product_id' => 'nullable|exists:loan_products,id',
            'requested_amount' => 'required|numeric|min:10000',
            'tenure_months' => 'required|integer|min:3|max:360',
            'remarks' => 'nullable|string',
        ]);

        $appNo = 'APP-' . date('Y') . '-' . rand(100000, 999999);
        $action = $request->input('action', 'submit');
        $isDraft = ($action === 'draft');
        $status = $isDraft ? 'Draft' : 'Draft'; // Initially Draft until documents are verified / submitted

        // Collect loan-type specific dynamic fields into loan_details array
        $exceptKeys = ['_token', 'customer_id', 'category_id', 'product_id', 'requested_amount', 'tenure_months', 'remarks', 'action'];
        $rawLoanDetails = $request->except($exceptKeys);
        $loanDetails = array_filter($rawLoanDetails, fn($value) => $value !== null && $value !== '');

        DB::beginTransaction();
        try {
            $application = LoanApplication::create([
                'application_no' => $appNo,
                'customer_id' => $validated['customer_id'],
                'partner_id' => $partner->id,
                'category_id' => $validated['category_id'],
                'product_id' => $validated['product_id'] ?? null,
                'requested_amount' => $validated['requested_amount'],
                'tenure_months' => $validated['tenure_months'],
                'status' => $status,
                'remarks' => $validated['remarks'] ?? null,
                'loan_details' => array_filter($loanDetails),
                'submitted_at' => null,
            ]);

            // Create initial status history entry
            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => null,
                'to_status' => $status,
                'remarks' => $isDraft ? 'Application created as Draft' : 'Application created by DSA Partner',
                'updated_by' => Auth::id(),
            ]);

            // AUTOMATIC DYNAMIC DOCUMENT CHECKLIST ENGINE
            $documentChecklist = \App\Services\LoanEngineService::getDocumentChecklist($validated['category_id'], $validated['product_id'] ?? null);

            foreach ($documentChecklist as $docName) {
                ApplicationDocument::create([
                    'application_id' => $application->id,
                    'customer_id' => $application->customer_id,
                    'document_type' => $docName,
                    'document_name' => $docName,
                    'file_path' => '',
                    'verification_status' => 'Pending',
                ]);
            }

            DB::commit();

            if ($action === 'submit') {
                return redirect()->route('partner.applications.show', $application->id)
                    ->with('success', "Application #{$appNo} created! Please upload all required documents below and click 'Submit Application'.");
            } else {
                return redirect()->route('partner.applications.show', $application->id)
                    ->with('success', "Application #{$appNo} saved as Draft. You can complete information and upload required documents before final submission.");
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create application: ' . $e->getMessage());
        }
    }

    /**
     * Submit Draft Application after document verification check.
     */
    public function submitDraftApplication(Request $request, $id)
    {
        $partner = $this->getPartner();
        $application = $partner->applications()->findOrFail($id);

        $pendingDocs = ApplicationDocument::where('application_id', $application->id)
            ->where('verification_status', 'Pending')
            ->get();

        if ($pendingDocs->count() > 0) {
            $missingNames = implode(', ', $pendingDocs->pluck('document_name')->toArray());
            return back()->with('error', "Cannot submit application! Please upload all required documents first. Pending documents: {$missingNames}");
        }

        $oldStatus = $application->status;
        $application->status = 'Submitted';
        $application->submitted_at = now();
        $application->save();

        ApplicationStatusHistory::create([
            'application_id' => $application->id,
            'from_status' => $oldStatus,
            'to_status' => 'Submitted',
            'remarks' => 'Application submitted by DSA Partner with complete document checklist',
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', "Application #{$application->application_no} submitted successfully to FINDEAL processing queue!");
    }

    /**
     * Show application details, visual status timeline, checklist & queries.
     */
    public function showApplication($id)
    {
        $partner = $this->getPartner();

        $application = $partner->applications()
            ->with([
                'customer.user', 
                'category', 
                'product', 
                'lender', 
                'documents', 
                'statusHistory.updater', 
                'notes.user', 
                'sanction', 
                'disbursement', 
                'commission'
            ])
            ->findOrFail($id);

        return view('partner.application-detail', compact('partner', 'application'));
    }

    /**
     * Upload / Replace document for application.
     */
    public function uploadDocument(Request $request, $id)
    {
        $partner = $this->getPartner();
        $application = $partner->applications()->findOrFail($id);

        $request->validate([
            'document_id' => 'required|exists:application_documents,id',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $doc = ApplicationDocument::where('application_id', $application->id)
            ->findOrFail($request->document_id);

        $file = $request->file('file');
        $path = $file->store('private/application_documents/' . $application->id, 'local');

        $doc->update([
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
            'verification_status' => 'Uploaded',
            'rejection_reason' => null,
        ]);

        return back()->with('success', "Document '{$doc->document_name}' uploaded successfully!");
    }

    /**
     * Reply to application query / upload requested clarification.
     */
    public function replyQuery(Request $request, $id)
    {
        $partner = $this->getPartner();
        $application = $partner->applications()->findOrFail($id);

        $request->validate([
            'note' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $noteContent = $request->note;

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('private/application_documents/' . $application->id, 'local');
            
            ApplicationDocument::create([
                'application_id' => $application->id,
                'customer_id' => $application->customer_id,
                'document_type' => 'Query Response Attachment',
                'document_name' => 'Query Attachment - ' . now()->format('d M Y'),
                'file_path' => $path,
                'file_size' => $request->file('attachment')->getSize(),
                'mime_type' => $request->file('attachment')->getClientMimeType(),
                'verification_status' => 'Uploaded',
            ]);

            $noteContent .= "\n[Attached file uploaded: " . $request->file('attachment')->getClientOriginalName() . "]";
        }

        ApplicationNote::create([
            'application_id' => $application->id,
            'user_id' => Auth::id(),
            'note' => "DSA Query Reply: " . $noteContent,
            'is_internal' => false,
        ]);

        if ($application->status === 'Query Raised') {
            $oldStatus = $application->status;
            $application->status = 'Under Review';
            $application->save();

            ApplicationStatusHistory::create([
                'application_id' => $application->id,
                'from_status' => $oldStatus,
                'to_status' => 'Under Review',
                'remarks' => 'Query response submitted by DSA Partner',
                'updated_by' => Auth::id(),
            ]);
        }

        return back()->with('success', 'Response to query submitted successfully!');
    }

    /**
     * Follow-ups management section for DSA.
     */
    public function followUps(Request $request)
    {
        $partner = $this->getPartner();
        $leadIds = $partner->leads()->pluck('id');
        $appIds = $partner->applications()->pluck('id');

        $query = FollowUp::where(function($q) use ($leadIds, $appIds) {
            $q->whereIn('lead_id', $leadIds)->orWhereIn('application_id', $appIds);
        })->with(['lead', 'application.customer.user', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $followUps = $query->paginate(15);
        $myLeads = $partner->leads()->get();
        $myApplications = $partner->applications()->with('customer.user')->get();

        return view('partner.followups', compact('partner', 'followUps', 'myLeads', 'myApplications'));
    }

    /**
     * Store a scheduled follow-up.
     */
    public function storeFollowUp(Request $request)
    {
        $partner = $this->getPartner();

        $request->validate([
            'lead_id' => 'nullable|exists:leads,id',
            'application_id' => 'nullable|exists:loan_applications,id',
            'follow_up_date' => 'required|date',
            'follow_up_type' => 'required|string',
            'remarks' => 'required|string',
        ]);

        if ($request->filled('lead_id')) {
            $partner->leads()->findOrFail($request->lead_id);
        }
        if ($request->filled('application_id')) {
            $partner->applications()->findOrFail($request->application_id);
        }

        FollowUp::create([
            'lead_id' => $request->lead_id ?? null,
            'application_id' => $request->application_id ?? null,
            'user_id' => Auth::id(),
            'follow_up_date' => $request->follow_up_date,
            'follow_up_type' => $request->follow_up_type,
            'remarks' => $request->remarks,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Follow-up scheduled successfully!');
    }

    /**
     * Update follow-up status.
     */
    public function updateFollowUpStatus(Request $request, $id)
    {
        $partner = $this->getPartner();
        $leadIds = $partner->leads()->pluck('id');
        $appIds = $partner->applications()->pluck('id');

        $followUp = FollowUp::where(function($q) use ($leadIds, $appIds) {
            $q->whereIn('lead_id', $leadIds)->orWhereIn('application_id', $appIds);
        })->findOrFail($id);

        $request->validate([
            'status' => 'required|in:Pending,Completed,Cancelled,Missed',
        ]);

        $followUp->update(['status' => $request->status]);

        return back()->with('success', "Follow-up status marked as {$request->status}!");
    }

    /**
     * My Commission Ledger with filters & summary metrics.
     */
    public function commissions(Request $request)
    {
        $partner = $this->getPartner();

        $query = $partner->commissions()->with(['application.customer.user', 'application.category', 'application.lender'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commissions = $query->paginate(15);

        $totalCommission = $partner->commissions()->sum('partner_commission');
        $pendingCommission = $partner->commissions()->where('status', 'Pending')->sum('partner_commission');
        $approvedCommission = $partner->commissions()->where('status', 'Approved')->sum('partner_commission');
        $paidCommission = $partner->commissions()->where('status', 'Paid')->sum('partner_commission');

        return view('partner.commissions', compact('partner', 'commissions', 'totalCommission', 'pendingCommission', 'approvedCommission', 'paidCommission'));
    }

    /**
     * Payout Requests & History statement.
     */
    public function payouts(Request $request)
    {
        $partner = $this->getPartner();
        $payouts = $partner->payouts()->latest()->paginate(15);

        $approvedCommission = $partner->commissions()->where('status', 'Approved')->sum('partner_commission');
        $requestedPayouts = $partner->payouts()->whereIn('status', ['Pending', 'Approved', 'Paid'])->sum('amount');
        $availableForPayout = max(0, $approvedCommission - $requestedPayouts);
        $paidPayout = $partner->payouts()->where('status', 'Paid')->sum('amount');

        return view('partner.payouts', compact('partner', 'payouts', 'approvedCommission', 'availableForPayout', 'paidPayout'));
    }

    /**
     * Request payout with balance check.
     */
    public function requestPayout(Request $request)
    {
        $partner = $this->getPartner();

        $request->validate([
            'amount' => 'required|numeric|min:100',
            'remarks' => 'nullable|string',
        ]);

        $approvedCommission = $partner->commissions()->where('status', 'Approved')->sum('partner_commission');
        $requestedPayouts = $partner->payouts()->whereIn('status', ['Pending', 'Approved', 'Paid'])->sum('amount');
        $available = max(0, $approvedCommission - $requestedPayouts);

        if ($request->amount > $available) {
            return back()->with('error', "Requested amount exceeds your available approved commission balance (INR " . number_format($available, 2) . ")");
        }

        $payoutNo = 'PAY-' . date('Ymd') . '-' . rand(100, 999);

        Payout::create([
            'payout_no' => $payoutNo,
            'partner_id' => $partner->id,
            'amount' => $request->amount,
            'tds_amount' => 0,
            'net_amount' => $request->amount,
            'payment_mode' => 'Bank Transfer',
            'status' => 'Pending',
            'payout_date' => now(),
            'remarks' => $request->remarks ?? 'DSA Payout Request',
        ]);

        return back()->with('success', "Payout request #{$payoutNo} for INR " . number_format($request->amount, 2) . " submitted for Admin/Finance approval!");
    }

    /**
     * DSA Profile view.
     */
    public function profile()
    {
        $partner = $this->getPartner();
        return view('partner.profile', compact('partner'));
    }

    /**
     * Update DSA Profile.
     */
    public function updateProfile(Request $request)
    {
        $partner = $this->getPartner();

        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'business_type' => 'nullable|string|max:100',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'ifsc_code' => 'nullable|string|max:20',
        ]);

        $partner->update($validated);

        if ($request->filled('name')) {
            $partner->user->update(['name' => $request->name]);
        }

        return back()->with('success', 'Partner profile details updated successfully!');
    }

    /**
     * DSA Partner KYC documents page.
     */
    public function kyc()
    {
        $partner = $this->getPartner();
        $kyc = $partner->kyc;

        return view('partner.kyc', compact('partner', 'kyc'));
    }

    /**
     * Update DSA Partner KYC documents.
     */
    public function updateKyc(Request $request)
    {
        $partner = $this->getPartner();
        $kyc = $partner->kyc ?? PartnerKyc::create(['partner_id' => $partner->id]);

        $request->validate([
            'pan_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'aadhaar_front' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'aadhaar_back' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'cancelled_cheque' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'gst_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $updates = ['verification_status' => 'pending'];

        if ($request->hasFile('pan_file')) {
            $updates['pan_file'] = $request->file('pan_file')->store('private/partner_kyc/' . $partner->id, 'local');
        }
        if ($request->hasFile('aadhaar_front')) {
            $updates['aadhaar_front'] = $request->file('aadhaar_front')->store('private/partner_kyc/' . $partner->id, 'local');
        }
        if ($request->hasFile('aadhaar_back')) {
            $updates['aadhaar_back'] = $request->file('aadhaar_back')->store('private/partner_kyc/' . $partner->id, 'local');
        }
        if ($request->hasFile('cancelled_cheque')) {
            $updates['cancelled_cheque'] = $request->file('cancelled_cheque')->store('private/partner_kyc/' . $partner->id, 'local');
        }
        if ($request->hasFile('gst_certificate')) {
            $updates['gst_certificate'] = $request->file('gst_certificate')->store('private/partner_kyc/' . $partner->id, 'local');
        }

        $kyc->update($updates);

        return back()->with('success', 'Partner KYC documents uploaded and submitted for verification!');
    }

    /**
     * DSA Support Tickets section.
     */
    public function support()
    {
        $partner = $this->getPartner();
        $tickets = SupportTicket::where('user_id', Auth::id())->with('messages')->latest()->get();

        return view('partner.support', compact('partner', 'tickets'));
    }

    /**
     * Store new support ticket.
     */
    public function storeTicket(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $ticketNo = 'TKT-' . rand(10000, 99999);

        DB::beginTransaction();
        try {
            $ticket = SupportTicket::create([
                'ticket_no' => $ticketNo,
                'user_id' => Auth::id(),
                'category' => $request->category,
                'subject' => $request->subject,
                'priority' => 'medium',
                'status' => 'open',
            ]);

            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('private/support_attachments/' . $ticket->id, 'local');
            }

            TicketMessage::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'message' => $request->message,
                'attachment_path' => $attachmentPath,
            ]);

            DB::commit();

            return back()->with('success', "Support ticket #{$ticketNo} created successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create support ticket: ' . $e->getMessage());
        }
    }

    /**
     * View support ticket details with IDOR protection.
     */
    public function showTicket($id)
    {
        $partner = $this->getPartner();
        $ticket = SupportTicket::where('user_id', Auth::id())->with('messages.user')->findOrFail($id);

        return view('partner.support-detail', compact('partner', 'ticket'));
    }

    /**
     * Reply to support ticket with IDOR protection.
     */
    public function replyTicket(Request $request, $id)
    {
        $ticket = SupportTicket::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('private/support_attachments/' . $ticket->id, 'local');
        }

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        $ticket->update(['status' => 'open']);

        return back()->with('success', 'Reply submitted to support ticket!');
    }

    /**
     * DSA Notifications list.
     */
    public function notifications()
    {
        $partner = $this->getPartner();
        return view('partner.notifications', compact('partner'));
    }
}
