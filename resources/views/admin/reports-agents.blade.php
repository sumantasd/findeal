@extends('layouts.portal')

@section('portal_title', 'Partner Performance - FINDEAL Admin')
@section('page_title', 'Partner Commission Realization Leaderboard')

@section('portal_content')
<div x-data="{ 
    detailModal: false, 
    currentAgent: {},
    openDetail(a) {
        this.currentAgent = a;
        this.detailModal = true;
    }
}" class="space-y-6">

    <!-- KPI Summary Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Partners</p>
                <h3 class="text-2xl font-black text-[#172B45] mt-1">{{ $data['summary']['total_agents'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Registered partner network</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="user-check" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Partners</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">{{ $data['summary']['active_agents'] }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Approved & submitting</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Commission Earned</p>
                <h3 class="text-2xl font-black text-[#06345B] mt-1 font-mono">₹{{ number_format($data['summary']['total_commission_earned'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Verified disbursed loans</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Paid Out Settlements</p>
                <h3 class="text-2xl font-black text-[#F4511E] mt-1 font-mono">₹{{ number_format($data['summary']['total_commission_paid'], 2) }}</h3>
                <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Disbursed to bank accounts</span>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-[#F4511E]/10 text-[#F4511E] flex items-center justify-center">
                <i data-lucide="send" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Partner Realization & Leaderboard</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Commissions are strictly generated and earned from verified, fully disbursed loan files.</p>
        </div>
        <a href="{{ route('admin.reports.exports.agents') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export Partner CSV
        </a>
    </div>

    <!-- Agent Leaderboard Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">FINDEAL Partner</th>
                        <th class="py-4 px-4">Partner Code</th>
                        <th class="py-4 px-4">Application Funnel</th>
                        <th class="py-4 px-4">Verified Disbursed</th>
                        <th class="py-4 px-4">Commission Earned</th>
                        <th class="py-4 px-4">Settled (Paid)</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($data['agents'] as $row)
                    @php $p = $row['partner']; @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] font-extrabold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($p->user?->name ?? 'P', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $p->user?->name ?? 'Partner' }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $p->agency_name ?? 'Individual Partner' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ $p->partner_code }}
                        </td>
                        <td class="py-4 px-4">
                            <div class="text-[11px] font-mono">
                                <span class="font-bold text-slate-700">{{ $row['applications_count'] }} Apps</span> • 
                                <span class="text-purple-600 font-bold">{{ $row['sanctioned_count'] }} Sanc</span> • 
                                <span class="text-emerald-600 font-black">{{ $row['disbursed_count'] }} Disb</span>
                            </div>
                            <span class="text-[10px] text-slate-400 font-semibold block mt-0.5">Conversion: {{ $row['conversion_rate'] }}%</span>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-slate-700">
                            ₹{{ number_format($row['verified_disbursed_amount'], 2) }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-mono font-black text-emerald-600 text-xs block">₹{{ number_format($row['commission_earned'], 2) }}</span>
                            <span class="text-[10px] text-slate-400">Approved: ₹{{ number_format($row['commission_approved'], 2) }}</span>
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-mono font-bold text-[#F4511E] text-xs block">₹{{ number_format($row['commission_paid'], 2) }}</span>
                            <span class="text-[10px] text-amber-600 font-semibold">Bal: ₹{{ number_format($row['commission_pending'], 2) }}</span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button type="button" @click="openDetail({{ json_encode($row) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="View Financial Breakdown">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No registered partners found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- AGENT DETAIL MODAL -->
    <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="detailModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-black text-[#172B45]" x-text="currentAgent.partner ? currentAgent.partner.user.name : 'Partner Details'"></h3>
                    <p class="text-xs text-slate-400 font-mono" x-text="currentAgent.partner ? (currentAgent.partner.partner_code + ' • ' + (currentAgent.partner.agency_name || 'Individual DSA')) : ''"></p>
                </div>
                <button @click="detailModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Verified Loan Disbursals</span>
                    <span class="text-base font-black text-[#06345B] font-mono" x-text="'₹' + Number(currentAgent.verified_disbursed_amount || 0).toLocaleString('en-IN')"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Application Conversion</span>
                    <span class="text-base font-black text-emerald-600" x-text="(currentAgent.conversion_rate || 0) + '%'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Gross Commission Earned</span>
                    <span class="text-base font-black text-emerald-600 font-mono" x-text="'₹' + Number(currentAgent.commission_earned || 0).toLocaleString('en-IN')"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Completed Payouts</span>
                    <span class="text-base font-black text-[#F4511E] font-mono" x-text="'₹' + Number(currentAgent.commission_paid || 0).toLocaleString('en-IN')"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 col-span-2">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Pending Payout Balance</span>
                    <span class="text-lg font-black text-amber-600 font-mono" x-text="'₹' + Number(currentAgent.commission_pending || 0).toLocaleString('en-IN')"></span>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="button" @click="detailModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Close</button>
            </div>
        </div>
    </div>

</div>
@endsection
