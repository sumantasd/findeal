@extends('layouts.portal')

@section('portal_title', 'DSA Partner Dashboard - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')

@section('portal_content')
<div class="space-y-8">
    <!-- Header Welcome Card -->
    <div class="gradient-brand text-white p-8 rounded-3xl shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
        <div class="z-10">
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full bg-amber-400/20 text-amber-300 border border-amber-400/30 text-xs font-black uppercase tracking-wider">
                    {{ $partner->tier ?? 'Gold' }} Tier DSA Partner
                </span>
                <span class="px-3 py-1 rounded-full bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 text-xs font-bold">
                    ID: {{ $partner->partner_code }}
                </span>
            </div>
            <h2 class="text-3xl font-black mt-3 tracking-tight">{{ $partner->company_name ?? Auth::user()->name }}</h2>
            <p class="text-slate-300 text-sm mt-1">Welcome back to your FINDEAL Referral Agent & DSA Management Portal.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3 z-10">
            <a href="{{ route('partner.leads') }}" class="px-5 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs tracking-wider uppercase shadow-lg transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Add New Lead
            </a>
            <a href="{{ route('partner.applications.apply') }}" class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs tracking-wider uppercase shadow-lg transition flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Create Application
            </a>
        </div>
    </div>

    <!-- 1. Lead Pipeline Metrics -->
    <div>
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
            <i data-lucide="users" class="w-4 h-4 text-[#F4511E]"></i> Lead Acquisition Lifecycle
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Total Leads</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $totalLeads }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] text-sky-600 font-bold uppercase tracking-wider">New</span>
                <div class="text-2xl font-black text-sky-600 mt-1">{{ $newLeads }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] text-indigo-600 font-bold uppercase tracking-wider">Contacted</span>
                <div class="text-2xl font-black text-indigo-600 mt-1">{{ $contactedLeads }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition">
                <span class="text-[11px] text-amber-600 font-bold uppercase tracking-wider">Follow-up Req.</span>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ $followUpLeads }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-slate-300 transition col-span-2 sm:col-span-1">
                <span class="text-[11px] text-emerald-600 font-bold uppercase tracking-wider">Converted</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ $convertedLeads }}</div>
            </div>
        </div>
    </div>

    <!-- 2. Application & Underwriting Status Metrics -->
    <div>
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
            <i data-lucide="file-text" class="w-4 h-4 text-sky-500"></i> Application Status Overview
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-slate-400 font-bold uppercase">Total</span>
                <div class="text-xl font-black text-slate-800 mt-1">{{ $totalApps }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-sky-600 font-bold uppercase">Pending</span>
                <div class="text-xl font-black text-sky-600 mt-1">{{ $pendingApps }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-indigo-600 font-bold uppercase">Under Verif.</span>
                <div class="text-xl font-black text-indigo-600 mt-1">{{ $verificationApps }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-amber-600 font-bold uppercase">Query Raised</span>
                <div class="text-xl font-black text-amber-600 mt-1">{{ $queryApps }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-teal-600 font-bold uppercase">Sanctioned</span>
                <div class="text-xl font-black text-teal-600 mt-1">{{ $sanctionedApps }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[10px] text-rose-600 font-bold uppercase">Rejected</span>
                <div class="text-xl font-black text-rose-600 mt-1">{{ $rejectedApps }}</div>
            </div>
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs col-span-2 sm:col-span-1">
                <span class="text-[10px] text-emerald-600 font-bold uppercase">Disbursed</span>
                <div class="text-xl font-black text-emerald-600 mt-1">{{ $disbursedApps }}</div>
            </div>
        </div>
    </div>

    <!-- 3. Financial & Earnings Metrics -->
    <div>
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
            <i data-lucide="dollar-sign" class="w-4 h-4 text-emerald-500"></i> Commission & Revenue Summary
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-slate-900 text-white p-5 rounded-2xl shadow-sm">
                <span class="text-[11px] text-slate-400 font-bold uppercase">Total Disbursed Vol.</span>
                <div class="text-2xl font-black text-white mt-1">₹{{ number_format($totalDisbursedAmount) }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <span class="text-[11px] text-slate-500 font-bold uppercase">Total Commission</span>
                <div class="text-2xl font-black text-slate-900 mt-1">₹{{ number_format($totalCommission) }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-amber-200 bg-amber-50/20 shadow-xs">
                <span class="text-[11px] text-amber-700 font-bold uppercase">Pending Commission</span>
                <div class="text-2xl font-black text-amber-600 mt-1">₹{{ number_format($pendingCommission) }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-emerald-200 bg-emerald-50/20 shadow-xs">
                <span class="text-[11px] text-emerald-700 font-bold uppercase">Approved Payout Bal.</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">₹{{ number_format($approvedCommission) }}</div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-sky-200 bg-sky-50/20 shadow-xs">
                <span class="text-[11px] text-sky-700 font-bold uppercase">Paid Payouts</span>
                <div class="text-2xl font-black text-sky-600 mt-1">₹{{ number_format($paidPayout) }}</div>
            </div>
        </div>
    </div>

    <!-- 4. Grid of Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Recent Leads -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-emerald-600"></i> Recent Leads
                </h3>
                <a href="{{ route('partner.leads') }}" class="text-xs font-bold text-[#064A78] hover:underline">View All →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentLeads as $lead)
                    <div class="py-3 flex justify-between items-center text-xs">
                        <div>
                            <a href="{{ route('partner.leads.show', $lead->id) }}" class="font-bold text-slate-900 hover:text-[#064A78] text-sm">
                                {{ $lead->full_name }}
                            </a>
                            <span class="block text-slate-400 font-mono mt-0.5">#{{ $lead->lead_code }} &bull; {{ $lead->phone }} &bull; ₹{{ number_format($lead->requested_amount) }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase
                            @if($lead->status === 'New') bg-sky-100 text-sky-800
                            @elseif($lead->status === 'Converted') bg-emerald-100 text-emerald-800
                            @elseif($lead->status === 'Follow-up') bg-amber-100 text-amber-800
                            @else bg-slate-100 text-slate-800 @endif">
                            {{ $lead->status }}
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-sm">No leads added yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Loan Applications -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-sky-600"></i> Recent Applications
                </h3>
                <a href="{{ route('partner.applications') }}" class="text-xs font-bold text-[#064A78] hover:underline">View All →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentApplications as $app)
                    <div class="py-3 flex justify-between items-center text-xs">
                        <div>
                            <a href="{{ route('partner.applications.show', $app->id) }}" class="font-bold text-slate-900 hover:text-[#064A78] text-sm">
                                {{ $app->application_no }} &bull; {{ $app->customer->user->name ?? 'Customer' }}
                            </a>
                            <span class="block text-slate-400 mt-0.5">₹{{ number_format($app->requested_amount) }} &bull; {{ $app->product->name ?? 'Loan Product' }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase
                            @if($app->status === 'Disbursed') bg-emerald-100 text-emerald-800
                            @elseif($app->status === 'Query Raised') bg-amber-100 text-amber-800
                            @elseif($app->status === 'Sanctioned') bg-teal-100 text-teal-800
                            @elseif($app->status === 'Rejected') bg-rose-100 text-rose-800
                            @else bg-sky-100 text-sky-800 @endif">
                            {{ $app->status }}
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-sm">No applications submitted yet.</div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Scheduled Follow-ups -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="calendar-clock" class="w-5 h-5 text-amber-500"></i> Upcoming Follow-ups
                </h3>
                <a href="{{ route('partner.followups') }}" class="text-xs font-bold text-[#064A78] hover:underline">Manage All →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($upcomingFollowUps as $fu)
                    <div class="py-3 flex justify-between items-center text-xs">
                        <div>
                            <span class="font-bold text-slate-900 block">{{ $fu->lead->full_name ?? 'Lead' }}</span>
                            <span class="text-slate-500">{{ $fu->remarks }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold text-[11px] shrink-0 border border-amber-200">
                            {{ \Carbon\Carbon::parse($fu->follow_up_date)->format('M d, g:i A') }}
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-sm">No pending follow-ups scheduled.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Commission Earned -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-emerald-600"></i> Recent Commissions
                </h3>
                <a href="{{ route('partner.commissions') }}" class="text-xs font-bold text-[#064A78] hover:underline">Full Ledger →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentCommissions as $comm)
                    <div class="py-3 flex justify-between items-center text-xs">
                        <div>
                            <span class="font-bold text-slate-900 block">App #{{ $comm->application->application_no ?? 'N/A' }}</span>
                            <span class="text-slate-400 font-mono">Gross: ₹{{ number_format($comm->gross_commission) }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-black text-emerald-600 text-sm block">₹{{ number_format($comm->partner_commission) }}</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $comm->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-sm">No commissions recorded yet.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
