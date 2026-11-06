@extends('layouts.portal')

@section('portal_title', 'Apply for Loan — FINDEAL Customer Portal')
@section('page_title', 'Apply for Loan')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-8" x-data="{
    step: 1,
    maxStep: 6,
    categoryId: '{{ old('category_id', $draft->category_id ?? request('category_id', $categories->first()?->id ?? '')) }}',
    productId: '{{ old('product_id', $draft->product_id ?? request('product_id', '')) }}',
    lenderId: '{{ old('lender_id', $draft->lender_id ?? '') }}',
    requestedAmount: '{{ old('requested_amount', $draft->requested_amount ?? 500000) }}',
    tenureMonths: '{{ old('tenure_months', $draft->tenure_months ?? 36) }}',
    loanPurpose: '{{ old('loan_purpose', $draft->loan_details['loan_purpose'] ?? '') }}',
    employmentType: '{{ old('employment_type', $draft->loan_details['employment_type'] ?? ($customer->employment_type ?? 'Salaried')) }}',
    monthlyIncome: '{{ old('monthly_income', $draft->loan_details['monthly_income'] ?? ($customer->monthly_income ?? '')) }}',
    existingEmi: '{{ old('existing_emi', $draft->loan_details['existing_emi'] ?? '0') }}',
    companyName: '{{ old('company_name', $customer->company_name ?? '') }}',
    remarks: '{{ old('remarks', $draft->remarks ?? '') }}',
    
    get estimatedEmi() {
        const p = parseFloat(this.requestedAmount) || 0;
        const n = parseInt(this.tenureMonths) || 12;
        const r = (10.5 / 12) / 100; // estimated 10.5% p.a.
        if (p <= 0 || n <= 0) return 0;
        const emi = (p * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
        return Math.round(emi);
    },

    nextStep() {
        if (this.step < this.maxStep) this.step++;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    },
    prevStep() {
        if (this.step > 1) this.step--;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('customer.dashboard') }}" class="text-xs text-slate-500 hover:text-[#06345B] font-bold">Dashboard</a>
                <span class="text-xs text-slate-300">/</span>
                <span class="text-xs text-[#F4511E] font-black uppercase">Apply for Loan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Digital Loan Application</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Submit your details for rapid verification across 50+ institutional bank partners.</p>
        </div>

        @if($draft)
            <div class="px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold flex items-center gap-2 shrink-0">
                <i data-lucide="edit-3" class="w-3.5 h-3.5 text-amber-600"></i>
                <span>Editing Draft #{{ $draft->application_no }}</span>
            </div>
        @endif
    </div>

    <!-- Error Handling -->
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
            <div class="flex items-center gap-2 font-black text-rose-900">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Please review the following errors:
            </div>
            @foreach ($errors->all() as $error)
                <p class="pl-6">&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Stepper Navigation Indicator -->
    <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-2xs">
        <div class="grid grid-cols-6 gap-2">
            @php
                $steps = [
                    1 => ['title' => 'Loan Type', 'icon' => 'layers'],
                    2 => ['title' => 'Applicant', 'icon' => 'user'],
                    3 => ['title' => 'Employment', 'icon' => 'briefcase'],
                    4 => ['title' => 'Requirements', 'icon' => 'calculator'],
                    5 => ['title' => 'Documents', 'icon' => 'upload-cloud'],
                    6 => ['title' => 'Review', 'icon' => 'check-circle-2'],
                ];
            @endphp

            @foreach($steps as $num => $s)
                <button type="button" @click="step = {{ $num }}" 
                        class="flex flex-col items-center text-center p-2 rounded-xl transition-all"
                        :class="step === {{ $num }} ? 'bg-[#06345B] text-white shadow-xs' : (step > {{ $num }} ? 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'text-slate-400 hover:bg-slate-50')">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-black mb-1"
                         :class="step === {{ $num }} ? 'bg-[#F4511E] text-white' : (step > {{ $num }} ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600')">
                        <template x-if="step > {{ $num }}">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </template>
                        <template x-if="step <= {{ $num }}">
                            <span>{{ $num }}</span>
                        </template>
                    </div>
                    <span class="text-[10px] font-extrabold uppercase tracking-tight hidden sm:block">{{ $s['title'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Application Form -->
    <form action="{{ route('customer.apply.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($draft)
            <input type="hidden" name="draft_id" value="{{ $draft->id }}">
        @endif

        <!-- ======================================================== -->
        <!-- STEP 1: LOAN TYPE & CATEGORY SELECTION                   -->
        <!-- ======================================================== -->
        <div x-show="step === 1" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-black text-[#172B45]">Step 1: Choose Loan Category</h2>
                <p class="text-xs text-slate-500 mt-1">Select the borrowing scheme that best suits your requirements.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categories as $cat)
                    <label class="relative p-5 rounded-2xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                           :class="categoryId == '{{ $cat->id }}' ? 'border-[#06345B] bg-blue-50/40 shadow-xs ring-2 ring-[#06345B]/10' : 'border-slate-200 hover:border-slate-300 bg-white'">
                        <input type="radio" name="category_id" value="{{ $cat->id }}" x-model="categoryId" class="sr-only" required>
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center mb-3">
                                <i data-lucide="{{ $cat->icon ?: 'landmark' }}" class="w-5 h-5 text-[#F4511E]"></i>
                            </div>
                            <h3 class="font-black text-[#172B45] text-sm">{{ $cat->name }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $cat->description ?: 'Fast-track approval with minimal paperwork.' }}</p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="font-bold text-[#064A78]">Available Partner Banks</span>
                            <i data-lucide="check-circle" class="w-4 h-4" :class="categoryId == '{{ $cat->id }}' ? 'text-[#06345B]' : 'text-slate-300'"></i>
                        </div>
                    </label>
                @endforeach
            </div>

            <!-- Optional Product / Scheme selector -->
            <div class="pt-4 border-t border-slate-100">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Specific Loan Product (Optional)</label>
                <select name="product_id" x-model="productId" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                    <option value="">-- Let lender assign best matching product --</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->category?->name }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end pt-4">
                <button type="button" @click="nextStep()" class="px-6 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <span>Continue to Applicant Details</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- STEP 2: APPLICANT DETAILS (PRE-FILLED)                    -->
        <!-- ======================================================== -->
        <div x-show="step === 2" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-black text-[#172B45]">Step 2: Applicant Information</h2>
                <p class="text-xs text-slate-500 mt-1">Pre-filled with your verified FINDEAL customer record.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Full Legal Name</label>
                    <input type="text" value="{{ $user->name }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Registered Email</label>
                    <input type="email" value="{{ $user->email }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Mobile Number</label>
                    <input type="text" value="{{ $user->phone }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">PAN Card Number</label>
                    <input type="text" value="{{ $customer->pan_number ?: 'Pending KYC' }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">City</label>
                    <input type="text" value="{{ $customer->city ?: 'N/A' }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">State</label>
                    <input type="text" value="{{ $customer->state ?: 'N/A' }}" readonly class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-bold text-slate-700 cursor-not-allowed">
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 text-xs flex items-center gap-2.5">
                <i data-lucide="shield-check" class="w-4 h-4 text-[#064A78] shrink-0"></i>
                <span>To update your identity or contact information, visit <a href="{{ route('customer.profile') }}" target="_blank" class="font-bold underline">My Profile</a>.</span>
            </div>

            <div class="flex justify-between pt-4">
                <button type="button" @click="prevStep()" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider flex items-center gap-2 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
                </button>
                <button type="button" @click="nextStep()" class="px-6 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <span>Next: Employment Details</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- STEP 3: EMPLOYMENT & INCOME DETAILS                      -->
        <!-- ======================================================== -->
        <div x-show="step === 3" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-black text-[#172B45]">Step 3: Employment & Income Details</h2>
                <p class="text-xs text-slate-500 mt-1">Lenders use these parameters to determine eligibility and debt-to-income ratio.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Employment Type <span class="text-rose-500">*</span></label>
                    <select name="employment_type" x-model="employmentType" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="Salaried">Salaried (Private / MNC / Govt)</option>
                        <option value="Self-Employed Professional">Self-Employed Professional (Doctor, CA, Lawyer)</option>
                        <option value="Self-Employed Business">Self-Employed Business / Trader</option>
                        <option value="Contractor / Consultant">Contractor / Consultant</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Employer / Business Name</label>
                    <input type="text" name="company_name" x-model="companyName" placeholder="e.g. Infosys / ABC Enterprises"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Net Monthly Income (₹) <span class="text-rose-500">*</span></label>
                    <input type="number" name="monthly_income" x-model="monthlyIncome" required min="1000" placeholder="e.g. 75000"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Existing Monthly EMI Obligations (₹)</label>
                    <input type="number" name="existing_emi" x-model="existingEmi" min="0" placeholder="e.g. 15000 (0 if none)"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>
            </div>

            <div class="flex justify-between pt-4">
                <button type="button" @click="prevStep()" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider flex items-center gap-2 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
                </button>
                <button type="button" @click="nextStep()" class="px-6 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <span>Next: Loan Requirements</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- STEP 4: LOAN REQUIREMENTS & ESTIMATOR                    -->
        <!-- ======================================================== -->
        <div x-show="step === 4" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-black text-[#172B45]">Step 4: Loan Requirements</h2>
                <p class="text-xs text-slate-500 mt-1">Specify loan amount, tenure, and optional preferred institutional lender.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Amount Slider & Input -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Requested Loan Amount (₹) <span class="text-rose-500">*</span></label>
                    <input type="number" name="requested_amount" x-model="requestedAmount" min="10000" max="100000000" step="10000" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-lg font-black text-[#172B45] focus:outline-none focus:border-[#06345B]">
                    <input type="range" min="50000" max="10000000" step="50000" x-model="requestedAmount" class="w-full accent-[#06345B]">
                    <div class="flex justify-between text-[11px] text-slate-400 font-bold">
                        <span>₹50,000</span>
                        <span>₹1 Crore</span>
                    </div>
                </div>

                <!-- Tenure Selection -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Preferred Tenure (Months) <span class="text-rose-500">*</span></label>
                    <select name="tenure_months" x-model="tenureMonths" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-bold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="12">12 Months (1 Year)</option>
                        <option value="24">24 Months (2 Years)</option>
                        <option value="36">36 Months (3 Years)</option>
                        <option value="48">48 Months (4 Years)</option>
                        <option value="60">60 Months (5 Years)</option>
                        <option value="84">84 Months (7 Years)</option>
                        <option value="120">120 Months (10 Years)</option>
                        <option value="180">180 Months (15 Years)</option>
                        <option value="240">240 Months (20 Years)</option>
                        <option value="300">300 Months (25 Years)</option>
                    </select>

                    <!-- Real-time Estimated EMI card -->
                    <div class="p-4 rounded-2xl bg-[#06345B] text-white">
                        <div class="flex justify-between items-center text-xs text-slate-300">
                            <span>Estimated Monthly EMI</span>
                            <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded">@ 10.5% p.a.</span>
                        </div>
                        <div class="text-2xl font-black text-white mt-1">
                            ₹<span x-text="estimatedEmi.toLocaleString()"></span> / mo
                        </div>
                    </div>
                </div>

                <!-- Loan Purpose -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Loan Purpose / Remarks</label>
                    <input type="text" name="loan_purpose" x-model="loanPurpose" placeholder="e.g. Home Renovation, Working Capital, Education Expenses"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <!-- Preferred Lender -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Preferred Lender (Optional)</label>
                    <select name="lender_id" x-model="lenderId" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="">-- No preference (Auto-allocate best approval probability) --</option>
                        @foreach($lenders as $lender)
                            <option value="{{ $lender->id }}">{{ $lender->name }} ({{ $lender->type }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-between pt-4">
                <button type="button" @click="prevStep()" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider flex items-center gap-2 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
                </button>
                <button type="button" @click="nextStep()" class="px-6 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <span>Next: KYC Documents</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- STEP 5: DOCUMENT UPLOADS                                 -->
        <!-- ======================================================== -->
        <div x-show="step === 5" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-black text-[#172B45]">Step 5: Document Uploads</h2>
                <p class="text-xs text-slate-500 mt-1">Upload clear scanned copies or photos (PDF, PNG, JPG up to 10MB each).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- PAN Card -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F8FAFC] space-y-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="file-text" class="w-4 h-4 text-[#064A78]"></i>
                        <span class="text-xs font-bold text-[#172B45]">PAN Card</span>
                    </div>
                    <input type="file" name="pan_file" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>

                <!-- Aadhaar / ID Proof -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F8FAFC] space-y-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="shield" class="w-4 h-4 text-[#064A78]"></i>
                        <span class="text-xs font-bold text-[#172B45]">Aadhaar / Passport / Voter ID</span>
                    </div>
                    <input type="file" name="aadhaar_file" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>

                <!-- Income Proof -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F8FAFC] space-y-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="receipt" class="w-4 h-4 text-[#064A78]"></i>
                        <span class="text-xs font-bold text-[#172B45]">Salary Slip / ITR / Form 16</span>
                    </div>
                    <input type="file" name="income_proof" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>

                <!-- Bank Statement -->
                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F8FAFC] space-y-2">
                    <div class="flex items-center gap-2">
                        <i data-lucide="landmark" class="w-4 h-4 text-[#064A78]"></i>
                        <span class="text-xs font-bold text-[#172B45]">Bank Statement (Last 6 Months)</span>
                    </div>
                    <input type="file" name="bank_statement" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>
            </div>

            <p class="text-[11px] text-slate-400 font-medium">You can also upload additional or replacement documents later via your secure Document Vault.</p>

            <div class="flex justify-between pt-4">
                <button type="button" @click="prevStep()" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider flex items-center gap-2 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
                </button>
                <button type="button" @click="nextStep()" class="px-6 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider flex items-center gap-2">
                    <span>Next: Review & Submit</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <!-- ======================================================== -->
        <!-- STEP 6: SUMMARY REVIEW & FINAL SUBMISSION                -->
        <!-- ======================================================== -->
        <div x-show="step === 6" x-cloak class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-black text-[#172B45]">Step 6: Review & Final Submission</h2>
                <p class="text-xs text-slate-500 mt-1">Please confirm all information before submitting to our credit underwriting desk.</p>
            </div>

            <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Applicant Name</span>
                        <span class="font-bold text-[#172B45]">{{ $user->name }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Requested Amount</span>
                        <span class="font-black text-xl text-[#06345B]">₹<span x-text="Number(requestedAmount).toLocaleString()"></span></span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Tenure</span>
                        <span class="font-bold text-slate-800"><span x-text="tenureMonths"></span> Months</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Estimated EMI</span>
                        <span class="font-bold text-[#F4511E]">₹<span x-text="estimatedEmi.toLocaleString()"></span> / mo</span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Employment</span>
                        <span class="font-bold text-slate-800" x-text="employmentType"></span>
                    </div>
                    <div>
                        <span class="block text-[10px] text-slate-400 font-bold uppercase">Monthly Income</span>
                        <span class="font-bold text-slate-800">₹<span x-text="Number(monthlyIncome || 0).toLocaleString()"></span></span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200 text-xs text-slate-500" x-show="loanPurpose">
                    <span class="font-bold text-slate-700">Purpose: </span>
                    <span x-text="loanPurpose"></span>
                </div>
            </div>

            <!-- Additional Remarks Input -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Additional Instructions / Notes (Optional)</label>
                <textarea name="remarks" x-model="remarks" rows="2" placeholder="Any specific requirements or instructions for our loan officer..."
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]"></textarea>
            </div>

            <!-- Submission Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <button type="button" @click="prevStep()" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Edit Application
                </button>

                <div class="flex items-center gap-3">
                    <!-- Save as Draft Button -->
                    <button type="submit" name="action" value="draft"
                            class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition">
                        <i data-lucide="save" class="w-4 h-4"></i> Save Draft
                    </button>

                    <!-- Final Submit Button -->
                    <button type="submit" name="action" value="submit"
                            class="px-7 py-3 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-black text-xs uppercase tracking-wider shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4"></i> Submit Application
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection
