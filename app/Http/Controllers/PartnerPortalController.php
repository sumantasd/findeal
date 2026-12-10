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
use App\Models\TdsSetting;
use App\Models\ActivityLog;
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
            abort(403, 'FINDEAL Partner profile not found.');
        }
        return $partner;
    }

    /**
     * DSA Dashboard with full metrics & recent activity.
     */
    public function dashboard()
    {
        $partner = $this->getPartner();
        if (!$partner->isOperationalApproved()) {
            return redirect()->route('partner.application-status');
        }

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
     * Limited Franchise Application Status area for pending / unapproved partners.
     */
    public function applicationStatus()
    {
        $partner = $this->getPartner();
        if ($partner->isOperationalApproved()) {
            return redirect()->route('partner.dashboard');
        }
        $application = $partner->franchiseApplication()->with(['successfulPayment', 'agreementConfirmation'])->first();

        return view('partner.application-status', compact('partner', 'application'));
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
     * Export DSA Leads to CSV.
     */
    public function exportLeads(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->leads()->with('category')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('loan_category_id', $request->category_id);
        }

        $leads = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="partner_leads_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Lead Code', 'Full Name', 'Phone', 'Email', 'City', 'Loan Category', 'Requested Amount (INR)', 'Employment Type', 'Monthly Income (INR)', 'Status', 'Date Added']);
            foreach ($leads as $l) {
                fputcsv($file, [
                    $l->lead_code,
                    $l->full_name,
                    $l->phone,
                    $l->email,
                    $l->city ?? 'N/A',
                    $l->category->name ?? 'General',
                    $l->requested_amount,
                    $l->employment_type,
                    $l->monthly_income,
                    $l->status,
                    $l->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Store new lead with duplicate prevention.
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

        // Duplicate Lead Prevention: Check if active lead already exists under this partner
        $existing = $partner->leads()
            ->where(function($q) use ($request) {
                $q->where('phone', $request->phone)
                  ->orWhere('email', $request->email);
            })
            ->whereNotIn('status', ['Rejected', 'Closed', 'Converted'])
            ->first();

        if ($existing) {
            return back()->withInput()->with('error', "Duplicate lead detected: Active lead #{$existing->lead_code} already exists for this contact ({$existing->full_name}) with status '{$existing->status}'.");
        }

        $leadCode = 'FLD-DSA-' . rand(10000, 99999);

        Lead::create(array_merge($validated, [
            'lead_code' => $leadCode,
            'source' => 'Partner Portal',
            'partner_id' => $partner->id,
            'status' => 'New',
        ]));

        return back()->with('success', "Lead #{$leadCode} created successfully under your Partner Portal!");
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
     * Export DSA Loan Applications to CSV.
     */
    public function exportApplications(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->applications()->with(['customer.user', 'category', 'product', 'lender'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $apps = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="partner_applications_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($apps) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Application No', 'Customer Name', 'Phone', 'Email', 'Loan Category', 'Product Scheme', 'Requested Amount (INR)', 'Tenure (Months)', 'Sanctioned Amount (INR)', 'Disbursed Amount (INR)', 'Status', 'Submitted Date']);
            foreach ($apps as $a) {
                fputcsv($file, [
                    $a->application_no,
                    $a->customer->user->name ?? 'N/A',
                    $a->customer->user->phone ?? 'N/A',
                    $a->customer->user->email ?? 'N/A',
                    $a->category->name ?? 'Loan',
                    $a->product->name ?? 'N/A',
                    $a->requested_amount,
                    $a->tenure_months,
                    $a->sanctioned_amount ?? 0,
                    $a->disbursed_amount ?? 0,
                    $a->status,
                    $a->submitted_at ? $a->submitted_at->format('Y-m-d H:i:s') : 'Draft',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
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
     * Store new Loan Application with support for existing or new customer registration.
     */
    public function storeApplication(Request $request)
    {
        $partner = $this->getPartner();

        DB::beginTransaction();
        try {
            // Determine customer: existing or quick new registration
            $customerId = $request->customer_id;

            if ($request->input('applicant_mode') === 'new' || (!$request->filled('customer_id') && $request->filled('new_customer_name'))) {
                $custValidated = $request->validate([
                    'new_customer_name' => 'required|string|max:255',
                    'new_customer_phone' => 'required|string|max:15',
                    'new_customer_email' => 'required|email|max:255',
                    'new_customer_city' => 'nullable|string|max:100',
                    'new_customer_employment' => 'required|string',
                    'new_customer_income' => 'required|numeric|min:0',
                ]);

                $user = User::where('email', $custValidated['new_customer_email'])
                    ->orWhere('phone', $custValidated['new_customer_phone'])
                    ->first();

                if (!$user) {
                    $user = User::create([
                        'name' => $custValidated['new_customer_name'],
                        'email' => $custValidated['new_customer_email'],
                        'phone' => $custValidated['new_customer_phone'],
                        'role' => 'customer',
                        'status' => 'active',
                        'password' => Hash::make('Findeal@2026!'),
                    ]);
                }

                $customer = Customer::where('user_id', $user->id)->first();
                if (!$customer) {
                    $customer = Customer::create([
                        'user_id' => $user->id,
                        'city' => $custValidated['new_customer_city'] ?? null,
                        'employment_type' => $custValidated['new_customer_employment'],
                        'monthly_income' => $custValidated['new_customer_income'],
                        'status' => 'Active',
                    ]);
                }

                $customerId = $customer->id;
            } else {
                $request->validate([
                    'customer_id' => 'required|exists:customers,id',
                ]);
            }

            $validated = $request->validate([
                'category_id' => 'required|exists:loan_categories,id',
                'product_id' => 'nullable|exists:loan_products,id',
                'requested_amount' => 'required|numeric|min:10000',
                'tenure_months' => 'required|integer|min:3|max:360',
                'remarks' => 'nullable|string',
            ]);

            $appNo = 'APP-' . date('Y') . '-' . rand(100000, 999999);
            $action = $request->input('action', 'submit');
            $isDraft = ($action === 'draft');
            $status = $isDraft ? 'Draft' : 'Draft'; // Initially Draft until documents are uploaded

            // Collect loan-type specific dynamic fields into loan_details array
            $exceptKeys = ['_token', 'applicant_mode', 'customer_id', 'new_customer_name', 'new_customer_phone', 'new_customer_email', 'new_customer_city', 'new_customer_employment', 'new_customer_income', 'category_id', 'product_id', 'requested_amount', 'tenure_months', 'remarks', 'action'];
            $rawLoanDetails = $request->except($exceptKeys);
            $loanDetails = array_filter($rawLoanDetails, fn($value) => $value !== null && $value !== '');

            $application = LoanApplication::create([
                'application_no' => $appNo,
                'customer_id' => $customerId,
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
                'remarks' => $isDraft ? 'Application created as Draft' : 'Application created by FINDEAL Partner',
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
            return back()->withInput()->with('error', 'Failed to create application: ' . $e->getMessage());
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
            'remarks' => 'Application submitted by FINDEAL Partner with complete document checklist',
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
            'note' => "Partner Query Reply: " . $noteContent,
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
                'remarks' => 'Query response submitted by FINDEAL Partner',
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
            $q->whereIn('lead_id', $leadIds)
              ->orWhereIn('application_id', $appIds)
              ->orWhere('user_id', Auth::id());
        })->findOrFail($id);

        $request->validate([
            'status' => 'required|in:Pending,Completed,Cancelled,Missed',
        ]);

        $followUp->update(['status' => $request->status]);

        return back()->with('success', "Follow-up status marked as {$request->status}!");
    }

    /**
     * Reschedule an existing follow-up.
     */
    public function rescheduleFollowUp(Request $request, $id)
    {
        $partner = $this->getPartner();
        $leadIds = $partner->leads()->pluck('id');
        $appIds = $partner->applications()->pluck('id');

        $followUp = FollowUp::where(function($q) use ($leadIds, $appIds) {
            $q->whereIn('lead_id', $leadIds)
              ->orWhereIn('application_id', $appIds)
              ->orWhere('user_id', Auth::id());
        })->findOrFail($id);

        $request->validate([
            'follow_up_date' => 'required|date',
            'reschedule_reason' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        $oldDate = $followUp->follow_up_date;
        $followUp->follow_up_date = $request->follow_up_date;
        $reason = $request->input('reschedule_reason') ?? $request->input('remarks');
        if (!empty($reason)) {
            $followUp->remarks = ($followUp->remarks ? $followUp->remarks . " | " : "") . "[Rescheduled from " . \Carbon\Carbon::parse($oldDate)->format('d M H:i') . ": {$reason}]";
        }
        $followUp->status = 'Pending';
        $followUp->save();

        return back()->with('success', 'Follow-up appointment rescheduled successfully!');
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

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('application', function($aq) use ($s) {
                $aq->where('application_no', 'like', "%{$s}%")
                   ->orWhereHas('customer.user', function($uq) use ($s) {
                       $uq->where('name', 'like', "%{$s}%");
                   });
            });
        }

        $commissions = $query->paginate(15);

        $totalCommission = (float) $partner->commissions()->sum('partner_commission');
        $totalTdsDeducted = (float) $partner->commissions()->sum('tds_amount');
        $totalNetPayable = (float) $partner->commissions()->sum('net_payable');
        $pendingCommission = (float) $partner->commissions()->where('status', 'Pending')->sum('partner_commission');
        $approvedCommission = (float) $partner->commissions()->where('status', 'Approved')->sum('partner_commission');
        $paidCommission = (float) $partner->commissions()->where('status', 'Paid')->sum('partner_commission');

        $totalTds = $totalTdsDeducted;
        $netPayableAvailable = $totalNetPayable;

        return view('partner.commissions', compact(
            'partner', 'commissions', 'totalCommission', 'totalTdsDeducted', 'totalNetPayable',
            'totalTds', 'netPayableAvailable',
            'pendingCommission', 'approvedCommission', 'paidCommission'
        ));
    }

    /**
     * Export Commission Ledger to CSV.
     */
    public function exportCommissions(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->commissions()->with(['application.customer.user', 'application.category', 'application.lender'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $commissions = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="commission_ledger_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($commissions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Commission ID', 'Application No', 'Customer Name', 'Disbursed Volume (INR)', 'Gross Commission (INR)', 'Statutory TDS Rate (%)', 'TDS Deducted (INR)', 'Net Payable (INR)', 'Paid Amount (INR)', 'Status', 'Date']);
            foreach ($commissions as $c) {
                fputcsv($file, [
                    $c->id,
                    $c->application->application_no ?? 'N/A',
                    $c->application->customer->user->name ?? 'N/A',
                    $c->loan_amount ?? $c->application->disbursed_amount ?? 0,
                    $c->partner_commission ?? $c->gross_commission,
                    $c->tds_rate ?? 5.00,
                    $c->tds_amount ?? round(($c->partner_commission ?? $c->gross_commission) * 0.05, 2),
                    $c->net_payable ?? round(($c->partner_commission ?? $c->gross_commission) * 0.95, 2),
                    $c->paid_amount ?? 0,
                    $c->status,
                    $c->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Payout Requests & History statement with filters.
     */
    public function payouts(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->payouts()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('payout_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('payout_date', '<=', $request->end_date);
        }

        $payouts = $query->paginate(15);

        // Calculate available net balance based on net_payable from approved commissions
        $approvedCommission = (float) $partner->commissions()->whereIn('status', ['Approved', 'Partially Paid', 'Paid'])->sum('net_payable');
        $paidPayout = (float) $partner->payouts()->where('status', 'Paid')->sum('net_amount');
        $pendingPayouts = (float) $partner->payouts()->whereIn('status', ['Pending', 'Approved'])->sum('net_amount');
        $availableForPayout = max(0.0, round($approvedCommission - $paidPayout - $pendingPayouts, 2));

        return view('partner.payouts', compact('partner', 'payouts', 'approvedCommission', 'availableForPayout', 'paidPayout'));
    }

    /**
     * Export Payout History to CSV.
     */
    public function exportPayouts(Request $request)
    {
        $partner = $this->getPartner();
        $query = $partner->payouts()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('payout_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('payout_date', '<=', $request->end_date);
        }

        $payouts = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="payout_statement_' . date('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($payouts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Payout No', 'Requested Date', 'Gross Amount (INR)', 'Statutory TDS (INR)', 'Net Amount (INR)', 'Payment Mode', 'Bank Ref No', 'Status', 'Rejection Reason / Remarks']);
            foreach ($payouts as $p) {
                fputcsv($file, [
                    $p->payout_no,
                    $p->payout_date,
                    $p->amount,
                    $p->tds_amount ?? 0,
                    $p->net_amount ?? $p->amount,
                    $p->payment_mode ?? 'NEFT',
                    $p->reference_no ?? 'Pending',
                    $p->status,
                    $p->rejection_reason ?? $p->remarks ?? '',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Request payout with balance check, statutory TDS snapshot, and row locking.
     */
    public function requestPayout(Request $request)
    {
        $partner = $this->getPartner();

        $request->validate([
            'amount' => 'required|numeric|min:100',
            'remarks' => 'nullable|string|max:500',
        ]);

        $requestedNet = round((float) $request->amount, 2);

        try {
            $payout = DB::transaction(function () use ($partner, $requestedNet, $request) {
                // Lock partner record to prevent concurrent/race condition requests
                $lockedPartner = \App\Models\Partner::where('id', $partner->id)->lockForUpdate()->first();

                $approvedNet = (float) $lockedPartner->commissions()
                    ->whereIn('status', ['Approved', 'Partially Paid', 'Paid'])
                    ->lockForUpdate()
                    ->sum('net_payable');

                $activePayoutsNet = (float) $lockedPartner->payouts()
                    ->whereIn('status', ['Pending', 'Approved', 'Paid'])
                    ->lockForUpdate()
                    ->sum('net_amount');

                $availableNet = max(0.0, round($approvedNet - $activePayoutsNet, 2));

                if ($requestedNet > $availableNet) {
                    throw new \Exception("Requested amount (INR " . number_format($requestedNet, 2) . ") exceeds your available approved net commission balance (INR " . number_format($availableNet, 2) . ").");
                }

                // Associate with approved unlinked or partially paid commission if available
                $linkedCommission = $lockedPartner->commissions()
                    ->whereIn('status', ['Approved', 'Partially Paid'])
                    ->where(function ($q) {
                        $q->whereNull('paid_amount')->orWhereColumn('paid_amount', '<', 'net_payable');
                    })
                    ->orderBy('approved_at', 'asc')
                    ->lockForUpdate()
                    ->first();

                // Determine active statutory TDS rate snapshot (5.00% default)
                $activeTds = TdsSetting::getActiveSetting();
                $hasPan = !empty($lockedPartner->pan_number);
                $tdsRate = $activeTds 
                    ? ($hasPan ? (float)$activeTds->rate_pan_available : (float)$activeTds->rate_pan_unavailable)
                    : 5.00;

                // Derive gross amount and statutory TDS snapshot proportional to requested net
                if ($tdsRate < 100) {
                    $grossAmount = round($requestedNet / (1 - ($tdsRate / 100)), 2);
                    $tdsAmount = round($grossAmount - $requestedNet, 2);
                } else {
                    $grossAmount = $requestedNet;
                    $tdsAmount = 0.00;
                }

                $payoutNo = 'PO-' . date('Ymd') . '-' . str_pad($linkedCommission ? $linkedCommission->id : rand(10000, 99999), 5, '0', STR_PAD_LEFT);
                if (Payout::where('payout_no', $payoutNo)->exists()) {
                    $payoutNo .= '-' . rand(10, 99);
                }

                $newPayout = Payout::create([
                    'payout_no' => $payoutNo,
                    'commission_id' => $linkedCommission?->id,
                    'partner_id' => $lockedPartner->id,
                    'amount' => $grossAmount,
                    'tds_amount' => $tdsAmount,
                    'net_amount' => $requestedNet,
                    'payment_mode' => 'NEFT',
                    'reference_no' => null,
                    'status' => 'Pending',
                    'payout_date' => now()->toDateString(),
                    'remarks' => $request->remarks ? strip_tags($request->remarks) : "Partner Payout Request via Partner Portal",
                ]);

                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'payout_requested',
                    'description' => "FINDEAL Partner {$lockedPartner->partner_code} requested payout withdrawal #{$newPayout->payout_no} for net ₹" . number_format($requestedNet, 2) . " (Gross: ₹" . number_format($grossAmount, 2) . ", TDS {$tdsRate}%: ₹" . number_format($tdsAmount, 2) . ")",
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'entity_type' => Payout::class,
                    'entity_id' => $newPayout->id,
                ]);

                return $newPayout;
            });

            return back()->with('success', "Payout request #{$payout->payout_no} for net amount INR " . number_format($payout->net_amount, 2) . " (Gross: INR " . number_format($payout->amount, 2) . ", TDS: INR " . number_format($payout->tds_amount, 2) . ") submitted for Admin/Finance approval!");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * DSA Profile view.
     */
    public function profile()
    {
        $partner = $this->getPartner();
        $franchiseApp = $partner->franchiseApplication;
        return view('partner.profile', compact('partner', 'franchiseApp'));
    }

    /**
     * One-time bank details submission for operationally approved partners only.
     * Personal, contact, business, and address fields are locked for Partners.
     */
    public function updateProfile(Request $request)
    {
        $partner = $this->getPartner();

        if (!$partner->isOperationalApproved()) {
            abort(403, 'Bank details can only be submitted after Admin approval and Partner Code activation.');
        }

        if (!empty($partner->account_number) || !empty($partner->bank_name)) {
            abort(403, 'Submitted bank details are locked. Please contact FINDEAL Admin for corrections.');
        }

        $validated = $request->validate([
            'bank_name'      => ['required', 'string', 'min:2', 'max:255'],
            'account_number' => ['required', 'string', 'digits_between:9,18'],
            'ifsc_code'      => ['required', 'string', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/i'],
        ], [
            'account_number.digits_between' => 'Please enter a valid bank account number (9 to 18 digits).',
            'ifsc_code.regex' => 'Please enter a valid 11-character IFSC code (e.g. HDFC0001234).',
        ]);

        $partner->update([
            'bank_name'      => trim($validated['bank_name']),
            'account_number' => trim($validated['account_number']),
            'ifsc_code'      => strtoupper(trim($validated['ifsc_code'])),
        ]);

        $maskedAcct = str_repeat('X', max(4, strlen($validated['account_number']) - 4)) . substr($validated['account_number'], -4);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'partner_bank_details_submitted',
            'description' => "Partner #{$partner->partner_code} submitted initial payout bank details ({$validated['bank_name']} - {$maskedAcct}).",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'entity_type' => Partner::class,
            'entity_id'   => $partner->id,
        ]);

        return back()->with('success', 'Payout bank details saved and locked. Contact FINDEAL Admin if future corrections are required.');
    }

    /**
     * Update Account Password.
     */
    public function updatePassword(Request $request)
    {
        $passwordField = $request->has('new_password') ? 'new_password' : 'password';

        $request->validate([
            'current_password' => ['required', 'current_password'],
            $passwordField => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $newPassword = $request->input($passwordField);
        Auth::user()->update([
            'password' => Hash::make($newPassword),
        ]);

        return back()->with('success', 'Your account password has been updated successfully!');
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
     * Update DSA Partner KYC documents with strict validation & private storage.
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
            'address_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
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
        if ($request->hasFile('address_proof')) {
            $updates['address_proof'] = $request->file('address_proof')->store('private/partner_kyc/' . $partner->id, 'local');
        }

        $kyc->update($updates);

        return back()->with('success', 'Partner KYC documents uploaded and submitted for verification!');
    }

    /**
     * DSA Support Tickets section with search & filters.
     */
    public function support(Request $request)
    {
        $partner = $this->getPartner();
        $query = SupportTicket::where('user_id', Auth::id())->with('messages')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('ticket_no', 'like', "%{$s}%")
                  ->orWhere('subject', 'like', "%{$s}%");
            });
        }

        $tickets = $query->paginate(15);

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
     * DSA Notifications list with unread counts & filters.
     */
    public function notifications(Request $request)
    {
        $partner = $this->getPartner();
        $query = \App\Models\SystemNotificationRecipient::where('user_id', Auth::id())
            ->with(['notification.sender'])
            ->latest();

        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->whereNull('read_at');
            } elseif ($request->status === 'read') {
                $query->whereNotNull('read_at');
            }
        }

        $notifications = $query->paginate(15);
        $unreadCount = \App\Models\SystemNotificationRecipient::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return view('partner.notifications', compact('partner', 'notifications', 'unreadCount'));
    }

    /**
     * Mark single notification as read.
     */
    public function markNotificationAsRead($id)
    {
        $recipient = \App\Models\SystemNotificationRecipient::where('user_id', Auth::id())
            ->findOrFail($id);

        $recipient->update([
            'read_at' => now(),
            'status' => 'read',
        ]);

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsAsRead()
    {
        \App\Models\SystemNotificationRecipient::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'status' => 'read',
            ]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
