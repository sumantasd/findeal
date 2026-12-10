@extends('layouts.portal')

@section('portal_title', 'Financial Reports - FINDEAL Admin')
@section('page_title', 'Financial Revenue, Disbursement & Payout Ledger')

@section('portal_content')
<div class="space-y-6">

    <!-- KPI Summary: Loan Disbursements & Sanctions -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sanctioned Volume</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1 font-mono">₹{{ number_format($data['metrics']['sanctioned_amount'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Approved bank credit</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="landmark" class="w-5 h-5 text-[#064A78]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Verified Disbursed</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1 font-mono">₹{{ number_format($data['metrics']['verified_disbursed_amount'], 2) }}</h3>
                <span class="text-[10px] text-emerald-700/80 font-semibold block mt-0.5">Admin-verified tranches</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Actual Disbursed</p>
                <h3 class="text-2xl font-black text-[#06345B] mt-1 font-mono">₹{{ number_format($data['metrics']['actual_disbursed_amount'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Cumulative tranches</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="banknote" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pending Disbursement</p>
                <h3 class="text-2xl font-black text-amber-600 mt-1 font-mono">₹{{ number_format($data['metrics']['pending_disbursement_amount'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Sanctioned balance remaining</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- KPI Summary: Commission Ledger & TDS (Finance Remediation Aligned) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Gross Commission</p>
                <h3 class="text-2xl font-black text-[#06345B] mt-1 font-mono">₹{{ number_format($data['metrics']['gross_commission'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Eligible verified cases</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Statutory TDS (5%)</p>
                <h3 class="text-2xl font-black text-rose-600 mt-1 font-mono">₹{{ number_format($data['metrics']['tds_deducted'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Section 194H withheld</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="percent" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Net Payable Balance</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1 font-mono">₹{{ number_format($data['metrics']['net_payable'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Post-tax partner balance</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="badge-check" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Paid Out Settlement</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1 font-mono">₹{{ number_format($data['metrics']['commission_paid'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Completed vouchers</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="send" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions & Filter Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Financial Reporting Engine</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Strict adherence to FINDEAL policy: Commission is earned exclusively on verified, fully disbursed cases.</p>
        </div>
        <a href="{{ route('admin.reports.exports.generate', ['category' => 'financials'] + request()->all()) }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export Financial CSV
        </a>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.reports.financial') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            <div>
                <select name="period" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Time Periods</option>
                    <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>Today</option>
                    <option value="yesterday" {{ request('period') === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                    <option value="this_week" {{ request('period') === 'this_week' ? 'selected' : '' }}>This Week</option>
                    <option value="this_month" {{ request('period') === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="previous_month" {{ request('period') === 'previous_month' ? 'selected' : '' }}>Previous Month</option>
                </select>
            </div>
            <div>
                <select name="lender_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Banking Partners</option>
                    @foreach($lenders as $lender)
                        <option value="{{ $lender->id }}" {{ request('lender_id') == $lender->id ? 'selected' : '' }}>{{ $lender->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="product_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Loan Products</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="partner_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All FINDEAL Partners</option>
                    @foreach($partners as $partner)
                        <option value="{{ $partner->id }}" {{ request('partner_id') == $partner->id ? 'selected' : '' }}>{{ $partner->user?->name }} ({{ $partner->partner_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Apply Filters</button>
                @if(request()->hasAny(['period', 'lender_id', 'product_id', 'partner_id']))
                    <a href="{{ route('admin.reports.financial') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Comparative Financial Periods & Lender Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Comparative Period Benchmarks -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 text-[#F4511E]"></i> Multi-Period Financial Velocity
            </h3>
            <div class="divide-y divide-slate-100 text-xs font-medium">
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <span class="font-extrabold text-[#06345B] block">Today</span>
                        <span class="text-[10px] text-slate-400">Sanctioned: ₹{{ number_format($data['periods']['today']['sanctioned']) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-mono font-bold text-emerald-600 block">₹{{ number_format($data['periods']['today']['disbursed']) }} Disbursed</span>
                        <span class="text-[10px] font-mono text-slate-400">Comm: ₹{{ number_format($data['periods']['today']['commission']) }}</span>
                    </div>
                </div>
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <span class="font-extrabold text-[#06345B] block">This Week</span>
                        <span class="text-[10px] text-slate-400">Sanctioned: ₹{{ number_format($data['periods']['this_week']['sanctioned']) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-mono font-bold text-emerald-600 block">₹{{ number_format($data['periods']['this_week']['disbursed']) }} Disbursed</span>
                        <span class="text-[10px] font-mono text-slate-400">Comm: ₹{{ number_format($data['periods']['this_week']['commission']) }}</span>
                    </div>
                </div>
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <span class="font-extrabold text-[#06345B] block">This Month</span>
                        <span class="text-[10px] text-slate-400">Sanctioned: ₹{{ number_format($data['periods']['this_month']['sanctioned']) }}</span>
                    </div>
                    <div class="text-right">
                        <span class="font-mono font-bold text-emerald-600 block">₹{{ number_format($data['periods']['this_month']['disbursed']) }} Disbursed</span>
                        <span class="text-[10px] font-mono text-slate-400">Comm: ₹{{ number_format($data['periods']['this_month']['commission']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lender Breakdown -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                <i data-lucide="landmark" class="w-4 h-4 text-[#F4511E]"></i> Lender Portfolio Realization
            </h3>
            <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 text-xs">
                @forelse($data['lender_breakdown'] as $l)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-extrabold text-slate-700 block">{{ $l['lender_name'] }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $l['applications_count'] }} apps • Sanctioned ₹{{ number_format($l['sanctioned_amount'] / 100000, 2) }}L</span>
                    </div>
                    <div class="text-right">
                        <span class="font-mono font-bold text-emerald-600 block">₹{{ number_format($l['verified_disbursed_amount'] / 100000, 2) }}L Verified</span>
                        <span class="text-[10px] font-mono text-slate-400">Comm: ₹{{ number_format($l['commission_earned']) }}</span>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-slate-400">No lender distribution data available.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
