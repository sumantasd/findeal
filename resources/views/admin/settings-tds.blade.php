@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto pb-12">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <a href="{{ route('admin.settings.security') }}" class="hover:text-[#F4511E] transition">Settings</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                <span class="text-[#172B45] font-semibold">TDS Configuration</span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] tracking-tight">TDS & Withholding Tax Desk</h1>
            <p class="text-slate-500 text-sm mt-0.5">Configure statutory tax deduction sections, applicable rates, PAN rules, and audit history</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-[#06345B] text-xs font-bold flex items-center gap-2">
                <i data-lucide="shield" class="w-3.5 h-3.5 text-[#F4511E]"></i>
                <span>Statutory Compliance System</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-3">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Active Policy Overview & CA Guidance -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-[#06345B] via-[#064A78] to-[#0B0F19] text-white rounded-2xl p-6 shadow-md relative overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/5 rounded-full pointer-events-none"></div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="px-2.5 py-1 rounded-md bg-white/20 text-white text-[10px] font-black uppercase tracking-wider backdrop-blur-xs">
                        {{ $activeSetting ? 'Custom Active Policy' : 'Default Production Policy' }}
                    </span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                </div>

                <p class="text-xs text-blue-200 uppercase tracking-wider font-semibold">Active Tax Section</p>
                <h3 class="text-3xl font-black mt-1">Section {{ $activeSetting?->section ?? '194H' }}</h3>
                <p class="text-xs text-blue-100 mt-0.5">TDS on Commission or Brokerage (Partner Earnings)</p>

                <div class="mt-6 pt-4 border-t border-white/10 grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <span class="text-blue-200 block text-[11px]">With Valid PAN:</span>
                        <span class="text-xl font-black text-white">{{ number_format($activeSetting?->rate_pan_available ?? 5.0, 2) }}%</span>
                    </div>
                    <div>
                        <span class="text-blue-200 block text-[11px]">Without Valid PAN:</span>
                        <span class="text-xl font-black text-rose-300">{{ number_format($activeSetting?->rate_pan_unavailable ?? 20.0, 2) }}%</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-3 border-t border-white/10 text-[11px] text-blue-200 flex items-center justify-between">
                <span>Annual Exemption Threshold:</span>
                <span class="font-bold text-white font-mono">₹{{ number_format($activeSetting?->annual_threshold ?? 15000) }}</span>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#F4511E] flex items-center justify-center">
                        <i data-lucide="scale" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#172B45]">Chartered Accountant & Statutory Compliance Advisory</h3>
                        <p class="text-[11px] text-slate-400">Important regulatory context for FINDEAL direct selling partners</p>
                    </div>
                </div>

                <div class="space-y-3 text-xs text-slate-600 leading-relaxed">
                    <p>
                        <strong class="text-slate-800">Finance (No. 2) Act, 2024 Amendment Notice:</strong>
                        The statutory rate for Section 194H (Commission / Brokerage) was legally reduced by Parliament from <strong>5% to 2%</strong> effective <strong>October 1, 2024</strong>. However, the existing system preserves 5.00% by default until explicitly configured and signed off by your legal/CA advisory.
                    </p>
                    <p>
                        <strong class="text-slate-800">Section 206AA Mandate:</strong>
                        Any partner who has not furnished a valid, seeded PAN number is subject to withholding at <strong>20.00%</strong>.
                    </p>
                    <p>
                        <strong class="text-slate-800">Safety Policy:</strong>
                        New configurations created through this desk are registered as <span class="font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded">INACTIVE</span>. They do not alter production payouts until formally approved by an authorized administrator.
                    </p>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Current Applied Rate: <strong class="text-[#06345B]">{{ number_format($activeSetting?->rate_pan_available ?? 5.0, 2) }}%</strong></span>
                <span class="text-slate-400 font-mono text-[11px]">Audit Engine Active</span>
            </div>
        </div>
    </div>

    <!-- Create New Configuration Form -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
        <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#06345B] flex items-center justify-center">
                    <i data-lucide="file-plus" class="w-4 h-4"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#172B45]">Submit New TDS Configuration</h2>
                    <p class="text-xs text-slate-500">Submit a new rate configuration. Remains inactive until authorized.</p>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-amber-50 text-amber-800 rounded-lg border border-amber-200">
                Requires Authorization
            </span>
        </div>

        <form action="{{ route('admin.settings.tds.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tax Section <span class="text-rose-500">*</span></label>
                    <select name="section" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                        <option value="194H" selected>Section 194H (Commission & Brokerage)</option>
                        <option value="194J">Section 194J (Professional / Technical Fees)</option>
                        <option value="194C">Section 194C (Contractor Payments)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Rate (PAN Available) % <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" min="0" max="100" name="rate_pan_available" value="2.00" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                    <span class="block text-[11px] text-slate-400 mt-1">E.g., 2.00% under FY25 amendment or 5.00%</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Rate (PAN Unavailable) % <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" min="0" max="100" name="rate_pan_unavailable" value="20.00" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                    <span class="block text-[11px] text-slate-400 mt-1">Section 206AA statutory default is 20.00%</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Annual Exemption Threshold (₹) <span class="text-rose-500">*</span></label>
                    <input type="number" step="1" min="0" name="annual_threshold" value="15000" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Effective From Date</label>
                    <input type="date" name="effective_from" value="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Payee Category</label>
                    <input type="text" name="payee_category" value="Individual Partner / Corporate Partner" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">CA / Legal Approval Justification & Notes</label>
                <textarea name="remarks" rows="2" placeholder="Reference CA advisory note, board resolution or legal guidance..."
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-[#F4511E] focus:bg-white transition"></textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold uppercase tracking-wider rounded-xl transition shadow-sm flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-[#F4511E]"></i>
                    <span>Submit Configuration for Review</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Configuration History & Activation Desk -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#06345B] flex items-center justify-center">
                    <i data-lucide="history" class="w-4 h-4"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-[#172B45]">TDS Configuration Audit History</h2>
                    <p class="text-xs text-slate-500">Immutable ledger of all submitted, approved and archived tax policies</p>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg">Audit Trail</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Section & Category</th>
                        <th class="py-3 px-4">Rate (With PAN)</th>
                        <th class="py-3 px-4">Rate (No PAN)</th>
                        <th class="py-3 px-4">Threshold</th>
                        <th class="py-3 px-4">Submitted By</th>
                        <th class="py-3 px-4">Approval State</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($history as $h)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-800">Section {{ $h->section }}</p>
                                <p class="text-[11px] text-slate-400">{{ $h->payee_category }}</p>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-emerald-700">
                                {{ number_format($h->rate_pan_available, 2) }}%
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-rose-600">
                                {{ number_format($h->rate_pan_unavailable, 2) }}%
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">
                                ₹{{ number_format($h->annual_threshold) }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $h->creator?->name ?? 'Admin' }}
                                <span class="block text-[11px] text-slate-400">{{ $h->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                @if($h->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-wider">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Active Policy
                                    </span>
                                @elseif($h->approved_at)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider">
                                        Archived
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold uppercase tracking-wider">
                                        Pending Approval
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                @if(!$h->is_active)
                                    <form action="{{ route('admin.settings.tds.approve', $h->id) }}" method="POST" onsubmit="return confirm('Authorize and activate this TDS configuration? This will become the operational rate for subsequent payouts.');">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold transition">
                                            Authorize & Activate
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Currently Operational</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                <i data-lucide="file-text" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                <p>No custom TDS configurations recorded. System is operating on default 5.00% under Section 194H.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100">
            {{ $history->links() }}
        </div>
    </div>
</div>
@endsection

