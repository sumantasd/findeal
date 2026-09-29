@extends('layouts.portal')

@section('portal_title', 'Executive Dashboard - FINDEAL Admin')
@section('portal_badge', 'OPERATIONAL OVERVIEW')
@section('page_title', 'Operational Overview')

@section('portal_content')
<div class="space-y-8">
    
    <!-- Welcome Header Banner -->
    <div class="bg-gradient-to-r from-[#06345B] via-[#064A78] to-[#06345B] text-white p-8 rounded-3xl shadow-lg border border-[#064A78]/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2 max-w-2xl">
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-[#F4511E] text-white text-[10px] font-black uppercase tracking-widest shadow-sm">
                    System Control Center
                </span>
                <span class="text-xs text-slate-300 font-semibold">{{ date('l, F j, Y') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Welcome back, {{ Auth::user()->name ?? 'Administrator' }}!</h1>
            <p class="text-slate-200 text-sm leading-relaxed">Here is your live operational overview across DSA Registrations, Applications, Disbursements, and Pending Tasks.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.applications') }}" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-bold text-xs shadow-md transition flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4"></i> View Applications
            </a>
            <a href="{{ route('admin.cms.settings') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs backdrop-blur-xs transition flex items-center gap-2">
                <i data-lucide="settings" class="w-4 h-4"></i> Global Settings
            </a>
        </div>
    </div>

    <!-- Metric KPI Grid (8 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- 1. Total Agents -->
        <a href="{{ route('admin.agents.registrations') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-[#064A78]/30 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Agents / DSAs</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-[#172B45]">{{ number_format($totalPartners) }}</span>
                <span class="text-xs font-semibold text-emerald-600 flex items-center">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5 mr-1"></i> Active Network
                </span>
            </div>
        </a>

        <!-- 2. Pending KYC -->
        <a href="{{ route('admin.agents.kyc') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-amber-400/50 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending KYC</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-[#172B45]">{{ number_format($pendingKyc) }}</span>
                <span class="text-xs font-semibold text-amber-600">Requires Action</span>
            </div>
        </a>

        <!-- 3. Total Leads -->
        <a href="{{ route('admin.leads.website') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-[#064A78]/30 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Leads</span>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="user-plus" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-[#172B45]">{{ number_format($totalLeads) }}</span>
                <span class="text-xs font-semibold text-purple-600">Website & Agent</span>
            </div>
        </a>

        <!-- 4. Active Applications -->
        <a href="{{ route('admin.applications') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-[#064A78]/30 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Loan Applications</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-[#172B45]">{{ number_format($totalApplications) }}</span>
                <span class="text-xs font-semibold text-indigo-600">Total In-Pipeline</span>
            </div>
        </a>

        <!-- 5. Approved Apps -->
        <a href="{{ route('admin.loans.verification') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-emerald-400/50 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Approved / Sanctioned</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-emerald-700">{{ number_format($approvedApps) }}</span>
                <span class="text-xs font-semibold text-emerald-600">Verified Credit</span>
            </div>
        </a>

        <!-- 6. Pending Ops Tasks -->
        <a href="{{ route('admin.operations.tasks') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-rose-400/50 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Ops Queue</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-rose-600">{{ number_format($pendingOperationsTasks) }}</span>
                <span class="text-xs font-semibold text-rose-600">Queue Items</span>
            </div>
        </a>

        <!-- 7. Total Disbursed Volume -->
        <a href="{{ route('admin.finance.disbursements') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-[#064A78]/30 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Disbursements</span>
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-[#064A78] flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="banknote" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-black text-[#064A78]">₹{{ number_format($totalDisbursed) }}</span>
                <span class="text-xs font-semibold text-[#064A78]">Settled Loans</span>
            </div>
        </a>

        <!-- 8. Pending Commissions -->
        <a href="{{ route('admin.finance.commission-approval') }}" class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-[#F4511E]/40 transition space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Payout Approval</span>
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black group-hover:scale-110 transition">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-[#F4511E]">{{ number_format($pendingCommissions) }}</span>
                <span class="text-xs font-semibold text-[#F4511E]">DSA Payouts</span>
            </div>
        </a>
    </div>

    <!-- Analytics Charts & Stage Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Application Stage Distribution (Visual Progress Chart) -->
        <div class="lg:col-span-2 bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-lg font-bold text-[#172B45]">Loan Processing Workflow Distribution</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Live status breakdown of all submitted applications in the processing pipeline.</p>
                </div>
                <span class="px-3 py-1 bg-slate-100 text-[#064A78] text-xs font-bold rounded-full border border-slate-200">
                    {{ array_sum($statusDistribution) }} Total Applications
                </span>
            </div>

            <div class="space-y-4">
                @php
                    $maxVal = max(array_values($statusDistribution)) ?: 1;
                @endphp
                @foreach($statusDistribution as $stage => $count)
                    @php
                        $pct = round(($count / ($totalApplications ?: 1)) * 100);
                        $barWidth = round(($count / $maxVal) * 100);
                        $badgeColor = match($stage) {
                            'Submitted' => 'bg-blue-500',
                            'Under Review' => 'bg-amber-500',
                            'Verified' => 'bg-purple-500',
                            'Sanctioned' => 'bg-sky-500',
                            'Disbursed' => 'bg-emerald-500',
                            'Rejected' => 'bg-rose-500',
                            default => 'bg-slate-500',
                        };
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-700 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $badgeColor }}"></span>
                                {{ $stage }}
                            </span>
                            <span class="text-[#172B45] font-mono">{{ $count }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span></span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5 border border-slate-200/60">
                            <div class="{{ $badgeColor }} h-full rounded-full transition-all duration-500" style="width: {{ max($barWidth, 4) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Audit Log Feed -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h3 class="text-lg font-bold text-[#172B45]">System Action Feed</h3>
                    <a href="{{ route('admin.dashboard.activities') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] transition">View All</a>
                </div>

                <div class="space-y-4 pt-4">
                    @forelse($recentActivities as $log)
                        <div class="flex items-start gap-3 text-xs">
                            <div class="w-7 h-7 rounded-full bg-[#06345B] text-white flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">
                                {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <p class="font-bold text-[#172B45] truncate">{{ $log->user->name ?? 'System' }}</p>
                                <p class="text-slate-500 text-[11px] leading-tight">{{ $log->description }}</p>
                                <span class="text-[10px] text-slate-400 font-mono mt-0.5 block">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic text-center py-6">No recent system activity logged yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <a href="{{ route('admin.audit.admin-actions') }}" class="w-full py-2.5 bg-slate-50 hover:bg-slate-100 text-[#064A78] font-bold text-xs rounded-xl flex items-center justify-center gap-1.5 transition">
                    <i data-lucide="shield" class="w-3.5 h-3.5"></i> Full Audit Trail
                </a>
            </div>
        </div>
    </div>

    <!-- Compact Recent Applications Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden space-y-4 p-6 sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-lg font-bold text-[#172B45]">Recent Loan Applications</h3>
                <p class="text-xs text-slate-400 mt-0.5">Latest submitted applications requiring verification and sanction workflow.</p>
            </div>
            <a href="{{ route('admin.applications') }}" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                Manage Applications <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3">App No</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Lender</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentApplications as $app)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-3.5 font-bold font-mono text-[#064A78]">#{{ $app->application_no }}</td>
                            <td class="px-4 py-3.5 font-semibold text-[#172B45]">{{ $app->customer->user->name ?? 'Customer' }}</td>
                            <td class="px-4 py-3.5 text-slate-700 text-xs">{{ $app->product->name ?? 'Loan' }}</td>
                            <td class="px-4 py-3.5 text-slate-700 text-xs">{{ $app->lender->name ?? 'TBD' }}</td>
                            <td class="px-4 py-3.5 font-bold text-[#172B45]">₹{{ number_format($app->requested_amount) }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-[#064A78] border border-blue-100">
                                    {{ $app->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                No loan applications found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
