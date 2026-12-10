<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\ApplicationDocument;
use App\Models\CustomerDocument;
use App\Models\LoanCategory;
use App\Models\LoanProduct;
use App\Models\LoanScheme;
use App\Models\Lender;
use App\Models\Customer;
use App\Models\User;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\SystemNotification;
use App\Models\SystemNotificationRecipient;
use App\Models\StatusChangeHistory;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CustomerPortalController extends Controller
{
    public const ALLOWED_CUSTOMER_CATEGORY_SLUGS = [
        'personal-loan',
        'business-loan',
        'commercial-loan',
        'msme-loan',
        'working-capital-loan',
        'professional-loan',
        'doctor-loan',
        'home-loan',
        'loan-against-property',
        'mortgage-loan',
        'loan-against-securities',
        'car-loan',
        'used-car-loan',
        'commercial-vehicle-loan',
    ];

    public const ALLOWED_CUSTOMER_CATEGORY_LABELS = [
        'car-loan' => 'New Car Loan',
        'working-capital-loan' => 'Working Capital',
        'commercial-vehicle-loan' => 'Commercial Vehicle',
    ];
    public const DEFAULT_MIN_MONTHLY_INCOME = 15000;

    public const DEFAULT_EMPLOYMENT_TYPES = [
        'Salaried',
        'Self-Employed Professional',
        'Self-Employed Business',
        'Contractor / Consultant',
    ];

    public function getMinMonthlyIncome(): int
    {
        $val = (int) (Setting::get('customer_min_monthly_income') ?? self::DEFAULT_MIN_MONTHLY_INCOME);
        return $val >= 1000 ? $val : self::DEFAULT_MIN_MONTHLY_INCOME;
    }

    public function getEmploymentTypes(): array
    {
        $raw = Setting::get('customer_employment_types');
        if (!empty($raw)) {
            $items = array_values(array_unique(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $raw) ?: []))));
            if (!empty($items)) {
                return $items;
            }
        }
        return self::DEFAULT_EMPLOYMENT_TYPES;
    }

    /**
     * Get or create linked Customer profile for current user.
     */
    protected function getCustomer(): ?Customer
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        $customer = $user->customer;
        if (!$customer) {
            $customer = Customer::create([
                'user_id' => $user->id,
                'status' => 'active',
            ]);
        }

        return $customer;
    }

    /**
     * MODULE 1 — CUSTOMER DASHBOARD
     */
    public function dashboard()
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        // 1. Applications Base Query
        $appQuery = $customer ? $customer->applications() : LoanApplication::whereRaw('1 = 0');

        // 2. Database-backed summary statistics
        $stats = [
            'total' => (clone $appQuery)->count(),
            'draft' => (clone $appQuery)->where('status', 'Draft')->count(),
            'submitted_review' => (clone $appQuery)->whereIn('status', ['Submitted', 'Under Review', 'Processing', 'Documents Received'])->count(),
            'query_raised' => (clone $appQuery)->whereIn('status', ['Query Raised', 'Query', 'Action Required'])->count(),
            'approved_sanctioned' => (clone $appQuery)->whereIn('status', ['Sanctioned', 'Approved'])->count(),
            'rejected' => (clone $appQuery)->where('status', 'Rejected')->count(),
            'disbursed' => (clone $appQuery)->where('status', 'Disbursed')->count(),
            'active_loans' => (clone $appQuery)->where('status', 'Disbursed')->count(),
        ];

        // 3. Recent Applications
        $recentApplications = $customer
            ? $customer->applications()
                ->with(['category', 'product', 'lender', 'sanction', 'disbursements'])
                ->latest()
                ->take(6)
                ->get()
            : collect();

        // 4. Pending Document Requests
        $pendingDocuments = $customer
            ? CustomerDocument::where('customer_id', $customer->id)
                ->where('status', '!=', 'verified')
                ->latest()
                ->take(4)
                ->get()
            : collect();

        // 5. Active Disbursed Loans & Calculated Upcoming Repayment
        $activeLoans = $customer
            ? $customer->applications()
                ->where('status', 'Disbursed')
                ->with(['category', 'lender', 'sanction', 'disbursements'])
                ->get()
            : collect();

        $upcomingRepayment = null;
        if ($activeLoans->isNotEmpty()) {
            $primaryLoan = $activeLoans->first();
            $principal = (float)($primaryLoan->sanctioned_amount > 0 ? $primaryLoan->sanctioned_amount : $primaryLoan->requested_amount);
            $annualRate = (float)($primaryLoan->interest_rate > 0 ? $primaryLoan->interest_rate : 10.5);
            $tenureMonths = (int)($primaryLoan->tenure_months > 0 ? $primaryLoan->tenure_months : 24);

            // Standard Amortization Formula: P * r * (1+r)^n / ((1+r)^n - 1)
            $monthlyRate = ($annualRate / 12) / 100;
            if ($monthlyRate > 0 && $tenureMonths > 0) {
                $emi = ($principal * $monthlyRate * pow(1 + $monthlyRate, $tenureMonths)) / (pow(1 + $monthlyRate, $tenureMonths) - 1);
            } else {
                $emi = $tenureMonths > 0 ? $principal / $tenureMonths : 0;
            }

            // Next 5th of upcoming month
            $today = now();
            $nextDueDate = $today->day <= 5 ? $today->copy()->day(5) : $today->copy()->addMonth()->day(5);

            $upcomingRepayment = [
                'loan_reference' => $primaryLoan->application_no,
                'lender' => $primaryLoan->lender?->name ?? 'Bank Partner',
                'category' => $primaryLoan->category?->name ?? 'Loan',
                'principal' => $principal,
                'interest_rate' => $annualRate,
                'tenure_months' => $tenureMonths,
                'emi_amount' => round($emi, 2),
                'next_due_date' => $nextDueDate,
                'outstanding_balance' => $principal,
            ];
        }

        // 6. Notifications for Customer
        $notifications = SystemNotification::where(function ($q) use ($user) {
                $q->where('target_audience', 'customer')
                  ->orWhere('target_audience', 'all')
                  ->orWhereHas('recipients', function ($rq) use ($user) {
                      $rq->where('user_id', $user->id);
                  });
            })
            ->where('status', 'sent')
            ->latest()
            ->take(4)
            ->get();

        // 7. Real Available Loan Offers from Products / Schemes
        $loanOffers = LoanProduct::where('is_active', true)
            ->with(['category', 'schemes.lender'])
            ->take(3)
            ->get();

        // 8. Saved Homepage Eligibility Leads (Optional Continue Loan Application)
        $savedEligibilityLeads = $customer
            ? \App\Models\Lead::with(['category', 'loanApplication'])
                ->where('customer_id', $customer->id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('customer.dashboard', compact(
            'user',
            'customer',
            'stats',
            'recentApplications',
            'pendingDocuments',
            'upcomingRepayment',
            'notifications',
            'loanOffers',
            'savedEligibilityLeads'
        ));
    }

    /**
     * MODULE 2 — APPLY FOR LOAN (FORM VIEW)
     */
    public function showApplyForm(Request $request)
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        // Optional: Pre-fill from draft
        $draft = null;
        if ($request->has('draft_id')) {
            $draft = LoanApplication::where('customer_id', $customer->id)
                ->where('id', $request->query('draft_id'))
                ->where('status', 'Draft')
                ->first();
        }

        $allowedSlugs = self::ALLOWED_CUSTOMER_CATEGORY_SLUGS;
        $labelOverrides = self::ALLOWED_CUSTOMER_CATEGORY_LABELS;

        $categories = LoanCategory::where('is_active', true)
            ->whereIn('slug', $allowedSlugs)
            ->get()
            ->sortBy(fn ($cat) => array_search($cat->slug, $allowedSlugs, true))
            ->values()
            ->map(function ($cat) use ($labelOverrides) {
                if (isset($labelOverrides[$cat->slug])) {
                    $cat->name = $labelOverrides[$cat->slug];
                }
                return $cat;
            });

        $allowedIds = $categories->pluck('id')->all();
        $products = LoanProduct::where('is_active', true)
            ->whereIn('category_id', $allowedIds)
            ->with('category')
            ->orderBy('name')
            ->get();
        $lenders = Lender::where('is_active', true)->orderBy('name')->get();
        $minMonthlyIncome = $this->getMinMonthlyIncome();
        $employmentTypes = $this->getEmploymentTypes();
        $existingDocs = $draft
            ? ApplicationDocument::where('application_id', $draft->id)->get()->keyBy('document_type')
            : collect();

        return view('customer.apply', compact(
            'user',
            'customer',
            'draft',
            'categories',
            'products',
            'lenders',
            'minMonthlyIncome',
            'employmentTypes',
            'existingDocs'
        ));
    }

    /**
     * MODULE 2 — STORE LOAN APPLICATION (SAVE DRAFT OR SUBMIT)
     */
    public function storeApplication(Request $request)
    {
        $customer = $this->getCustomer();
        if (!$customer) {
            return back()->with('error', 'Customer profile could not be verified.');
        }

        $isDraft = $request->input('action') === 'draft';
        $minMonthlyIncome = $this->getMinMonthlyIncome();
        $employmentTypes = $this->getEmploymentTypes();

        if ($request->filled('pan_number')) {
            $request->merge(['pan_number' => strtoupper(trim((string) $request->input('pan_number')))]);
        }
        if (!$request->filled('existing_emi')) {
            $request->merge(['existing_emi' => 0]);
        }

        $draft = null;
        if ($request->filled('draft_id')) {
            $draft = LoanApplication::where('customer_id', $customer->id)
                ->where('id', $request->input('draft_id'))
                ->where('status', 'Draft')
                ->first();
        }

        $hasPan = $draft && $draft->documents()->where('document_type', 'PAN Card')->exists();
        $hasAadhaar = $draft && $draft->documents()->where('document_type', 'Aadhaar Card')->exists();
        $hasIncome = $draft && $draft->documents()->where('document_type', 'Income Proof / Salary Slip')->exists();
        $hasBank = $draft && $draft->documents()->where('document_type', 'Bank Account Statement')->exists();

        $rules = [
            'category_id' => [
                'required',
                Rule::exists('loan_categories', 'id')->where(function ($query) {
                    $query->whereIn('slug', self::ALLOWED_CUSTOMER_CATEGORY_SLUGS);
                }),
            ],
            'product_id' => 'nullable|exists:loan_products,id',
            'lender_id' => 'nullable|exists:lenders,id',
            'pan_number' => [$isDraft ? 'nullable' : 'required', 'string', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'city' => [$isDraft ? 'nullable' : 'required', 'string', 'max:100'],
            'state' => [$isDraft ? 'nullable' : 'required', 'string', 'max:100'],
            'requested_amount' => 'required|numeric|min:10000|max:100000000',
            'tenure_months' => 'required|integer|min:6|max:360',
            'loan_purpose' => 'nullable|string|max:255',
            'employment_type' => [$isDraft ? 'nullable' : 'required', 'string', Rule::in($employmentTypes)],
            'company_name' => [$isDraft ? 'nullable' : 'required', 'string', 'min:2', 'max:255'],
            'monthly_income' => [$isDraft ? 'nullable' : 'required', 'numeric', "min:{$minMonthlyIncome}", 'max:100000000'],
            'existing_emi' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:1000',
            'pan_file' => [!$isDraft && !$hasPan ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'aadhaar_file' => [!$isDraft && !$hasAadhaar ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'income_proof' => [!$isDraft && !$hasIncome ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'bank_statement' => [!$isDraft && !$hasBank ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];

        $messages = [
            'pan_number.regex' => 'Please enter a valid 10-character Indian PAN Card Number (e.g. ABCDE1234F).',
            'monthly_income.min' => 'The current minimum income requirement for applying is ₹' . number_format($minMonthlyIncome) . ' per month.',
            'pan_file.required' => 'Please upload your PAN Card document.',
            'aadhaar_file.required' => 'Please upload your Aadhaar / Passport / Voter ID document.',
            'income_proof.required' => 'Please upload your Salary Slip / ITR / Form 16 document.',
            'bank_statement.required' => 'Please upload your Bank Statement (Last 6 Months).',
        ];

        $validated = $request->validate($rules, $messages);

        return DB::transaction(function () use ($request, $validated, $customer, $isDraft, $draft) {
            $status = $isDraft ? 'Draft' : 'Submitted';
            $application = $draft;

            if (!$application) {
                // Generate unique application reference
                $year = date('Y');
                $randomCode = strtoupper(Str::random(5));
                $appNo = "APP-{$year}-{$randomCode}";
                while (LoanApplication::where('application_no', $appNo)->exists()) {
                    $randomCode = strtoupper(Str::random(5));
                    $appNo = "APP-{$year}-{$randomCode}";
                }

                $application = new LoanApplication();
                $application->application_no = $appNo;
                $application->customer_id = $customer->id;
            }

            $application->category_id = $validated['category_id'];
            $application->product_id = $validated['product_id'] ?? null;
            $application->lender_id = $validated['lender_id'] ?? null;
            $application->requested_amount = $validated['requested_amount'];
            $application->tenure_months = $validated['tenure_months'];
            $application->status = $status;
            $application->remarks = $validated['remarks'] ?? $application->remarks;
            $application->disbursement_status = 'Pending';

            // Store rich form details in JSON column
            $loanDetails = $application->loan_details ?? [];
            if (!is_array($loanDetails)) {
                $loanDetails = [];
            }
            $loanDetails['pan_number'] = $validated['pan_number'] ?? ($loanDetails['pan_number'] ?? null);
            $loanDetails['city'] = $validated['city'] ?? ($loanDetails['city'] ?? null);
            $loanDetails['state'] = $validated['state'] ?? ($loanDetails['state'] ?? null);
            $loanDetails['company_name'] = $validated['company_name'] ?? ($loanDetails['company_name'] ?? null);
            $loanDetails['loan_purpose'] = $validated['loan_purpose'] ?? ($loanDetails['loan_purpose'] ?? null);
            $loanDetails['employment_type'] = $validated['employment_type'] ?? ($loanDetails['employment_type'] ?? null);
            $loanDetails['monthly_income'] = $validated['monthly_income'] ?? ($loanDetails['monthly_income'] ?? null);
            $loanDetails['existing_emi'] = $validated['existing_emi'] ?? ($loanDetails['existing_emi'] ?? 0);
            $application->loan_details = $loanDetails;

            if ($status === 'Submitted' && !$application->submitted_at) {
                $application->submitted_at = now();
            }

            $application->save();

            // Safely enrich empty customer profile fields without overwriting verified KYC records
            $customerUpdate = [];
            if (!empty($validated['pan_number']) && empty($customer->pan_number)) {
                $customerUpdate['pan_number'] = $validated['pan_number'];
            }
            if (!empty($validated['city']) && empty($customer->city)) {
                $customerUpdate['city'] = $validated['city'];
            }
            if (!empty($validated['state']) && empty($customer->state)) {
                $customerUpdate['state'] = $validated['state'];
            }
            if (!empty($validated['company_name']) && empty($customer->company_name)) {
                $customerUpdate['company_name'] = $validated['company_name'];
            }
            if (!empty($validated['employment_type']) && empty($customer->employment_type)) {
                $customerUpdate['employment_type'] = $validated['employment_type'];
            }
            if (!empty($validated['monthly_income']) && $customer->monthly_income <= 0) {
                $customerUpdate['monthly_income'] = $validated['monthly_income'];
            }
            if (!empty($customerUpdate)) {
                $customer->update($customerUpdate);
            }

            // Handle Document Uploads
            $docInputs = [
                'pan_file' => 'PAN Card',
                'aadhaar_file' => 'Aadhaar Card',
                'income_proof' => 'Income Proof / Salary Slip',
                'bank_statement' => 'Bank Account Statement',
            ];

            foreach ($docInputs as $inputKey => $docType) {
                if ($request->hasFile($inputKey)) {
                    $file = $request->file($inputKey);
                    $path = $file->store("private/customer_docs/{$customer->id}", 'local');

                    // Record in customer_documents
                    CustomerDocument::create([
                        'customer_id' => $customer->id,
                        'document_type' => $docType,
                        'document_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'status' => 'pending',
                    ]);

                    // Record in application_documents
                    ApplicationDocument::create([
                        'application_id' => $application->id,
                        'customer_id' => $customer->id,
                        'document_type' => $docType,
                        'document_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'verification_status' => 'Pending',
                    ]);
                }
            }

            // Record status transition in StatusChangeHistory
            StatusChangeHistory::recordTransition(
                LoanApplication::class,
                $application->id,
                $status,
                $isDraft ? null : 'Draft',
                $application->application_no,
                'customer_portal',
                Auth::id(),
                $isDraft ? 'Customer saved loan application as Draft.' : 'Customer submitted loan application from Customer Portal.'
            );

            // Activity Log
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $isDraft ? 'application_drafted' : 'application_submitted',
                'description' => "Customer " . ($isDraft ? "saved draft" : "submitted") . " application #{$application->application_no}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'entity_type' => LoanApplication::class,
                'entity_id' => $application->id,
            ]);

            $msg = $isDraft
                ? "Application #{$application->application_no} has been saved as draft. You can complete and submit it anytime."
                : "Application #{$application->application_no} submitted successfully! Our verification team is reviewing your documents.";

            return redirect()->route('customer.applications.show', $application->id)->with('success', $msg);
        });
    }

    /**
     * MODULE 3 — MY APPLICATIONS (LISTING WITH SEARCH & FILTERS)
     */
    public function applications(Request $request)
    {
        $customer = $this->getCustomer();
        if (!$customer) {
            return redirect()->route('customer.dashboard');
        }

        $query = LoanApplication::where('customer_id', $customer->id)
            ->with(['category', 'product', 'lender', 'partner', 'sanction', 'disbursements']);

        // Tab Filters
        $tab = $request->query('tab', 'all');
        if ($tab === 'draft') {
            $query->where('status', 'Draft');
        } elseif ($tab === 'submitted') {
            $query->where('status', 'Submitted');
        } elseif ($tab === 'review') {
            $query->whereIn('status', ['Under Review', 'Processing', 'Documents Received']);
        } elseif ($tab === 'query') {
            $query->whereIn('status', ['Query Raised', 'Query', 'Action Required']);
        } elseif ($tab === 'approved') {
            $query->whereIn('status', ['Sanctioned', 'Approved']);
        } elseif ($tab === 'rejected') {
            $query->where('status', 'Rejected');
        } elseif ($tab === 'disbursed') {
            $query->where('status', 'Disbursed');
        }

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('application_no', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('lender', function ($lq) use ($search) {
                      $lq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Date Range Filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->query('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->query('end_date'));
        }

        $applications = $query->latest()->paginate(10)->withQueryString();

        // Statistics for filter badges
        $baseQuery = LoanApplication::where('customer_id', $customer->id);
        $tabCounts = [
            'all' => (clone $baseQuery)->count(),
            'draft' => (clone $baseQuery)->where('status', 'Draft')->count(),
            'submitted' => (clone $baseQuery)->where('status', 'Submitted')->count(),
            'review' => (clone $baseQuery)->whereIn('status', ['Under Review', 'Processing', 'Documents Received'])->count(),
            'query' => (clone $baseQuery)->whereIn('status', ['Query Raised', 'Query', 'Action Required'])->count(),
            'approved' => (clone $baseQuery)->whereIn('status', ['Sanctioned', 'Approved'])->count(),
            'rejected' => (clone $baseQuery)->where('status', 'Rejected')->count(),
            'disbursed' => (clone $baseQuery)->where('status', 'Disbursed')->count(),
        ];

        return view('customer.applications', compact('applications', 'tabCounts', 'tab'));
    }

    /**
     * MODULE 4 — APPLICATION TRACKING & DETAILS
     */
    public function showApplication($id)
    {
        $customer = $this->getCustomer();
        if (!$customer) {
            return redirect()->route('customer.dashboard');
        }

        $application = LoanApplication::with([
                'category',
                'product',
                'lender',
                'documents.verifier',
                'sanction',
                'disbursements',
                'queries.messages.user',
            ])
            ->where('customer_id', $customer->id)
            ->where('id', $id)
            ->firstOrFail();

        // Real Status Change History from database
        $statusHistories = StatusChangeHistory::where('record_id', $application->id)
            ->where(function ($q) {
                $q->where('record_type', LoanApplication::class)
                  ->orWhere('record_type', 'loan_application');
            })
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        // Check if there are active queries raised
        $hasActiveQuery = in_array($application->status, ['Query Raised', 'Query', 'Action Required']);

        return view('customer.application-detail', compact('application', 'statusHistories', 'hasActiveQuery'));
    }

    /**
     * MODULE 4 — RESPOND TO APPLICATION QUERY
     */
    public function respondToQuery(Request $request, $id)
    {
        $customer = $this->getCustomer();
        $application = LoanApplication::where('customer_id', $customer->id)
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validate([
            'response_message' => 'required|string|max:2000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filePath = $file->store("private/customer_docs/{$customer->id}", 'local');

            ApplicationDocument::create([
                'application_id' => $application->id,
                'customer_id' => $customer->id,
                'document_type' => 'Query Response Document',
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'verification_status' => 'Pending',
            ]);

            CustomerDocument::create([
                'customer_id' => $customer->id,
                'document_type' => 'Query Response Document',
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'status' => 'pending',
            ]);
        }

        // Update application status back to 'Under Review'
        $previousStatus = $application->status;
        $application->status = 'Under Review';
        $application->remarks = "Customer Query Response: " . Str::limit($validated['response_message'], 100);
        $application->save();

        StatusChangeHistory::recordTransition(
            LoanApplication::class,
            $application->id,
            'Under Review',
            $previousStatus,
            $application->application_no,
            'customer_portal',
            Auth::id(),
            "Customer responded to query: {$validated['response_message']}"
        );

        return back()->with('success', 'Your response and attachments have been submitted to the operations team.');
    }

    /**
     * MODULE 5 — MY DOCUMENTS (DOCUMENT VAULT)
     */
    public function documents(Request $request)
    {
        $customer = $this->getCustomer();
        if (!$customer) {
            return redirect()->route('customer.dashboard');
        }

        $query = CustomerDocument::where('customer_id', $customer->id);

        if ($request->filled('type')) {
            $query->where('document_type', $request->query('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $documents = $query->latest()->paginate(12)->withQueryString();

        // Customer's applications for linking
        $applications = $customer->applications()->orderBy('application_no')->get();

        // Distinct document types for filter
        $documentTypes = CustomerDocument::where('customer_id', $customer->id)
            ->distinct()
            ->pluck('document_type');

        return view('customer.documents', compact('documents', 'applications', 'documentTypes'));
    }

    /**
     * MODULE 5 — STORE DOCUMENT IN VAULT
     */
    public function storeDocument(Request $request)
    {
        $customer = $this->getCustomer();
        if (!$customer) {
            return back()->with('error', 'Customer profile not found.');
        }

        $validated = $request->validate([
            'document_type' => 'required|string|max:100',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'application_id' => 'nullable|exists:loan_applications,id',
        ]);

        $file = $request->file('document_file');
        $path = $file->store("private/customer_docs/{$customer->id}", 'local');

        $doc = CustomerDocument::create([
            'customer_id' => $customer->id,
            'document_type' => $validated['document_type'],
            'document_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'pending',
        ]);

        if (!empty($validated['application_id'])) {
            // Verify application belongs to customer
            $app = LoanApplication::where('customer_id', $customer->id)
                ->where('id', $validated['application_id'])
                ->first();

            if ($app) {
                ApplicationDocument::create([
                    'application_id' => $app->id,
                    'customer_id' => $customer->id,
                    'document_type' => $validated['document_type'],
                    'document_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'verification_status' => 'Pending',
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'customer_document_uploaded',
            'description' => "Uploaded document {$validated['document_type']} (#{$doc->id})",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => CustomerDocument::class,
            'entity_id' => $doc->id,
        ]);

        return back()->with('success', 'Document uploaded successfully to your secure vault!');
    }

    /**
     * MODULE 5 — REPLACE / RESUBMIT DOCUMENT
     */
    public function replaceDocument(Request $request, $id)
    {
        $customer = $this->getCustomer();
        $doc = CustomerDocument::where('customer_id', $customer->id)->findOrFail($id);

        $request->validate([
            'replace_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $file = $request->file('replace_file');
        $path = $file->store("private/customer_docs/{$customer->id}", 'local');

        // Update customer document
        $doc->update([
            'document_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'pending',
        ]);

        // Also update matching application documents if applicable
        ApplicationDocument::where('customer_id', $customer->id)
            ->where('document_type', $doc->document_type)
            ->update([
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'verification_status' => 'Pending',
                'rejection_reason' => null,
            ]);

        return back()->with('success', 'Document updated and resubmitted for verification.');
    }

    /**
     * MODULE 5 — DELETE DOCUMENT (WITH LOCK CHECK)
     */
    public function destroyDocument($id)
    {
        $customer = $this->getCustomer();
        $doc = CustomerDocument::where('customer_id', $customer->id)->findOrFail($id);

        // Disallow deletion if linked to a disbursed or sanctioned loan
        $isLocked = LoanApplication::where('customer_id', $customer->id)
            ->whereIn('status', ['Sanctioned', 'Approved', 'Disbursed'])
            ->whereHas('documents', function ($q) use ($doc) {
                $q->where('file_path', $doc->file_path);
            })
            ->exists();

        if ($isLocked) {
            return back()->with('error', 'This document is locked because it belongs to an approved or disbursed loan.');
        }

        // Delete physical file safely if exists
        if (Storage::disk('local')->exists($doc->file_path)) {
            Storage::disk('local')->delete($doc->file_path);
        }

        ApplicationDocument::where('customer_id', $customer->id)
            ->where('file_path', $doc->file_path)
            ->delete();

        $doc->delete();

        return back()->with('success', 'Document removed successfully.');
    }

    /**
     * MODULE 6 — REPAYMENT SCHEDULE
     */
    public function repayments(Request $request)
    {
        $customer = $this->getCustomer();
        if (!$customer) {
            return redirect()->route('customer.dashboard');
        }

        // Active Disbursed Loans
        $loans = LoanApplication::where('customer_id', $customer->id)
            ->where('status', 'Disbursed')
            ->with(['category', 'product', 'lender', 'sanction', 'disbursements'])
            ->latest('disbursed_at')
            ->get();

        $selectedLoanId = $request->query('loan_id', $loans->first()?->id);
        $selectedLoan = $loans->firstWhere('id', $selectedLoanId) ?? $loans->first();

        $schedule = [];
        $loanSummary = null;

        if ($selectedLoan) {
            $principal = (float)($selectedLoan->sanctioned_amount > 0 ? $selectedLoan->sanctioned_amount : $selectedLoan->requested_amount);
            $annualRate = (float)($selectedLoan->interest_rate > 0 ? $selectedLoan->interest_rate : 10.5);
            $tenureMonths = (int)($selectedLoan->tenure_months > 0 ? $selectedLoan->tenure_months : 24);

            $monthlyRate = ($annualRate / 12) / 100;
            if ($monthlyRate > 0 && $tenureMonths > 0) {
                $emi = ($principal * $monthlyRate * pow(1 + $monthlyRate, $tenureMonths)) / (pow(1 + $monthlyRate, $tenureMonths) - 1);
            } else {
                $emi = $tenureMonths > 0 ? $principal / $tenureMonths : 0;
            }

            // Generate Amortization Schedule
            $balance = $principal;
            $startDate = $selectedLoan->disbursed_at ? $selectedLoan->disbursed_at->copy() : now()->subMonths(2);
            $totalInterest = 0;

            for ($m = 1; $m <= $tenureMonths; $m++) {
                $interestPart = $balance * $monthlyRate;
                $principalPart = min($balance, $emi - $interestPart);
                $endBalance = max(0, $balance - $principalPart);
                $totalInterest += $interestPart;

                $dueDate = $startDate->copy()->addMonths($m)->day(5);
                $isPaid = $dueDate->isPast();

                $schedule[] = [
                    'installment_no' => $m,
                    'due_date' => $dueDate,
                    'beginning_balance' => round($balance, 2),
                    'emi_amount' => round($emi, 2),
                    'principal_component' => round($principalPart, 2),
                    'interest_component' => round($interestPart, 2),
                    'ending_balance' => round($endBalance, 2),
                    'status' => $isPaid ? 'Paid' : 'Pending',
                ];

                $balance = $endBalance;
                if ($balance <= 0) {
                    break;
                }
            }

            $paidCount = count(array_filter($schedule, fn($s) => $s['status'] === 'Paid'));
            $pendingCount = count($schedule) - $paidCount;

            $loanSummary = [
                'principal' => $principal,
                'interest_rate' => $annualRate,
                'tenure_months' => $tenureMonths,
                'monthly_emi' => round($emi, 2),
                'total_interest' => round($totalInterest, 2),
                'total_payable' => round($principal + $totalInterest, 2),
                'paid_installments' => $paidCount,
                'pending_installments' => $pendingCount,
                'next_due_date' => now()->day <= 5 ? now()->day(5) : now()->addMonth()->day(5),
            ];
        }

        return view('customer.repayments', compact('loans', 'selectedLoan', 'schedule', 'loanSummary'));
    }

    /**
     * MODULE 7 — NOTIFICATIONS (LISTING & ACTIONS)
     */
    public function notifications(Request $request)
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all');

        $query = SystemNotification::where(function ($q) use ($user) {
                $q->where('target_audience', 'customer')
                  ->orWhere('target_audience', 'all')
                  ->orWhereHas('recipients', function ($rq) use ($user) {
                      $rq->where('user_id', $user->id);
                  });
            })
            ->where('status', 'sent');

        if ($filter === 'unread') {
            $query->whereDoesntHave('recipients', function ($rq) use ($user) {
                $rq->where('user_id', $user->id)->whereNotNull('read_at');
            });
        } elseif ($filter === 'read') {
            $query->whereHas('recipients', function ($rq) use ($user) {
                $rq->where('user_id', $user->id)->whereNotNull('read_at');
            });
        }

        $notifications = $query->latest()->paginate(15)->withQueryString();

        // Read IDs for current user
        $readNotificationIds = SystemNotificationRecipient::where('user_id', $user->id)
            ->whereNotNull('read_at')
            ->pluck('notification_id')
            ->toArray();

        return view('customer.notifications', compact('notifications', 'readNotificationIds', 'filter'));
    }

    /**
     * MODULE 7 — MARK NOTIFICATION AS READ
     */
    public function markNotificationRead($id)
    {
        $user = Auth::user();
        SystemNotificationRecipient::updateOrCreate(
            ['notification_id' => $id, 'user_id' => $user->id],
            ['read_at' => now(), 'status' => 'read']
        );

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * MODULE 7 — MARK ALL NOTIFICATIONS AS READ
     */
    public function markAllNotificationsRead()
    {
        $user = Auth::user();

        $notifications = SystemNotification::where(function ($q) use ($user) {
            $q->where('target_audience', 'customer')
              ->orWhere('target_audience', 'all')
              ->orWhereHas('recipients', function ($rq) use ($user) {
                  $rq->where('user_id', $user->id);
              });
        })->get();

        foreach ($notifications as $n) {
            SystemNotificationRecipient::updateOrCreate(
                ['notification_id' => $n->id, 'user_id' => $user->id],
                ['read_at' => now(), 'status' => 'read']
            );
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * MODULE 8 — HELP & SUPPORT (TICKETS LIST)
     */
    public function support(Request $request)
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        $tab = $request->query('tab', 'all');
        $query = SupportTicket::where('user_id', $user->id)->with('messages');

        if ($tab === 'open') {
            $query->where('status', 'Open');
        } elseif ($tab === 'in_progress') {
            $query->where('status', 'In Progress');
        } elseif ($tab === 'resolved') {
            $query->where('status', 'Resolved');
        } elseif ($tab === 'closed') {
            $query->where('status', 'Closed');
        }

        $tickets = $query->latest()->paginate(10)->withQueryString();

        $tabCounts = [
            'all' => SupportTicket::where('user_id', $user->id)->count(),
            'open' => SupportTicket::where('user_id', $user->id)->where('status', 'Open')->count(),
            'in_progress' => SupportTicket::where('user_id', $user->id)->where('status', 'In Progress')->count(),
            'resolved' => SupportTicket::where('user_id', $user->id)->where('status', 'Resolved')->count(),
            'closed' => SupportTicket::where('user_id', $user->id)->where('status', 'Closed')->count(),
        ];

        // Customer's applications for linking
        $applications = $customer ? $customer->applications()->get() : collect();

        return view('customer.support', compact('tickets', 'tabCounts', 'tab', 'applications'));
    }

    /**
     * MODULE 8 — SHOW SUPPORT TICKET CONVERSATION
     */
    public function showTicket($id)
    {
        $user = Auth::user();
        $ticket = SupportTicket::where('user_id', $user->id)
            ->with(['application', 'assignedEmployee.user', 'publicMessages.user'])
            ->findOrFail($id);

        return view('customer.support-detail', compact('ticket'));
    }

    /**
     * MODULE 8 — CREATE SUPPORT TICKET
     */
    public function createTicket(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'message' => 'required|string|max:5000',
            'application_id' => 'nullable|exists:loan_applications,id',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:10240',
        ]);

        $ticketNo = 'TCK-' . date('Y') . '-' . rand(10000, 99999);
        while (SupportTicket::where('ticket_no', $ticketNo)->exists()) {
            $ticketNo = 'TCK-' . date('Y') . '-' . rand(10000, 99999);
        }

        $ticket = SupportTicket::create([
            'ticket_no' => $ticketNo,
            'user_id' => Auth::id(),
            'application_id' => $validated['application_id'] ?? null,
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'Open',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support_attachments', 'local');
        }

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
            'attachment_path' => $attachmentPath,
            'is_internal' => false,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'support_ticket_created',
            'description' => "Created support ticket #{$ticket->ticket_no}: {$ticket->subject}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => SupportTicket::class,
            'entity_id' => $ticket->id,
        ]);

        return redirect()->route('customer.support.show', $ticket->id)->with('success', "Support ticket #{$ticket->ticket_no} created successfully.");
    }

    /**
     * MODULE 8 — REPLY TO SUPPORT TICKET
     */
    public function replyTicket(Request $request, $id)
    {
        $ticket = SupportTicket::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'message' => 'required|string|max:5000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip|max:10240',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('support_attachments', 'local');
        }

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
            'attachment_path' => $attachmentPath,
            'is_internal' => false,
        ]);

        // Reopen ticket if resolved/closed
        if (in_array($ticket->status, ['Resolved', 'Closed'])) {
            $ticket->update(['status' => 'In Progress']);
        }

        return back()->with('success', 'Your reply has been sent.');
    }

    /**
     * MODULE 8 — CLOSE SUPPORT TICKET
     */
    public function closeTicket($id)
    {
        $ticket = SupportTicket::where('user_id', Auth::id())->findOrFail($id);
        $ticket->update([
            'status' => 'Closed',
            'closed_at' => now(),
        ]);

        return back()->with('success', "Ticket #{$ticket->ticket_no} has been closed.");
    }

    /**
     * MODULE 9 — MY PROFILE
     */
    public function profile()
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        // KYC Verification Summary
        $kycVerified = !empty($customer->pan_number) && !empty($customer->aadhaar_number);

        return view('customer.profile', compact('user', 'customer', 'kycVerified'));
    }

    /**
     * MODULE 9 — UPDATE MY PROFILE
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15|unique:users,phone,' . $user->id,
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:500',
            'employment_type' => 'nullable|string|max:100',
            'company_name' => 'nullable|string|max:255',
            'monthly_income' => 'nullable|numeric|min:0',
            'bank_name' => 'nullable|string|max:150',
            'pan_number' => 'nullable|string|max:10',
            'aadhaar_number' => 'nullable|string|max:12',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        $customerData = $request->only([
            'dob', 'gender', 'city', 'state', 'pincode', 'address',
            'employment_type', 'company_name', 'monthly_income', 'bank_name'
        ]);

        // Protect verified KYC fields if already set
        if (empty($customer->pan_number) && $request->filled('pan_number')) {
            $customerData['pan_number'] = strtoupper(trim($request->pan_number));
        }
        if (empty($customer->aadhaar_number) && $request->filled('aadhaar_number')) {
            $customerData['aadhaar_number'] = preg_replace('/\D/', '', $request->aadhaar_number);
        }

        $customer->update($customerData);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'customer_profile_updated',
            'description' => "Customer {$user->name} updated profile details",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => Customer::class,
            'entity_id' => $customer->id,
        ]);

        return back()->with('success', 'Profile details updated successfully!');
    }

    /**
     * MODULE 10 — SECURITY SETTINGS
     */
    public function security()
    {
        $user = Auth::user();
        $customer = $this->getCustomer();

        // Recent login activities
        $recentLogins = ActivityLog::where('user_id', $user->id)
            ->whereIn('action', ['user_login', 'customer_profile_updated', 'password_changed'])
            ->latest()
            ->take(5)
            ->get();

        return view('customer.security', compact('user', 'customer', 'recentLogins'));
    }

    /**
     * MODULE 10 — UPDATE PASSWORD
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Your new password cannot be the same as your current password.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'password_changed',
            'description' => "Customer changed their account password",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'entity_type' => User::class,
            'entity_id' => $user->id,
        ]);

        return back()->with('success', 'Your password has been changed successfully!');
    }

    /**
     * MODULE 10 — LOGOUT OTHER SESSIONS
     */
    public function logoutOtherSessions(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Password verification failed.']);
        }

        Auth::logoutOtherDevices($request->password);

        return back()->with('success', 'All other active browser sessions have been logged out.');
    }
}
