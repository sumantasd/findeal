@extends('layouts.portal')

@section('portal_title', 'Loan Portfolio Analytics - FINDEAL Admin')
@section('page_title', 'Loan Portfolio Funnel & Conversion Analytics')

@section('portal_content')
<div class="space-y-6">

    <!-- KPI Summary Row: Applications & Conversion -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Applications</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $analytics['counts']['total'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">All customer submissions</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="file-text" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Conversion Rate</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $analytics['rates']['conversion_rate'] }}%</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Disbursed / Submitted</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sanctioned Volume</p>
                <h3 class="text-2xl font-black text-[#06345B] mt-1 font-mono">₹{{ number_format($analytics['volumes']['sanctioned_volume'] / 100000, 2) }}L</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">{{ $analytics['counts']['sanctioned'] }} sanctioned cases</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Disbursed Volume</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1 font-mono">₹{{ number_format($analytics['volumes']['disbursed_volume'] / 100000, 2) }}L</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">{{ $analytics['counts']['disbursed'] }} completed disbursals</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="banknote" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Loan Lifecycle Pipeline & Funnel Analysis</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Comprehensive tracking of application conversion, underwriter stages, ticket slabs, and lender metrics.</p>
        </div>
        <a href="{{ route('admin.reports.exports.applications') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export Loan Dataset
        </a>
    </div>

    <!-- Application Funnel Pipeline -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
            <i data-lucide="git-merge" class="w-4 h-4 text-[#F4511E]"></i> Lifecycle Stage Funnel
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-center">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-slate-400">1. Submitted</span>
                <div class="text-xl font-black text-slate-700">{{ $analytics['counts']['submitted'] }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-blue-600">2. Under Review</span>
                <div class="text-xl font-black text-blue-700">{{ $analytics['counts']['under_review'] }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-indigo-600">3. Approved</span>
                <div class="text-xl font-black text-indigo-700">{{ $analytics['counts']['approved'] }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-purple-50 border border-purple-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-purple-600">4. Sanctioned</span>
                <div class="text-xl font-black text-purple-700">{{ $analytics['counts']['sanctioned'] }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-emerald-600">5. Disbursed</span>
                <div class="text-xl font-black text-emerald-700">{{ $analytics['counts']['disbursed'] }}</div>
            </div>
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 space-y-1">
                <span class="text-[10px] uppercase font-bold text-rose-600">Rejected</span>
                <div class="text-xl font-black text-rose-700">{{ $analytics['counts']['rejected'] }}</div>
            </div>
        </div>
    </div>

    <!-- Loan Slabs & Monthly Velocity Trends -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Ticket Slabs -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                <i data-lucide="layers" class="w-4 h-4 text-[#F4511E]"></i> Loan Ticket Size Distribution
            </h3>
            <div class="space-y-3 text-xs font-semibold">
                <div class="space-y-1">
                    <div class="flex justify-between text-slate-700">
                        <span>Micro Loans (< ₹5 Lakhs)</span>
                        <span class="font-mono font-bold">{{ $analytics['slabs']['under_5l'] }} cases</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-[#06345B] rounded-full" style="width: {{ $analytics['counts']['total'] > 0 ? ($analytics['slabs']['under_5l'] / $analytics['counts']['total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-slate-700">
                        <span>Mid-Market (₹5L – ₹15 Lakhs)</span>
                        <span class="font-mono font-bold">{{ $analytics['slabs']['5l_to_15l'] }} cases</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-[#064A78] rounded-full" style="width: {{ $analytics['counts']['total'] > 0 ? ($analytics['slabs']['5l_to_15l'] / $analytics['counts']['total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-slate-700">
                        <span>Commercial & High Ticket (₹15L – ₹50 Lakhs)</span>
                        <span class="font-mono font-bold">{{ $analytics['slabs']['15l_to_50l'] }} cases</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $analytics['counts']['total'] > 0 ? ($analytics['slabs']['15l_to_50l'] / $analytics['counts']['total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-slate-700">
                        <span>Jumbo Credit (> ₹50 Lakhs)</span>
                        <span class="font-mono font-bold">{{ $analytics['slabs']['above_50l'] }} cases</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-[#F4511E] rounded-full" style="width: {{ $analytics['counts']['total'] > 0 ? ($analytics['slabs']['above_50l'] / $analytics['counts']['total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Trends -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-extrabold text-[#172B45] flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 text-[#F4511E]"></i> Monthly Disbursal Trajectory (Last 6 Months)
            </h3>
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($analytics['monthly_trend'] as $m)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-extrabold text-[#06345B] block">{{ $m['month'] }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $m['count'] }} inbound applications</span>
                    </div>
                    <div class="text-right">
                        <span class="font-mono font-bold text-emerald-600 block">₹{{ number_format($m['disbursed_amount'] / 100000, 2) }}L</span>
                        <span class="text-[9.5px] uppercase font-bold text-slate-400">Disbursed</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
