@extends('layouts.portal')

@section('portal_title', 'Create Loan Application - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="max-w-5xl mx-auto space-y-6" 
     x-data="{
        selectedCategory: '{{ old('category_id', $lead?->loan_category_id ?? '') }}',
        categoriesMap: {
            @foreach($categories as $cat)
                '{{ $cat->id }}': '{{ strtolower($cat->slug) }}',
            @endforeach
        },
        get currentSlug() {
            return this.categoriesMap[this.selectedCategory] || '';
        }
     }">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('partner.applications') }}" class="text-xs font-bold text-[#064A78] hover:underline flex items-center gap-1 mb-1">
                ← Back to My Applications
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create Customer Loan Application</h1>
            <p class="text-slate-500 text-sm">Select the loan product category to load tailored application fields and document checklist requirements.</p>
        </div>
    </div>

    <!-- Error Alerts -->
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
                <p>&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-xs">
        <form action="{{ route('partner.applications.store') }}" method="POST" class="space-y-8 text-xs">
            @csrf

            <!-- SECTION 1: CUSTOMER SELECTION -->
            <div class="space-y-3" x-data="{ applicantMode: '{{ old('applicant_mode', 'existing') }}' }">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-100 pb-2 gap-2">
                    <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="user-check" class="w-4 h-4 text-[#F4511E]"></i> 1. Applicant / Customer Profile
                    </h3>
                    @if(!$customer)
                        <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl text-xs font-bold">
                            <button type="button" @click="applicantMode = 'existing'" 
                                    :class="applicantMode === 'existing' ? 'bg-white text-[#06345B] shadow-2xs' : 'text-slate-500 hover:text-slate-900'"
                                    class="px-3 py-1 rounded-lg transition">
                                Sourced Customer
                            </button>
                            <button type="button" @click="applicantMode = 'new'" 
                                    :class="applicantMode === 'new' ? 'bg-[#06345B] text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900'"
                                    class="px-3 py-1 rounded-lg transition flex items-center gap-1">
                                <i data-lucide="user-plus" class="w-3 h-3"></i> Quick New Applicant
                            </button>
                        </div>
                    @endif
                </div>

                @if($customer)
                    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                    <input type="hidden" name="applicant_mode" value="existing">
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                        <div class="space-y-0.5">
                            <span class="font-black text-slate-900 text-sm block">{{ $customer->user->name ?? 'Customer' }}</span>
                            <span class="text-slate-600 text-xs">Phone: <strong>{{ $customer->user->phone ?? 'N/A' }}</strong> &bull; Email: <strong>{{ $customer->user->email ?? 'N/A' }}</strong> &bull; City: <strong>{{ $customer->city ?? 'N/A' }}</strong></span>
                        </div>
                        <span class="px-3 py-1 bg-emerald-600 text-white rounded-xl text-[10px] font-black uppercase tracking-wider shadow-xs">
                            Selected Applicant
                        </span>
                    </div>
                @else
                    <input type="hidden" name="applicant_mode" :value="applicantMode">

                    <!-- Mode A: Select Existing Customer -->
                    <div x-show="applicantMode === 'existing'" class="space-y-2">
                        <label class="block font-bold text-slate-700">Select Sourced Customer Profile *</label>
                        <select name="customer_id" :disabled="applicantMode !== 'existing'" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800 focus:ring-2 focus:ring-[#064A78]">
                            <option value="">Select Sourced Customer...</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->user->name ?? 'Customer' }} ({{ $c->user->phone ?? 'N/A' }}) - {{ $c->city ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400">If the customer is not listed here, toggle "Quick New Applicant" above to register them directly.</p>
                    </div>

                    <!-- Mode B: Quick New Applicant Registration -->
                    <div x-show="applicantMode === 'new'" class="p-5 rounded-2xl bg-sky-50/50 border border-sky-100 space-y-4">
                        <div class="flex items-center gap-2 text-sky-900 font-extrabold text-xs">
                            <i data-lucide="sparkles" class="w-4 h-4 text-sky-600"></i> Register New Customer Profile Automatically
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Customer Full Name *</label>
                                <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" :disabled="applicantMode !== 'new'" placeholder="Full legal name" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-medium">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Mobile Number *</label>
                                <input type="text" name="applicant_phone" value="{{ old('applicant_phone') }}" :disabled="applicantMode !== 'new'" placeholder="10-digit mobile" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-medium">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                                <input type="email" name="applicant_email" value="{{ old('applicant_email') }}" :disabled="applicantMode !== 'new'" placeholder="applicant@email.com" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-medium">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">PAN Card Number</label>
                                <input type="text" name="applicant_pan" value="{{ old('applicant_pan') }}" :disabled="applicantMode !== 'new'" placeholder="e.g. ABCDE1234F" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-medium uppercase">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">City / Location</label>
                                <input type="text" name="applicant_city" value="{{ old('applicant_city') }}" :disabled="applicantMode !== 'new'" placeholder="Current city" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white font-medium">
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- SECTION 2: BASIC LOAN SPECIFICATIONS -->
            <div class="space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <i data-lucide="layers" class="w-4 h-4 text-sky-500"></i> 2. Loan Category & Scheme Selection
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Category *</label>
                        <select name="category_id" x-model="selectedCategory" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-black text-slate-900 text-sm focus:ring-2 focus:ring-[#064A78]">
                            <option value="">Select Loan Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Specific Scheme / Product (Optional)</label>
                        <select name="product_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 focus:ring-2 focus:ring-[#064A78]">
                            <option value="">Best Matching Lender Scheme</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ old('product_id') == $prod->id ? 'selected' : '' }}>
                                    {{ $prod->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Requested Loan Amount (INR) *</label>
                        <input type="number" name="requested_amount" min="10000" step="5000" value="{{ old('requested_amount', $lead?->requested_amount ?? 500000) }}" required 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-black text-slate-900 text-sm focus:ring-2 focus:ring-[#064A78]">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tenure (Months) *</label>
                        <input type="number" name="tenure_months" min="3" max="360" value="{{ old('tenure_months', 60) }}" required 
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800 focus:ring-2 focus:ring-[#064A78]">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block font-bold text-slate-700 mb-1">Primary Loan Purpose</label>
                        <input type="text" name="loan_purpose" value="{{ old('loan_purpose') }}" placeholder="e.g. Business Expansion, Home Construction, Higher Studies, Debt Consolidation" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-medium">
                    </div>
                </div>
            </div>

            <!-- SECTION 3: CATEGORY-WISE DYNAMIC APPLICATION FIELDS -->
            <div class="space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2 flex items-center gap-2">
                    <i data-lucide="sliders" class="w-4 h-4 text-amber-500"></i> 3. Loan-Type Specific Details
                </h3>

                <!-- Placeholder message when no category is selected -->
                <div x-show="!selectedCategory" class="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-slate-500">
                    <p class="font-bold text-sm">Please select a Loan Category above to display relevant dynamic fields.</p>
                </div>

                <!-- 3.1 SALARIED PERSONAL LOAN FORM -->
                <div x-show="currentSlug.includes('personal')" class="p-6 rounded-2xl bg-indigo-50/40 border border-indigo-100 space-y-4">
                    <div class="flex items-center gap-2 text-indigo-900 font-black text-sm">
                        <i data-lucide="user" class="w-4 h-4 text-indigo-600"></i> Salaried Personal Loan Employment & Financial Profile
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Employment Type</label>
                            <select name="employment_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="Salaried">Salaried</option>
                                <option value="Self-Employed Professional">Self-Employed Professional</option>
                                <option value="Self-Employed Business">Self-Employed Business</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Employer / Company Name</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}" placeholder="e.g. TCS, Infosys, Govt Dept" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Designation</label>
                            <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Senior Manager" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Monthly Gross Income (INR)</label>
                            <input type="number" name="monthly_gross_income" value="{{ old('monthly_gross_income') }}" placeholder="e.g. 75000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Monthly Net Income / Take-Home (INR)</label>
                            <input type="number" name="monthly_net_income" value="{{ old('monthly_net_income') }}" placeholder="e.g. 65000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Salary Credit Bank</label>
                            <input type="text" name="salary_credit_bank" value="{{ old('salary_credit_bank') }}" placeholder="e.g. HDFC Bank, SBI" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Total Work Experience (Years)</label>
                            <input type="number" step="0.5" name="total_experience_years" value="{{ old('total_experience_years') }}" placeholder="e.g. 5" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Current Job Tenure (Years)</label>
                            <input type="number" step="0.5" name="current_job_tenure_years" value="{{ old('current_job_tenure_years') }}" placeholder="e.g. 2" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Existing Monthly EMI Obligations (INR)</label>
                            <input type="number" name="existing_emi" value="{{ old('existing_emi', 0) }}" placeholder="e.g. 15000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                    </div>
                </div>

                <!-- 3.2 BUSINESS / MSME / COMMERCIAL / MICRO LOAN FORM -->
                <div x-show="currentSlug.includes('business') || currentSlug.includes('msme') || currentSlug.includes('commercial-loan') || currentSlug.includes('micro')" class="p-6 rounded-2xl bg-amber-50/40 border border-amber-100 space-y-4">
                    <div class="flex items-center gap-2 text-amber-900 font-black text-sm">
                        <i data-lucide="building" class="w-4 h-4 text-amber-600"></i> Business & MSME Enterprise Profile
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Business Name / Firm Name</label>
                            <input type="text" name="business_name" value="{{ old('business_name') }}" placeholder="e.g. Apex Traders Pvt Ltd" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Entity Constitution</label>
                            <select name="constitution" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="Proprietorship">Proprietorship</option>
                                <option value="Partnership">Partnership</option>
                                <option value="LLP">LLP</option>
                                <option value="Pvt Ltd">Private Limited</option>
                                <option value="Public Ltd">Public Limited</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Business Vintage (Years)</label>
                            <input type="number" step="0.5" name="business_vintage_years" value="{{ old('business_vintage_years') }}" placeholder="e.g. 4.5" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">GST Number</label>
                            <input type="text" name="gst_number" value="{{ old('gst_number') }}" placeholder="22AAAAA0000A1Z5" class="w-full px-3 py-2 rounded-xl border border-slate-200 uppercase font-mono font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Udyam / MSME Registration No.</label>
                            <input type="text" name="udyam_number" value="{{ old('udyam_number') }}" placeholder="UDYAM-XX-00-0000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Trade License / Registration No.</label>
                            <input type="text" name="trade_license_number" value="{{ old('trade_license_number') }}" placeholder="e.g. TRD-998877" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Annual Turnover (INR)</label>
                            <input type="number" name="annual_turnover" value="{{ old('annual_turnover') }}" placeholder="e.g. 15000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Annual Net Profit (INR)</label>
                            <input type="number" name="annual_net_profit" value="{{ old('annual_net_profit') }}" placeholder="e.g. 1800000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Primary Business Bank</label>
                            <input type="text" name="primary_bank_account" value="{{ old('primary_bank_account') }}" placeholder="e.g. ICICI Bank Current Account" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block font-bold text-slate-700 mb-1">Business Address & Operations Location</label>
                            <input type="text" name="business_address" value="{{ old('business_address') }}" placeholder="Complete business address" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                    </div>
                </div>

                <!-- 3.3 HOME LOAN / LAP / MORTGAGE / PROPERTY LOAN FORM -->
                <div x-show="currentSlug.includes('home') || currentSlug.includes('lap') || currentSlug.includes('mortgage') || currentSlug.includes('property')" class="p-6 rounded-2xl bg-emerald-50/40 border border-emerald-100 space-y-4">
                    <div class="flex items-center gap-2 text-emerald-900 font-black text-sm">
                        <i data-lucide="home" class="w-4 h-4 text-emerald-600"></i> Property & Collateral Details
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Property Type</label>
                            <select name="property_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="Residential Apartment">Residential Apartment</option>
                                <option value="Independent House / Villa">Independent House / Villa</option>
                                <option value="Commercial Shop / Office">Commercial Shop / Office</option>
                                <option value="Residential Plot">Residential Plot</option>
                                <option value="Industrial Property">Industrial Property</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Property Ownership</label>
                            <select name="ownership_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="Sole Owner">Sole Owner</option>
                                <option value="Joint Ownership">Joint Ownership</option>
                                <option value="Ancestral Property">Ancestral Property</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Property Owner Name(s)</label>
                            <input type="text" name="property_owner_name" value="{{ old('property_owner_name') }}" placeholder="As per title deed" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Estimated Market Value (INR)</label>
                            <input type="number" name="estimated_market_value" value="{{ old('estimated_market_value') }}" placeholder="e.g. 5000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Purchase / Agreement Value (INR)</label>
                            <input type="number" name="purchase_value" value="{{ old('purchase_value') }}" placeholder="e.g. 4500000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Construction / Project Status</label>
                            <select name="construction_status" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="Ready to Move">Ready to Move</option>
                                <option value="Under Construction">Under Construction</option>
                                <option value="Plot Purchase & Construction">Plot Purchase & Construction</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 mb-1">Property Address & Pincode</label>
                            <input type="text" name="property_address" value="{{ old('property_address') }}" placeholder="Full property location" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Existing Mortgage Outstanding (INR)</label>
                            <input type="number" name="existing_mortgage_outstanding" value="{{ old('existing_mortgage_outstanding', 0) }}" placeholder="e.g. 0 if unencumbered" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                    </div>
                </div>

                <!-- 3.4 CAR / VEHICLE LOAN FORM -->
                <div x-show="currentSlug.includes('car') || currentSlug.includes('auto') || currentSlug.includes('used-car')" class="p-6 rounded-2xl bg-sky-50/40 border border-sky-100 space-y-4">
                    <div class="flex items-center gap-2 text-sky-900 font-black text-sm">
                        <i data-lucide="car" class="w-4 h-4 text-sky-600"></i> Vehicle Specifications & Pricing
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Vehicle Category</label>
                            <select name="vehicle_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="New Car">New Car</option>
                                <option value="Used Car">Used Car</option>
                                <option value="Pre-Owned Certified">Pre-Owned Certified</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Manufacturer & Model</label>
                            <input type="text" name="vehicle_model" value="{{ old('vehicle_model') }}" placeholder="e.g. Hyundai Creta SX O" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Dealer / Seller Name</label>
                            <input type="text" name="dealer_name" value="{{ old('dealer_name') }}" placeholder="e.g. Capital Hyundai" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Ex-Showroom / Agreement Price (INR)</label>
                            <input type="number" name="ex_showroom_price" value="{{ old('ex_showroom_price') }}" placeholder="e.g. 1400000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">On-Road Total Price (INR)</label>
                            <input type="number" name="on_road_price" value="{{ old('on_road_price') }}" placeholder="e.g. 1650000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Down Payment Planned (INR)</label>
                            <input type="number" name="down_payment" value="{{ old('down_payment') }}" placeholder="e.g. 350000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>

                        <!-- Used Car Extra Fields -->
                        <div x-show="currentSlug.includes('used-car')" class="md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-4 pt-2 border-t border-sky-100">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Registration Number</label>
                                <input type="text" name="registration_number" value="{{ old('registration_number') }}" placeholder="DL-01-AB-1234" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono font-bold uppercase">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Registration Year</label>
                                <input type="number" name="registration_year" value="{{ old('registration_year') }}" placeholder="e.g. 2021" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Vehicle Valuation Amount (INR)</label>
                                <input type="number" name="vehicle_valuation" value="{{ old('vehicle_valuation') }}" placeholder="e.g. 850000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3.5 COMMERCIAL VEHICLE / TWO-WHEELER LOAN FORM -->
                <div x-show="currentSlug.includes('commercial-vehicle') || currentSlug.includes('two-wheeler')" class="p-6 rounded-2xl bg-teal-50/40 border border-teal-100 space-y-4">
                    <div class="flex items-center gap-2 text-teal-900 font-black text-sm">
                        <i data-lucide="truck" class="w-4 h-4 text-teal-600"></i> Commercial & Two-Wheeler Specifications
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Vehicle Type</label>
                            <input type="text" name="commercial_vehicle_type" value="{{ old('commercial_vehicle_type') }}" placeholder="e.g. Tipper Truck / Bus / Two-Wheeler" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Brand & Model</label>
                            <input type="text" name="commercial_model" value="{{ old('commercial_model') }}" placeholder="e.g. Tata Prima / Royal Enfield" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Vehicle Valuation / Price (INR)</label>
                            <input type="number" name="commercial_vehicle_value" value="{{ old('commercial_vehicle_value') }}" placeholder="e.g. 2800000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Permit Type (if Commercial)</label>
                            <input type="text" name="permit_details" value="{{ old('permit_details') }}" placeholder="e.g. National Goods Permit" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Dealer Name</label>
                            <input type="text" name="commercial_dealer" value="{{ old('commercial_dealer') }}" placeholder="Authorized Dealership" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Down Payment (INR)</label>
                            <input type="number" name="commercial_down_payment" value="{{ old('commercial_down_payment') }}" placeholder="e.g. 500000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                    </div>
                </div>

                <!-- 3.6 EDUCATION LOAN FORM -->
                <div x-show="currentSlug.includes('education')" class="p-6 rounded-2xl bg-purple-50/40 border border-purple-100 space-y-4">
                    <div class="flex items-center gap-2 text-purple-900 font-black text-sm">
                        <i data-lucide="graduation-cap" class="w-4 h-4 text-purple-600"></i> Academic & Course Details
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Student Full Name</label>
                            <input type="text" name="student_name" value="{{ old('student_name') }}" placeholder="Student Name" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Degree / Course Name</label>
                            <input type="text" name="course_degree" value="{{ old('course_degree') }}" placeholder="e.g. MS in Data Science / MBA" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">College / University Name</label>
                            <input type="text" name="college_university" value="{{ old('college_university') }}" placeholder="e.g. IIT Delhi / NYU" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Country / Location</label>
                            <input type="text" name="country_state" value="{{ old('country_state') }}" placeholder="e.g. USA / India" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Total Tuition Fee (INR)</label>
                            <input type="number" name="tuition_fee" value="{{ old('tuition_fee') }}" placeholder="e.g. 2500000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Living & Hostel Expenses (INR)</label>
                            <input type="number" name="living_cost" value="{{ old('living_cost') }}" placeholder="e.g. 800000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Co-Applicant / Parent Name</label>
                            <input type="text" name="co_applicant_name" value="{{ old('co_applicant_name') }}" placeholder="Parent / Guardian Name" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Co-Applicant Relationship</label>
                            <input type="text" name="co_applicant_relation" value="{{ old('co_applicant_relation') }}" placeholder="Father / Mother / Spouse" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Co-Applicant Annual Income (INR)</label>
                            <input type="number" name="co_applicant_income" value="{{ old('co_applicant_income') }}" placeholder="e.g. 1200000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                    </div>
                </div>

                <!-- 3.7 GOLD LOAN FORM -->
                <div x-show="currentSlug.includes('gold')" class="p-6 rounded-2xl bg-yellow-50/40 border border-yellow-200 space-y-4">
                    <div class="flex items-center gap-2 text-yellow-900 font-black text-sm">
                        <i data-lucide="coins" class="w-4 h-4 text-yellow-600"></i> Gold Security Details
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Gold Owner Name</label>
                            <input type="text" name="gold_owner_name" value="{{ old('gold_owner_name') }}" placeholder="Owner Name" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Gold Ornaments Description</label>
                            <input type="text" name="gold_type" value="{{ old('gold_type') }}" placeholder="e.g. Bangles, Chains, Coins" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Approximate Net Weight (Grams)</label>
                            <input type="number" step="0.1" name="approx_weight_grams" value="{{ old('approx_weight_grams') }}" placeholder="e.g. 150.5" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Gold Purity</label>
                            <select name="purity_karat" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="22 Karat">22 Karat (916 Hallmarked)</option>
                                <option value="24 Karat">24 Karat (999 Pure)</option>
                                <option value="20 Karat">20 Karat</option>
                                <option value="18 Karat">18 Karat</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Estimated Market Value (INR)</label>
                            <input type="number" name="estimated_market_value" value="{{ old('estimated_market_value') }}" placeholder="Calculated by Assayer" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pledge Declaration</label>
                            <input type="text" name="existing_gold_loan" value="{{ old('existing_gold_loan') }}" placeholder="Unencumbered / Existing Pledge Transfer" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>
                    </div>
                </div>

                <!-- 3.8 LOAN AGAINST SECURITIES / FD FORM -->
                <div x-show="currentSlug.includes('securities') || currentSlug.includes('fd')" class="p-6 rounded-2xl bg-cyan-50/40 border border-cyan-100 space-y-4">
                    <div class="flex items-center gap-2 text-cyan-900 font-black text-sm">
                        <i data-lucide="shield-check" class="w-4 h-4 text-cyan-600"></i> Financial Assets & Securities Pledged
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <template x-if="currentSlug.includes('securities')">
                            <div class="contents">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Security Type</label>
                                    <select name="security_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                        <option value="Mutual Funds">Mutual Funds</option>
                                        <option value="Equity Shares">Equity Shares</option>
                                        <option value="Sovereign Gold Bonds">Sovereign Gold Bonds</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Demat / Folio Account No.</label>
                                    <input type="text" name="demat_account_no" value="{{ old('demat_account_no') }}" placeholder="IN300000000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono font-bold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Current Portfolio Value (INR)</label>
                                    <input type="number" name="current_portfolio_value" value="{{ old('current_portfolio_value') }}" placeholder="e.g. 1000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                                </div>
                            </div>
                        </template>
                        <template x-if="currentSlug.includes('fd')">
                            <div class="contents">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">FD Bank Name</label>
                                    <input type="text" name="fd_bank_name" value="{{ old('fd_bank_name') }}" placeholder="e.g. HDFC Bank" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">FD Receipt (FDR) No.</label>
                                    <input type="text" name="fd_number" value="{{ old('fd_number') }}" placeholder="FD-11223344" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono font-bold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">FD Principal Amount (INR)</label>
                                    <input type="number" name="fd_amount" value="{{ old('fd_amount') }}" placeholder="e.g. 500000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Maturity Date</label>
                                    <input type="date" name="maturity_date" value="{{ old('maturity_date') }}" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Maturity Value (INR)</label>
                                    <input type="number" name="maturity_amount" value="{{ old('maturity_amount') }}" placeholder="e.g. 580000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- 3.9 DOCTOR / PROFESSIONAL LOAN FORM -->
                <div x-show="currentSlug.includes('doctor') || currentSlug.includes('professional')" class="p-6 rounded-2xl bg-rose-50/40 border border-rose-100 space-y-4">
                    <div class="flex items-center gap-2 text-rose-900 font-black text-sm">
                        <i data-lucide="award" class="w-4 h-4 text-rose-600"></i> Doctor & Professional Credentials
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Profession</label>
                            <select name="profession_type" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                                <option value="Medical Doctor (MBBS/MD/MS)">Medical Doctor (MBBS/MD/MS)</option>
                                <option value="Dentist (BDS/MDS)">Dentist (BDS/MDS)</option>
                                <option value="Chartered Accountant (CA)">Chartered Accountant (CA)</option>
                                <option value="Company Secretary (CS)">Company Secretary (CS)</option>
                                <option value="Advocate / Lawyer">Advocate / Lawyer</option>
                                <option value="Architect / Engineer">Architect / Engineer</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Registration / Council No.</label>
                            <input type="text" name="registration_number" value="{{ old('registration_number') }}" placeholder="e.g. MCI-12345" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Highest Degree / Qualification</label>
                            <input type="text" name="degree_qualification" value="{{ old('degree_qualification') }}" placeholder="e.g. MD (Medicine)" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Clinic / Firm Name</label>
                            <input type="text" name="practice_name" value="{{ old('practice_name') }}" placeholder="e.g. Healing Touch Clinic" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Years in Practice</label>
                            <input type="number" step="0.5" name="practice_vintage_years" value="{{ old('practice_vintage_years') }}" placeholder="e.g. 6" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Annual Professional Income (INR)</label>
                            <input type="number" name="annual_professional_income" value="{{ old('annual_professional_income') }}" placeholder="e.g. 2400000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                    </div>
                </div>

                <!-- 3.10 WORKING CAPITAL LOAN FORM -->
                <div x-show="currentSlug.includes('working-capital')" class="p-6 rounded-2xl bg-orange-50/40 border border-orange-100 space-y-4">
                    <div class="flex items-center gap-2 text-orange-900 font-black text-sm">
                        <i data-lucide="refresh-cw" class="w-4 h-4 text-orange-600"></i> Working Capital & Turnover Parameters
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Monthly Sales Turnover (INR)</label>
                            <input type="number" name="monthly_sales" value="{{ old('monthly_sales') }}" placeholder="e.g. 2000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Receivables / Sundry Debtors (INR)</label>
                            <input type="number" name="receivables_amount" value="{{ old('receivables_amount') }}" placeholder="e.g. 3500000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Payables / Sundry Creditors (INR)</label>
                            <input type="number" name="payables_amount" value="{{ old('payables_amount') }}" placeholder="e.g. 1500000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Closing Stock Valuation (INR)</label>
                            <input type="number" name="stock_value" value="{{ old('stock_value') }}" placeholder="e.g. 4000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold text-slate-900">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Existing CC / OD Limit (INR)</label>
                            <input type="number" name="existing_wc_limit" value="{{ old('existing_wc_limit', 0) }}" placeholder="e.g. 1000000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                        </div>
                    </div>
                </div>

                <!-- 3.11 DEBT CONSOLIDATION LOAN FORM -->
                <div x-show="currentSlug.includes('debt-consolidation')" class="p-6 rounded-2xl bg-slate-100 border border-slate-200 space-y-4">
                    <div class="flex items-center gap-2 text-slate-900 font-black text-sm">
                        <i data-lucide="merge" class="w-4 h-4 text-slate-700"></i> Existing Loans To Consolidate
                    </div>
                    <div class="space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Lender 1</label>
                                <input type="text" name="consolidate_lender_1" value="{{ old('consolidate_lender_1') }}" placeholder="e.g. HDFC Bank" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Loan Type</label>
                                <input type="text" name="consolidate_type_1" value="{{ old('consolidate_type_1') }}" placeholder="e.g. Salaried Personal Loan" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Outstanding (INR)</label>
                                <input type="number" name="consolidate_outstanding_1" value="{{ old('consolidate_outstanding_1') }}" placeholder="e.g. 300000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Current EMI (INR)</label>
                                <input type="number" name="consolidate_emi_1" value="{{ old('consolidate_emi_1') }}" placeholder="e.g. 12000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Lender 2</label>
                                <input type="text" name="consolidate_lender_2" value="{{ old('consolidate_lender_2') }}" placeholder="e.g. Bajaj Finserv" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Loan Type</label>
                                <input type="text" name="consolidate_type_2" value="{{ old('consolidate_type_2') }}" placeholder="e.g. Consumer Loan" class="w-full px-3 py-2 rounded-xl border border-slate-200">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Outstanding (INR)</label>
                                <input type="number" name="consolidate_outstanding_2" value="{{ old('consolidate_outstanding_2') }}" placeholder="e.g. 150000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Current EMI (INR)</label>
                                <input type="number" name="consolidate_emi_2" value="{{ old('consolidate_emi_2') }}" placeholder="e.g. 6000" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-bold">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- SECTION 4: REMARKS & UNDERWRITING HIGHLIGHTS -->
            <div>
                <label class="block font-bold text-slate-700 mb-1">Application Remarks / Income & Profile Highlights</label>
                <textarea name="remarks" rows="3" placeholder="Add notes regarding customer profile, credit score, monthly obligations, special circumstances..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">{{ old('remarks', $lead?->remarks) }}</textarea>
            </div>

            <!-- DUAL SUBMISSION CONTROLS: DRAFT VS SUBMIT -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                <a href="{{ route('partner.applications') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Cancel</a>

                <div class="flex items-center gap-3">
                    <button type="submit" name="action" value="draft" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-extrabold uppercase tracking-wider transition">
                        💾 Save as Draft
                    </button>
                    <button type="submit" name="action" value="submit" class="px-7 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold uppercase tracking-wider shadow-lg transition">
                        Proceed to Document Upload →
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
