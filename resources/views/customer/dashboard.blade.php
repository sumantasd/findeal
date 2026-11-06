@extends('layouts.portal')

@section('portal_title', 'Customer Dashboard — FINDEAL')
@section('page_title', 'Customer Dashboard')

@section('portal_content')
<div class="space-y-8">

    <!-- ======================================================== -->
    <!-- 1. HERO / WELCOME SECTION (HIGH CONTRAST & PREMIUM NAVY) -->
    <!-- ======================================================== -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 lg:p-10 shadow-xl border border-white/10">
        <!-- Ambient Decorative Glows -->
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-[#F4511E]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-[#064A78]/50 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl space-y-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md text-white text-xs font-black tracking-wide border border-white/20 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        CUSTOMER PORTAL
                    </span>
                    @if($customer && $customer->pan_number)
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-bold border border-emerald-400/30">
                            KYC Verified
                        </span>
                    @endif
                    <span class="text-xs text-slate-300 font-medium">Customer ID: #CUST-{{ str_pad($customer?->id ?? 1, 4, '0', STR_PAD_LEFT) }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                    Welcome back, {{ $user->name }}!
                </h1>

                <p class="text-slate-200 text-xs sm:text-sm leading-relaxed font-medium">
                    Manage your loan applications, track real-time verification milestones, upload KYC documents, and view repayment schedules across 50+ banking partners.
                </p>
            </div>

            <!-- Prominent Action Buttons -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                <a href="{{ route('customer.apply') }}" 
                   class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-black text-xs sm:text-sm uppercase tracking-wider shadow-[0_4px_16px_rgba(244,81,30,0.4)] transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
                </a>
                <a href="{{ route('customer.applications.index') }}" 
                   class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs sm:text-sm tracking-wide border border-white/20 backdrop-blur-md transition-all">
                    <i data-lucide="file-text" class="w-4 h-4"></i> My Applications
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- 2. DATABASE-BACKED SUMMARY METRIC CARDS                  -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Total Applications -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Total Applications</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center">
                    <i data-lucide="folder" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-[#172B45]">{{ $stats['total'] }}</div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium">All recorded loan files</div>
        </div>

        <!-- Under Review / Submitted -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">In Verification</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-amber-600">{{ $stats['submitted_review'] }}</div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium">Under active desk audit</div>
        </div>

        <!-- Approved / Sanctioned -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Sanctioned</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $stats['approved_sanctioned'] }}</div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium">Bank sanction letter issued</div>
        </div>

        <!-- Active Disbursed Loans -->
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs hover:shadow-xs transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Active Loans</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-indigo-600">{{ $stats['active_loans'] }}</div>
            <div class="mt-2 text-[11px] text-slate-500 font-medium">Funds successfully disbursed</div>
        </div>

    </div>

    <!-- Secondary Status Counts -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <a href="{{ route('customer.applications.index', ['tab' => 'draft']) }}" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-[#F4511E] transition flex items-center justify-between">
            <span class="text-xs font-bold text-slate-600">Draft Applications</span>
            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-black text-xs">{{ $stats['draft'] }}</span>
        </a>
        <a href="{{ route('customer.applications.index', ['tab' => 'query']) }}" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-amber-400 transition flex items-center justify-between">
            <span class="text-xs font-bold text-slate-600">Queries Raised</span>
            <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-black text-xs">{{ $stats['query_raised'] }}</span>
        </a>
        <a href="{{ route('customer.applications.index', ['tab' => 'rejected']) }}" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-rose-400 transition flex items-center justify-between">
            <span class="text-xs font-bold text-slate-600">Rejected</span>
            <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 font-black text-xs">{{ $stats['rejected'] }}</span>
        </a>
        <a href="{{ route('customer.repayments') }}" class="p-3 bg-white rounded-xl border border-slate-200 hover:border-emerald-400 transition flex items-center justify-between">
            <span class="text-xs font-bold text-slate-600">Disbursed Loans</span>
            <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-black text-xs">{{ $stats['disbursed'] }}</span>
        </a>
    </div>

    <!-- ======================================================== -->
    <!-- 3. UPCOMING REPAYMENT & DOCUMENT ALERT ROW               -->
    <!-- ======================================================== -->
    @if($upcomingRepayment || $pendingDocuments->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Upcoming Repayment Widget (if active loan exists) -->
            @if($upcomingRepayment)
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs relative overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                </div>
                                <h3 class="text-sm font-black text-[#172B45] uppercase tracking-wider">Upcoming EMI Repayment</h3>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-black uppercase">
                                Active Loan
                            </span>
                        </div>

                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200/80 mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-medium text-slate-500">Scheduled EMI</span>
                                <span class="text-xl font-black text-[#172B45]">₹{{ number_format($upcomingRepayment['emi_amount'], 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-600">
                                <span>Next Due Date</span>
                                <span class="font-bold text-[#F4511E]">{{ $upcomingRepayment['next_due_date']->format('d M, Y') }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[10px] text-slate-400 font-bold uppercase">Principal</span>
                                <span class="font-black text-slate-800">₹{{ number_format($upcomingRepayment['principal']) }}</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[10px] text-slate-400 font-bold uppercase">Rate</span>
                                <span class="font-black text-slate-800">{{ $upcomingRepayment['interest_rate'] }}%</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="block text-[10px] text-slate-400 font-bold uppercase">Lender</span>
                                <span class="font-black text-slate-800 truncate">{{ $upcomingRepayment['lender'] }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] text-slate-500 font-medium">Auto-debit / NACH handled via lender</span>
                        <a href="{{ route('customer.repayments') }}" class="text-xs font-black text-[#064A78] hover:text-[#F4511E] flex items-center gap-1">
                            Full Amortization <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Pending Documents / Compliance Alert -->
            @if($pendingDocuments->isNotEmpty())
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold">
                                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                                </div>
                                <h3 class="text-sm font-black text-[#172B45] uppercase tracking-wider">Pending Document Verification</h3>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-black uppercase">
                                Action Needed
                            </span>
                        </div>

                        <div class="space-y-2.5">
                            @foreach($pendingDocuments as $pDoc)
                                <div class="p-3 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-center justify-between">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <i data-lucide="file" class="w-4 h-4 text-slate-400 shrink-0"></i>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-[#172B45] truncate">{{ $pDoc->document_type }}</p>
                                            <p class="text-[10px] text-slate-400 truncate">{{ $pDoc->document_name }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase {{ $pDoc->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ucfirst($pDoc->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] text-slate-500 font-medium">Verify or replace unapproved files</span>
                        <a href="{{ route('customer.documents') }}" class="text-xs font-black text-[#064A78] hover:text-[#F4511E] flex items-center gap-1">
                            Go to Vault <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    @endif

    <!-- ======================================================== -->
    <!-- 4. RECENT LOAN APPLICATIONS (REAL DATA TABLE / CARDS)    -->
    <!-- ======================================================== -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-black text-[#172B45] tracking-tight">Recent Loan Applications</h2>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Track your ongoing loan files and milestone progress</p>
            </div>
            <a href="{{ route('customer.applications.index') }}" class="text-xs font-black text-[#064A78] hover:text-[#F4511E] flex items-center gap-1.5 self-start sm:self-auto">
                View All Applications ({{ $stats['total'] }}) <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($recentApplications->isEmpty())
            <div class="py-14 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="inbox" class="w-7 h-7"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-700">No loan applications on record</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">You have not submitted any loan applications yet. Start by choosing a loan category.</p>
                <a href="{{ route('customer.apply') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold uppercase tracking-wider shadow-xs hover:bg-[#E64A19] transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
                </a>
            </div>
        @else
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-[#F8FAFC] text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Application No</th>
                            <th class="py-3 px-4">Loan Category</th>
                            <th class="py-3 px-4">Requested</th>
                            <th class="py-3 px-4">Lender</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Submitted</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                        @foreach($recentApplications as $app)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-black text-[#172B45]">
                                    #{{ $app->application_no }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1.5 font-bold text-slate-800">
                                        <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                                        {{ $app->category?->name ?? 'Loan' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-black text-slate-900">
                                    ₹{{ number_format($app->requested_amount) }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $app->lender?->name ?? 'Under Allocation' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @php
                                        $badgeClass = match($app->status) {
                                            'Draft' => 'bg-slate-100 text-slate-700 border-slate-200',
                                            'Submitted', 'Under Review', 'Processing', 'Documents Received' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'Query Raised', 'Query', 'Action Required' => 'bg-rose-50 text-rose-800 border-rose-200',
                                            'Sanctioned', 'Approved' => 'bg-blue-50 text-blue-800 border-blue-200',
                                            'Disbursed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            'Rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-black uppercase tracking-wider border {{ $badgeClass }}">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">
                                    {{ $app->submitted_at ? $app->submitted_at->format('d M, Y') : ($app->created_at->format('d M, Y')) }}
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('customer.applications.show', $app->id) }}" 
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition">
                                        <span>Details</span>
                                        <i data-lucide="arrow-right" class="w-3 h-3"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden space-y-3">
                @foreach($recentApplications as $app)
                    <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-black text-[#172B45] text-sm">#{{ $app->application_no }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase border
                                {{ $app->status === 'Disbursed' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($app->status === 'Sanctioned' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                {{ $app->status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs text-slate-600">
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Category</span>
                                <span class="font-bold text-slate-800">{{ $app->category?->name ?? 'Loan' }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Amount</span>
                                <span class="font-black text-slate-900">₹{{ number_format($app->requested_amount) }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Lender</span>
                                <span class="font-medium text-slate-700 truncate">{{ $app->lender?->name ?? 'Under Allocation' }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 uppercase font-bold">Date</span>
                                <span class="font-medium text-slate-700">{{ $app->created_at->format('d M, Y') }}</span>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-slate-200/80">
                            <a href="{{ route('customer.applications.show', $app->id) }}" class="w-full py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                                <span>Track Milestone & Details</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ======================================================== -->
    <!-- 5. REAL LOAN OFFERS & PARTNER FINANCIAL PRODUCTS         -->
    <!-- ======================================================== -->
    @if($loanOffers->isNotEmpty())
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-black text-[#172B45] tracking-tight">Available Loan Products & Offers</h2>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Pre-configured loan schemes with instant digital onboarding</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-extrabold text-[11px] border border-emerald-200">
                    Live Rates
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($loanOffers as $prod)
                    <div class="p-5 rounded-2xl bg-[#F8FAFC] border border-slate-200 hover:border-[#064A78] transition-all flex flex-col justify-between space-y-4">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center mb-3 shadow-xs">
                                <i data-lucide="landmark" class="w-5 h-5 text-[#F4511E]"></i>
                            </div>
                            <h3 class="font-black text-[#172B45] text-sm">{{ $prod->name }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $prod->short_description ?: 'Instant financial assistance with attractive rates and minimal documentation.' }}</p>

                            <div class="mt-4 pt-3 border-t border-slate-200/80 space-y-1.5 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Loan Limit:</span>
                                    <span class="font-bold text-slate-800">Up to ₹{{ number_format($prod->max_amount ?: 5000000) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Category:</span>
                                    <span class="font-bold text-[#064A78]">{{ $prod->category?->name ?? 'All Loans' }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('customer.apply', ['category_id' => $prod->category_id, 'product_id' => $prod->id]) }}" 
                           class="w-full py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-[#F4511E] hover:text-white hover:border-[#F4511E] text-slate-800 font-bold text-xs flex items-center justify-center gap-1.5 transition shadow-2xs">
                            <span>Apply Now</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- 6. QUICK ACTIONS & PLATFORM SHORTCUTS                    -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('customer.apply') }}" class="p-5 rounded-2xl bg-white border border-slate-200 hover:border-[#F4511E] shadow-2xs hover:shadow-xs transition group">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
            </div>
            <h3 class="font-bold text-xs sm:text-sm text-[#172B45]">Apply New Loan</h3>
            <p class="text-[11px] text-slate-400 mt-1">Multi-step digital application</p>
        </a>

        <a href="{{ route('customer.documents') }}" class="p-5 rounded-2xl bg-white border border-slate-200 hover:border-[#064A78] shadow-2xs hover:shadow-xs transition group">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <i data-lucide="folder-lock" class="w-5 h-5"></i>
            </div>
            <h3 class="font-bold text-xs sm:text-sm text-[#172B45]">Document Vault</h3>
            <p class="text-[11px] text-slate-400 mt-1">Upload & manage KYC files</p>
        </a>

        <a href="{{ route('customer.repayments') }}" class="p-5 rounded-2xl bg-white border border-slate-200 hover:border-emerald-500 shadow-2xs hover:shadow-xs transition group">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <i data-lucide="calendar-check" class="w-5 h-5"></i>
            </div>
            <h3 class="font-bold text-xs sm:text-sm text-[#172B45]">Repayments</h3>
            <p class="text-[11px] text-slate-400 mt-1">Schedule & active EMIs</p>
        </a>

        <a href="{{ route('customer.support') }}" class="p-5 rounded-2xl bg-white border border-slate-200 hover:border-purple-500 shadow-2xs hover:shadow-xs transition group">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <i data-lucide="headphones" class="w-5 h-5"></i>
            </div>
            <h3 class="font-bold text-xs sm:text-sm text-[#172B45]">Helpdesk Support</h3>
            <p class="text-[11px] text-slate-400 mt-1">Raise query to loan desk</p>
        </a>
    </div>

</div>
@endsection
