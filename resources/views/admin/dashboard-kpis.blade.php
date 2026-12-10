@extends('layouts.portal')

@section('portal_title', 'KPIs & Performance Metrics - FINDEAL Admin')
@section('portal_badge', 'ADMIN PORTAL')
@section('page_title', 'KPIs & Analytics')

@section('portal_content')
<div class="space-y-6" x-data="{ dateFilterOpen: false, customModal: false }">

    <!-- 1. Header Bar with Date Range Filter & CSV Export -->
    <div class="bg-white p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#FFF7ED] text-[#F4511E] border border-[#F4511E]/20">
                    Live Analytics
                </span>
                <span class="text-xs font-semibold text-slate-400">&bull; {{ $periodLabel }}</span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] tracking-tight">Key Performance Indicators & Metrics</h1>
            <p class="text-xs text-[#64748B] font-medium mt-0.5">Comprehensive real-time reporting across customers, pipeline, underwriters, and banking institutions.</p>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <!-- Date Filter Dropdown -->
            <div class="relative flex-1 sm:flex-initial" @click.away="dateFilterOpen = false">
                <button @click="dateFilterOpen = !dateFilterOpen" 
                        class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-[#F8FAFC] border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-2xs hover:border-[#F4511E] transition flex items-center justify-between sm:justify-start gap-2 focus:outline-none">
                    <i data-lucide="calendar" class="w-4 h-4 text-[#F4511E]"></i>
                    <span>{{ $periodLabel }}</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="dateFilterOpen ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="dateFilterOpen" 
                     x-transition 
                     class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-[#E8EDF3] py-2 z-50 text-xs font-semibold">
                    <a href="{{ route('admin.dashboard.kpis', ['period' => 'today']) }}" class="block px-4 py-2 hover:bg-[#F8FAFC] {{ $period === 'today' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">Today</a>
                    <a href="{{ route('admin.dashboard.kpis', ['period' => '7days']) }}" class="block px-4 py-2 hover:bg-[#F8FAFC] {{ $period === '7days' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">Last 7 Days</a>
                    <a href="{{ route('admin.dashboard.kpis', ['period' => '30days']) }}" class="block px-4 py-2 hover:bg-[#F8FAFC] {{ $period === '30days' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">Last 30 Days</a>
                    <a href="{{ route('admin.dashboard.kpis', ['period' => 'this_month']) }}" class="block px-4 py-2 hover:bg-[#F8FAFC] {{ $period === 'this_month' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">This Month</a>
                    <a href="{{ route('admin.dashboard.kpis', ['period' => 'last_month']) }}" class="block px-4 py-2 hover:bg-[#F8FAFC] {{ $period === 'last_month' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">Last Month</a>
                    <a href="{{ route('admin.dashboard.kpis', ['period' => 'this_year']) }}" class="block px-4 py-2 hover:bg-[#F8FAFC] {{ $period === 'this_year' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">This Year</a>
                </div>
            </div>

            <!-- Export to CSV Button -->
            <a href="{{ route('admin.dashboard.kpis', array_merge(request()->query(), ['export' => 'csv'])) }}" 
               class="px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#08416F] text-white text-xs font-bold shadow-xs transition flex items-center gap-2 whitespace-nowrap">
                <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 2. Financial Metrics Matrix (4 Executive Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <div class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold text-[#64748B] uppercase tracking-wider">Total Disbursed Volume</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#172B45] tracking-tight">₹{{ number_format($totalDisbursedAmount, 2) }}</div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 font-semibold pt-1">
                <span>Funded Loan Files</span>
                <span class="text-emerald-600 font-bold">{{ $disbursedApps }} Disbursed</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold text-[#64748B] uppercase tracking-wider">Pipeline Request Volume</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#172B45] tracking-tight">₹{{ number_format($totalRequestedAmount, 2) }}</div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 font-semibold pt-1">
                <span>Sanctioned: ₹{{ number_format($totalSanctionedAmount, 2) }}</span>
                <span class="text-blue-600 font-bold">{{ $totalApplications }} Apps</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold text-[#64748B] uppercase tracking-wider">Gross Partner Commission</span>
                <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#F4511E] flex items-center justify-center">
                    <i data-lucide="coins" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#F4511E] tracking-tight">₹{{ number_format($totalGrossCommission, 2) }}</div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 font-semibold pt-1">
                <span>Pending Approval</span>
                <span class="text-amber-600 font-bold">₹{{ number_format($pendingCommission, 2) }}</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold text-[#64748B] uppercase tracking-wider">Completed Payouts</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-[#172B45] tracking-tight">₹{{ number_format($totalPayout, 2) }}</div>
            <div class="flex items-center justify-between text-[11px] text-slate-500 font-semibold pt-1">
                <span>Pending Bank Transfer</span>
                <span class="text-purple-600 font-bold">₹{{ number_format($pendingPayout, 2) }}</span>
            </div>
        </div>

    </div>

    <!-- 3. Customer & Lead Conversion Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Customer Growth & Activity Card -->
        <div class="bg-white p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-[#172B45]">Customer Base & Growth</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Borrower account lifecycle and activity</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $customerGrowth['is_positive'] ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    {!! $customerGrowth['is_positive'] ? '&uarr;' : '&darr;' !!} {{ $customerGrowth['signed'] }} period growth
                </span>
            </div>

            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="p-3 bg-[#F8FAFC] rounded-2xl border border-slate-100">
                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">Total Registered</span>
                    <span class="text-xl font-black text-[#172B45]">{{ number_format($totalCustomers) }}</span>
                </div>
                <div class="p-3 bg-emerald-50/50 rounded-2xl border border-emerald-100">
                    <span class="block text-[10px] font-bold text-emerald-700 uppercase">Active Borrowers</span>
                    <span class="text-xl font-black text-emerald-700">{{ number_format($activeCustomers) }}</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                    <span class="block text-[10px] font-bold text-slate-500 uppercase">New In Period</span>
                    <span class="text-xl font-black text-[#F4511E]">{{ number_format($newCustomers) }}</span>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-600 font-medium">
                    <span>Borrowers with active loan applications:</span>
                    <span class="font-bold text-slate-900">{{ $totalCustomers > 0 ? round(($activeCustomers / $totalCustomers) * 100, 1) : 0 }}% of user base</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-[#2563EB] h-2 rounded-full" style="width: {{ $totalCustomers > 0 ? ($activeCustomers / $totalCustomers) * 100 : 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Lead Pipeline & Conversion Funnel Card -->
        <div class="bg-white p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#EA580C] flex items-center justify-center">
                        <i data-lucide="crosshair" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-[#172B45]">Lead Ingestion & Conversion</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Funnel efficiency from lead to application</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $conversionRate }}% Conversion Rate
                </span>
            </div>

            <div class="grid grid-cols-4 gap-2 text-center">
                <div class="p-2.5 bg-[#F8FAFC] rounded-2xl border border-slate-100">
                    <span class="block text-[10px] font-bold text-[#64748B] uppercase">Total Leads</span>
                    <span class="text-lg font-black text-[#172B45]">{{ number_format($totalLeads) }}</span>
                </div>
                <div class="p-2.5 bg-blue-50/50 rounded-2xl border border-blue-100">
                    <span class="block text-[10px] font-bold text-blue-700 uppercase">New</span>
                    <span class="text-lg font-black text-blue-700">{{ number_format($newLeads) }}</span>
                </div>
                <div class="p-2.5 bg-amber-50/50 rounded-2xl border border-amber-100">
                    <span class="block text-[10px] font-bold text-amber-700 uppercase">Contacted</span>
                    <span class="text-lg font-black text-amber-700">{{ number_format($inProgressLeads) }}</span>
                </div>
                <div class="p-2.5 bg-emerald-50/50 rounded-2xl border border-emerald-100">
                    <span class="block text-[10px] font-bold text-emerald-700 uppercase">Converted</span>
                    <span class="text-lg font-black text-emerald-700">{{ number_format($convertedLeads) }}</span>
                </div>
            </div>

            <!-- Leads by Source Breakdown -->
            <div>
                <span class="block text-[11px] font-extrabold text-[#64748B] uppercase mb-2">Leads by Ingestion Channel</span>
                <div class="flex flex-wrap gap-2">
                    @forelse($leadsBySource as $src)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                            <span>{{ $src->source_name }}:</span>
                            <span class="font-bold text-[#172B45]">{{ $src->count }}</span>
                        </span>
                    @empty
                        <span class="text-xs text-slate-400">No source records logged.</span>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- 4. Top Performing Partners & Banking Partner Volumes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Top Performing FINDEAL Partners Table -->
        <div class="bg-white p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="award" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-[#172B45]">Top Performing FINDEAL Partners</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Ranked by verified disbursement volume</p>
                    </div>
                </div>
                <a href="{{ route('admin.agents.active') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View All DSAs</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-bold border-b border-slate-100">
                            <th class="pb-2.5">Partner Name / Agency</th>
                            <th class="pb-2.5">Code</th>
                            <th class="pb-2.5 text-center">Files</th>
                            <th class="pb-2.5 text-right">Disbursed (₹)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($topPartners as $partner)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-2.5 font-bold text-[#172B45]">
                                    {{ $partner->user->name ?? ($partner->company_name ?? 'FINDEAL Partner') }}
                                </td>
                                <td class="py-2.5 text-slate-500 font-mono">{{ $partner->partner_code ?: 'PRT-' . $partner->id }}</td>
                                <td class="py-2.5 text-center font-bold text-[#064A78]">{{ $partner->applications_count }}</td>
                                <td class="py-2.5 text-right font-black text-emerald-700">₹{{ number_format((float) $partner->total_disbursed, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-slate-400">No partner disbursement records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Lender Portfolio Disbursement Matrix -->
        <div class="bg-white p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i data-lucide="landmark" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-[#172B45]">Banking Institution Performance</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Disbursement distribution by bank / NBFC partner</p>
                    </div>
                </div>
                <a href="{{ route('admin.lenders') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View Lenders</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-bold border-b border-slate-100">
                            <th class="pb-2.5">Bank / NBFC Name</th>
                            <th class="pb-2.5 text-center">Applications</th>
                            <th class="pb-2.5 text-right">Disbursed Volume (₹)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($lenderStats as $lender)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-2.5 font-bold text-[#172B45]">{{ $lender->name }}</td>
                                <td class="py-2.5 text-center font-bold text-[#064A78]">{{ $lender->applications_count }}</td>
                                <td class="py-2.5 text-right font-black text-emerald-700">₹{{ number_format((float) $lender->total_disbursed, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-slate-400">No lender distribution records logged.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
