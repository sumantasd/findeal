@extends('layouts.portal')

@section('portal_title', 'Partner Dashboard - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-8 select-none">
    
    <!-- ======================================================== -->
    <!-- 1. HERO / WELCOME BANNER SECTION (Deep Navy & Blue Gradient) -->
    <!-- ======================================================== -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-6 sm:p-8 lg:p-9 shadow-2xl border border-white/10">
        <!-- Ambient Decorative Glows -->
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-gradient-to-br from-[#F4511E]/30 via-sky-400/20 to-transparent blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 rounded-full bg-[#06345B]/50 blur-2xl pointer-events-none"></div>

        <!-- Geometric Grid Watermark -->
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            
            <!-- Left Info Area: Badges, Partner Heading & Subtitle -->
            <div class="space-y-3 max-w-2xl">
                <!-- Badges Row -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Gold Tier Partner Badge -->
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-amber-400/25 via-amber-300/15 to-amber-500/10 border border-amber-300/40 text-amber-200 text-xs font-black uppercase tracking-wider shadow-sm backdrop-blur-md">
                        <i data-lucide="crown" class="w-3.5 h-3.5 text-amber-300"></i>
                        <span>{{ $partner->tier ?? 'Gold' }} Tier Partner</span>
                    </div>

                    <!-- Partner ID Badge -->
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 hover:bg-white/15 border border-white/20 text-white text-xs font-mono font-bold tracking-wide shadow-sm backdrop-blur-md transition">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-400"></i>
                        <span>ID: {{ $partner->partner_code }}</span>
                    </div>

                    <!-- Verified Partner Channel Status Badge -->
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[11px] font-bold tracking-wider uppercase backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Active Channel</span>
                    </div>
                </div>

                <!-- Main Heading & Company/Partner Title -->
                <div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight drop-shadow-sm">
                        {{ $partner->company_name ?? Auth::user()->name }}
                    </h1>
                    <p class="text-slate-200/90 text-xs sm:text-sm mt-1.5 font-medium leading-relaxed">
                        Welcome back to your FINDEAL Partner Portal. Manage customer leads, monitor underwriting pipelines, and track eligible commission payouts.
                    </p>
                </div>
            </div>

            <!-- Right Action Buttons Area (Prominent CTAs) -->
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 w-full sm:w-auto shrink-0">
                <!-- Add New Lead CTA (FINDEAL Accent Orange) -->
                @if($partner->isOperationalApproved())
                <a href="{{ route('partner.leads') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs uppercase tracking-wider shadow-[0_4px_16px_rgba(244,81,30,0.4)] hover:shadow-[0_6px_22px_rgba(244,81,30,0.55)] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Add New Lead</span>
                </a>

                <!-- Create Application CTA (High-contrast Pure White with Navy Accent) -->
                <a href="{{ route('partner.applications.apply') }}" 
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-slate-50 text-[#06345B] hover:text-[#F4511E] font-extrabold text-xs uppercase tracking-wider shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 border border-white/90 transition-all duration-200">
                    <i data-lucide="file-plus-2" class="w-4 h-4 text-[#F4511E]"></i>
                    <span>Create Application</span>
                </a>
                @else
                <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-amber-500/20 border border-amber-300/40 text-amber-100 font-extrabold text-xs uppercase tracking-wider">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-amber-300"></i>
                    <span>Verification Pending</span>
                </span>
                @endif
            </div>

        </div>
    </div>

    @if(!$partner->isOperationalApproved())
    @php $franchiseApp = $partner->franchiseApplication; @endphp
    <div class="rounded-2xl border border-amber-200 bg-gradient-to-br from-amber-50 via-white to-orange-50/40 p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-amber-700">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <span>Authorized Loan Service Centre — Verification In Progress</span>
                </div>
                <h2 class="text-lg sm:text-xl font-black text-[#06345B]">
                    @if($partner->franchise_status === 'rejected')
                        Franchise Application Rejected
                    @elseif($partner->franchise_status === 'correction_required')
                        Action Required: Document / Details Correction Needed
                    @else
                        Awaiting Admin Verification & Partner Code Activation
                    @endif
                </h2>
                <p class="text-sm text-slate-600 max-w-3xl">
                    Lead submission, loan application creation, and commission payouts are locked until FINDEAL Admin verifies your KYC documents, Franchise Fee payment, and activates your official Partner Code.
                </p>
                @if($franchiseApp && $franchiseApp->admin_remarks)
                <div class="mt-2 p-3 rounded-xl bg-white border border-amber-200 text-xs text-slate-700">
                    <span class="font-bold text-[#06345B]">Admin Remarks:</span> {{ $franchiseApp->admin_remarks }}
                </div>
                @endif
            </div>
            @if($franchiseApp)
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-2.5 shrink-0">
                <div class="bg-white rounded-xl border border-slate-200 px-3.5 py-2.5">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Application ID</div>
                    <div class="text-xs font-black text-[#06345B] mt-0.5">{{ $franchiseApp->application_no }}</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 px-3.5 py-2.5">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Franchise Fee</div>
                    <div class="text-xs font-black text-emerald-700 mt-0.5">{{ ucfirst($franchiseApp->payment_status) }}</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 px-3.5 py-2.5">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Agreement</div>
                    <div class="text-xs font-black text-[#06345B] mt-0.5">{{ $franchiseApp->agreement_status === 'Accepted' ? 'Verified (' . $franchiseApp->agreement_version . ')' : 'Pending' }}</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 px-3.5 py-2.5">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Partner Code</div>
                    <div class="text-xs font-black text-amber-700 mt-0.5">{{ $partner->partner_code ?: 'Pending Activation' }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ======================================================== -->
    <!-- 2. CLUSTER A: LEAD ACQUISITION LIFECYCLE (5 Metrics)     -->
    <!-- ======================================================== -->
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#F4511E]"></span>
                <i data-lucide="users" class="w-4 h-4 text-[#F4511E]"></i>
                <span>Lead Acquisition Lifecycle</span>
            </h3>
            <span class="text-[11px] font-bold text-slate-400">Total Pipeline: {{ $totalLeads }} Leads</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4">
            
            <!-- Total Leads -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Total Leads</span>
                    <div class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center text-slate-700">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">{{ $totalLeads }}</div>
                <div class="text-[11px] text-slate-400 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    <span>All Registered</span>
                </div>
            </div>

            <!-- New Leads -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-sky-200/90 shadow-2xs hover:shadow-md hover:border-sky-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-sky-600 uppercase tracking-wider">New</span>
                    <div class="w-7 h-7 rounded-lg bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-sky-600 mt-2 tracking-tight">{{ $newLeads }}</div>
                <div class="text-[11px] text-sky-600/90 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                    <span>Fresh Intake</span>
                </div>
            </div>

            <!-- Contacted Leads -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-indigo-200/90 shadow-2xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-indigo-600 uppercase tracking-wider">Contacted</span>
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                        <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-indigo-600 mt-2 tracking-tight">{{ $contactedLeads }}</div>
                <div class="text-[11px] text-indigo-600/90 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                    <span>Pitch Made</span>
                </div>
            </div>

            <!-- Follow-up Required -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-amber-200/90 shadow-2xs hover:shadow-md hover:border-amber-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-amber-600 uppercase tracking-wider">Follow-up Req.</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                        <i data-lucide="calendar-clock" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-amber-600 mt-2 tracking-tight">{{ $followUpLeads }}</div>
                <div class="text-[11px] text-amber-600/90 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Action Needed</span>
                </div>
            </div>

            <!-- Converted Leads -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-emerald-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-200 col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider">Converted</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-emerald-600 mt-2 tracking-tight">{{ $convertedLeads }}</div>
                <div class="text-[11px] text-emerald-600/90 font-semibold mt-1 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Loan Initiated</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 3. CLUSTER B: APPLICATION STATUS OVERVIEW (7 Metrics)    -->
    <!-- ======================================================== -->
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#064A78]"></span>
                <i data-lucide="clipboard-check" class="w-4 h-4 text-[#064A78]"></i>
                <span>Application Status Overview</span>
            </h3>
            <span class="text-[11px] font-bold text-slate-400">Total Underwriting: {{ $totalApps }} Files</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 sm:gap-3.5">
            
            <!-- Total Applications -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total</span>
                    <i data-lucide="layers" class="w-3.5 h-3.5 text-slate-400"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1.5 tracking-tight">{{ $totalApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-slate-400 mt-1 uppercase">All Submissions</span>
            </div>

            <!-- Pending -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-sky-200/90 shadow-2xs hover:shadow-md hover:border-sky-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider">Pending</span>
                    <i data-lucide="clock-3" class="w-3.5 h-3.5 text-sky-500"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-sky-600 mt-1.5 tracking-tight">{{ $pendingApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-sky-500 mt-1 uppercase">Queue Intake</span>
            </div>

            <!-- Under Verification -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-indigo-200/90 shadow-2xs hover:shadow-md hover:border-indigo-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider">Under Verif.</span>
                    <i data-lucide="file-search" class="w-3.5 h-3.5 text-indigo-500"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-indigo-600 mt-1.5 tracking-tight">{{ $verificationApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-indigo-500 mt-1 uppercase">Ops Review</span>
            </div>

            <!-- Query Raised -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-amber-200/90 shadow-2xs hover:shadow-md hover:border-amber-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Query Raised</span>
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5 text-amber-500"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-amber-600 mt-1.5 tracking-tight">{{ $queryApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-amber-600 mt-1 uppercase">Doc Required</span>
            </div>

            <!-- Sanctioned -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-teal-200/90 shadow-2xs hover:shadow-md hover:border-teal-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-teal-600 uppercase tracking-wider">Sanctioned</span>
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-teal-500"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-teal-600 mt-1.5 tracking-tight">{{ $sanctionedApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-teal-600 mt-1 uppercase">Approved by Bank</span>
            </div>

            <!-- Rejected -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-rose-200/90 shadow-2xs hover:shadow-md hover:border-rose-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">Rejected</span>
                    <i data-lucide="x-circle" class="w-3.5 h-3.5 text-rose-500"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-rose-600 mt-1.5 tracking-tight">{{ $rejectedApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-rose-500 mt-1 uppercase">Policy Declined</span>
            </div>

            <!-- Disbursed -->
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-emerald-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-200 col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Disbursed</span>
                    <i data-lucide="badge-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                </div>
                <div class="text-xl sm:text-2xl font-black text-emerald-600 mt-1.5 tracking-tight">{{ $disbursedApps }}</div>
                <span class="inline-block text-[9.5px] font-bold text-emerald-600 mt-1 uppercase">Payout Eligible</span>
            </div>

        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 4. CLUSTER C: COMMISSION & REVENUE SUMMARY (5 Cards)     -->
    <!-- ======================================================== -->
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <i data-lucide="wallet-cards" class="w-4 h-4 text-emerald-600"></i>
                <span>Commission & Revenue Summary</span>
            </h3>
            <span class="text-[11px] font-bold text-slate-400">Verified Payout Ledger & Accruals</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4">
            
            <!-- 1. Total Disbursed Volume (Featured Dark Hero Card) -->
            <div class="relative overflow-hidden bg-gradient-to-br from-[#06345B] via-[#064A78] to-[#0B0F19] text-white p-5 rounded-2xl shadow-md border border-slate-700/60 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-300">Total Disbursed Vol.</span>
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-amber-300 border border-white/10">
                        <i data-lucide="landmark" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-white mt-2 tracking-tight">₹{{ number_format($totalDisbursedAmount) }}</div>
                <div class="text-[11px] text-amber-300 font-bold mt-2 flex items-center gap-1.5">
                    <i data-lucide="award" class="w-3.5 h-3.5 text-amber-400"></i>
                    <span>Verified Loan Volume</span>
                </div>
            </div>

            <!-- 2. Total Commission -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Total Commission</span>
                    <div class="w-7 h-7 rounded-lg bg-slate-100 flex items-center justify-center text-slate-700">
                        <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 tracking-tight">₹{{ number_format($totalCommission) }}</div>
                <div class="text-[11px] text-slate-400 font-bold mt-2 flex items-center gap-1.5">
                    <i data-lucide="receipt" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>Lifetime Accrued</span>
                </div>
            </div>

            <!-- 3. Pending Commission -->
            <div class="bg-amber-50/40 p-5 rounded-2xl border border-amber-200/90 shadow-2xs hover:shadow-md hover:border-amber-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Pending Commission</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-100/70 flex items-center justify-center text-amber-700">
                        <i data-lucide="hourglass" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-amber-600 mt-2 tracking-tight">₹{{ number_format($pendingCommission) }}</div>
                <div class="text-[11px] text-amber-700 font-bold mt-2 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Awaiting Admin Review</span>
                </div>
            </div>

            <!-- 4. Approved Payout Balance -->
            <div class="bg-emerald-50/40 p-5 rounded-2xl border border-emerald-200/90 shadow-2xs hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Approved Payout Bal.</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-100/70 flex items-center justify-center text-emerald-700">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-emerald-600 mt-2 tracking-tight">₹{{ number_format($approvedCommission) }}</div>
                <div class="text-[11px] text-emerald-700 font-bold mt-2 flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Available to Claim</span>
                    </span>
                    <a href="{{ route('partner.payouts') }}" class="text-[10px] text-emerald-700 underline hover:text-emerald-900 font-extrabold">Claim →</a>
                </div>
            </div>

            <!-- 5. Paid Payouts -->
            <div class="bg-sky-50/40 p-5 rounded-2xl border border-sky-200/90 shadow-2xs hover:shadow-md hover:border-sky-300 hover:-translate-y-0.5 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700">Paid Payouts</span>
                    <div class="w-7 h-7 rounded-lg bg-sky-100/70 flex items-center justify-center text-sky-700">
                        <i data-lucide="banknote" class="w-3.5 h-3.5"></i>
                    </div>
                </div>
                <div class="text-2xl sm:text-3xl font-black text-sky-600 mt-2 tracking-tight">₹{{ number_format($paidPayout) }}</div>
                <div class="text-[11px] text-sky-700 font-bold mt-2 flex items-center gap-1.5">
                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5 text-sky-600"></i>
                    <span>Bank Remitted (Net TDS)</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 5. RECENT ACTIVITIES & PIPELINE MANAGEMENT (4 Grid Cards) -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
        
        <!-- Card 1: Recent Leads -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                    <span>Recent Customer Leads</span>
                </h3>
                <a href="{{ route('partner.leads') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] inline-flex items-center gap-1 transition">
                    <span>View All</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            
            <div class="divide-y divide-slate-100">
                @forelse($recentLeads as $lead)
                    <div class="py-3 sm:py-3.5 flex justify-between items-center gap-3 text-xs hover:bg-[#F8FAFC] -mx-2 px-2 rounded-xl transition">
                        <div class="min-w-0">
                            <a href="{{ route('partner.leads.show', $lead->id) }}" class="font-bold text-slate-900 hover:text-[#064A78] text-sm block truncate">
                                {{ $lead->full_name }}
                            </a>
                            <span class="block text-slate-500 font-mono text-[11px] mt-0.5 truncate">
                                #{{ $lead->lead_code }} &bull; {{ $lead->phone }} &bull; ₹{{ number_format($lead->requested_amount) }}
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-black text-[10px] uppercase tracking-wider shrink-0
                            @if($lead->status === 'New') bg-sky-100 text-sky-800 border border-sky-200
                            @elseif($lead->status === 'Converted') bg-emerald-100 text-emerald-800 border border-emerald-200
                            @elseif($lead->status === 'Follow-up') bg-amber-100 text-amber-800 border border-amber-200
                            @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                            {{ $lead->status }}
                        </span>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400">
                        <i data-lucide="users" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="text-xs font-semibold">No customer leads registered yet.</p>
                        <a href="{{ route('partner.leads') }}" class="mt-2 inline-flex items-center gap-1 text-xs text-[#F4511E] font-bold hover:underline">
                            + Add your first lead
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Card 2: Recent Loan Applications -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                    </div>
                    <span>Recent Loan Applications</span>
                </h3>
                <a href="{{ route('partner.applications') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] inline-flex items-center gap-1 transition">
                    <span>View All</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            
            <div class="divide-y divide-slate-100">
                @forelse($recentApplications as $app)
                    <div class="py-3 sm:py-3.5 flex justify-between items-center gap-3 text-xs hover:bg-[#F8FAFC] -mx-2 px-2 rounded-xl transition">
                        <div class="min-w-0">
                            <a href="{{ route('partner.applications.show', $app->id) }}" class="font-bold text-slate-900 hover:text-[#064A78] text-sm block truncate">
                                {{ $app->application_no }} &bull; {{ $app->customer->user->name ?? 'Customer' }}
                            </a>
                            <span class="block text-slate-500 text-[11px] mt-0.5 truncate">
                                ₹{{ number_format($app->requested_amount) }} &bull; {{ $app->product->name ?? 'Loan Product' }}
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-black text-[10px] uppercase tracking-wider shrink-0
                            @if($app->status === 'Disbursed') bg-emerald-100 text-emerald-800 border border-emerald-200
                            @elseif($app->status === 'Query Raised') bg-amber-100 text-amber-800 border border-amber-200
                            @elseif($app->status === 'Sanctioned') bg-teal-100 text-teal-800 border border-teal-200
                            @elseif($app->status === 'Rejected') bg-rose-100 text-rose-800 border border-rose-200
                            @else bg-sky-100 text-sky-800 border border-sky-200 @endif">
                            {{ $app->status }}
                        </span>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400">
                        <i data-lucide="file-text" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="text-xs font-semibold">No loan applications submitted yet.</p>
                        <a href="{{ route('partner.applications.apply') }}" class="mt-2 inline-flex items-center gap-1 text-xs text-[#F4511E] font-bold hover:underline">
                            + Start new application
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Card 3: Upcoming Scheduled Follow-ups -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                    </div>
                    <span>Upcoming Scheduled Follow-ups</span>
                </h3>
                <a href="{{ route('partner.followups') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] inline-flex items-center gap-1 transition">
                    <span>Manage All</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            
            <div class="divide-y divide-slate-100">
                @forelse($upcomingFollowUps as $fu)
                    <div class="py-3 sm:py-3.5 flex justify-between items-center gap-3 text-xs hover:bg-[#F8FAFC] -mx-2 px-2 rounded-xl transition">
                        <div class="min-w-0">
                            <span class="font-bold text-slate-900 block truncate">{{ $fu->lead->full_name ?? 'Lead' }}</span>
                            <span class="text-slate-500 text-[11px] block truncate mt-0.5">{{ $fu->remarks ?: 'Scheduled consultation & status follow-up' }}</span>
                        </div>
                        <span class="px-2.5 py-1.5 rounded-xl bg-amber-50 text-amber-800 font-bold text-[11px] shrink-0 border border-amber-200/80 shadow-2xs flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3 text-amber-600"></i>
                            <span>{{ \Carbon\Carbon::parse($fu->follow_up_date)->format('M d, g:i A') }}</span>
                        </span>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400">
                        <i data-lucide="calendar-check" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="text-xs font-semibold">No pending follow-ups scheduled.</p>
                        <a href="{{ route('partner.followups') }}" class="mt-2 inline-flex items-center gap-1 text-xs text-[#064A78] font-bold hover:underline">
                            View follow-up desk
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Card 4: Recent Commission Earned -->
        <div class="bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                        <i data-lucide="badge-percent" class="w-4 h-4"></i>
                    </div>
                    <span>Recent Commission Ledger</span>
                </h3>
                <a href="{{ route('partner.commissions') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] inline-flex items-center gap-1 transition">
                    <span>Full Ledger</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            
            <div class="divide-y divide-slate-100">
                @forelse($recentCommissions as $comm)
                    <div class="py-3 sm:py-3.5 flex justify-between items-center gap-3 text-xs hover:bg-[#F8FAFC] -mx-2 px-2 rounded-xl transition">
                        <div class="min-w-0">
                            <span class="font-bold text-slate-900 block truncate">App #{{ $comm->application->application_no ?? 'N/A' }}</span>
                            <span class="text-slate-500 font-mono text-[11px] mt-0.5 block truncate">
                                Gross Volume: ₹{{ number_format($comm->gross_commission) }}
                            </span>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="font-black text-emerald-600 text-sm block">₹{{ number_format($comm->partner_commission) }}</span>
                            <span class="inline-block mt-0.5 px-2 py-0.2 rounded-full text-[9px] font-extrabold uppercase tracking-wider
                                @if($comm->status === 'Paid') bg-sky-100 text-sky-800
                                @elseif($comm->status === 'Approved') bg-emerald-100 text-emerald-800
                                @else bg-amber-100 text-amber-800 @endif">
                                {{ $comm->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400">
                        <i data-lucide="wallet" class="w-8 h-8 text-slate-300 mx-auto mb-2"></i>
                        <p class="text-xs font-semibold">No commission records created yet.</p>
                        <p class="text-[11px] text-slate-400 mt-1">Commissions are automatically credited once verified disbursements complete.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
