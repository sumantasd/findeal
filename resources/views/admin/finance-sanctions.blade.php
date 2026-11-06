@extends('layouts.portal')

@section('portal_title', 'Sanctioned Loan Queue - FINDEAL Admin')
@section('page_title', 'Institutional Sanction Letters & Pipeline')

@section('portal_content')
<div x-data="{ 
    recordModal: false,
    editModal: false,
    selectedSanction: null,
    currentSanction: {
        id: '',
        sanctioned_amount: '',
        interest_rate: '',
        tenure_months: '',
        status: 'Sanctioned',
        remarks: ''
    },
    openEdit(s) {
        this.selectedSanction = s;
        this.currentSanction = {
            id: s.id,
            sanctioned_amount: s.sanctioned_amount,
            interest_rate: s.interest_rate,
            tenure_months: s.tenure_months,
            status: s.status || 'Sanctioned',
            remarks: s.remarks || ''
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Commissions & Payouts</span>
                <span>/</span>
                <span class="text-[#172B45]">Sanctioned Queue</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Institutional Sanctioned Queue</h1>
            <p class="text-xs text-slate-500 font-medium">Monitor official bank sanction letters, validity windows, borrower agreements, and e-NACH mandates before disbursal.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.finance.disbursements') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:bg-slate-50 transition">
                <i data-lucide="banknote" class="w-4 h-4 text-[#064A78]"></i> Disbursements Desk
            </a>
            <button @click="recordModal = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D83B0D] text-white text-xs font-bold shadow-sm transition">
                <i data-lucide="file-plus" class="w-4 h-4"></i> Record Bank Sanction
            </button>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Sanctions</span>
                <span class="text-2xl font-black text-[#172B45] mt-0.5 block">{{ $metrics['total'] ?? count($sanctions) }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Sanction Letters Issued</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                <i data-lucide="file-check-2" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Sanctioned Value</span>
                <span class="text-2xl font-black text-emerald-600 mt-0.5 block">₹{{ number_format(($metrics['sanctioned_amount'] ?? 0) / 100000, 2) }}L</span>
                <span class="text-[10px] text-emerald-600 font-bold mt-1 block">Institutional Credit</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending Disbursal</span>
                <span class="text-2xl font-black text-amber-600 mt-0.5 block">{{ $metrics['pending_disbursement'] ?? 0 }}</span>
                <span class="text-[10px] text-amber-600 font-bold mt-1 block">Ready for Bank Transfer</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Approved in Pipeline</span>
                <span class="text-2xl font-black text-[#064A78] mt-0.5 block">{{ $metrics['approved_apps'] ?? 0 }}</span>
                <span class="text-[10px] text-slate-500 font-semibold mt-1 block">Underwriting Passed</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i data-lucide="award" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-4 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.finance.sanctions') }}" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Sanction Letter #, Application No, Borrower Name..." 
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:outline-none focus:border-[#064A78] text-[#172B45] placeholder-slate-400">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition shrink-0 flex items-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if(request()->filled('search'))
                    <a href="{{ route('admin.finance.sanctions') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sanctions Table -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Sanctioned Queue Directory</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Showing confirmed bank credit sanctions awaiting borrower execution and disbursement</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                {{ $sanctions->total() }} Records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-[#F8FAFC] text-slate-500 font-bold border-b border-[#E8EDF3] text-[11px] uppercase tracking-wider">
                        <th class="py-3.5 px-4">Sanction Letter #</th>
                        <th class="py-3.5 px-4">Application No</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Bank / Lender</th>
                        <th class="py-3.5 px-4">Sanctioned Amount</th>
                        <th class="py-3.5 px-4">APR & Tenure</th>
                        <th class="py-3.5 px-4">Validity Date</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3]">
                    @forelse($sanctions as $sanction)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#06345B]">
                                {{ $sanction->sanction_letter_no }}
                                <span class="text-[10px] text-slate-400 block font-normal">{{ $sanction->sanction_date }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-mono font-bold text-[#172B45]">
                                {{ $sanction->application?->application_no }}
                                <span class="text-[10px] text-slate-400 block font-normal">{{ $sanction->application?->product?->name }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-bold text-[#172B45]">
                                {{ $sanction->application?->customer?->user?->name ?? 'Borrower' }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-bold text-[#064A78] block">{{ $sanction->application?->lender?->name ?? 'Lender' }}</span>
                            </td>

                            <td class="py-3.5 px-4 font-black text-emerald-600 text-sm">
                                ₹{{ number_format($sanction->sanctioned_amount) }}
                            </td>

                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                <div>{{ $sanction->interest_rate }}% p.a.</div>
                                <span class="text-[10px] text-slate-400">{{ $sanction->tenure_months }} Months</span>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600">
                                {{ $sanction->valid_till }}
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $sanction->status === 'Sanctioned' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $sanction->status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openEdit({{ json_encode($sanction) }})" title="Edit Sanction" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <a href="{{ route('admin.finance.disbursements', ['search' => $sanction->application?->application_no]) }}" title="Proceed to Disbursement" class="px-2.5 py-1 rounded-lg bg-[#F4511E] hover:bg-[#D83B0D] text-white font-bold text-[10px] transition flex items-center gap-1">
                                        <i data-lucide="arrow-right" class="w-3 h-3"></i> Disburse
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <i data-lucide="file-check-2" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p class="font-bold text-sm text-slate-600">No active sanctions in queue</p>
                                <p class="text-xs text-slate-400 mt-0.5">Record a new sanction letter using the button above.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sanctions->hasPages())
            <div class="p-4 border-t border-[#E8EDF3]">
                {{ $sanctions->links() }}
            </div>
        @endif
    </div>

    <!-- Record Bank Sanction Modal -->
    <div x-show="recordModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto" @click.away="recordModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="file-plus" class="w-5 h-5 text-[#F4511E]"></i> Record Institutional Sanction Letter
                </h3>
                <button @click="recordModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.finance.sanctions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Approved Loan Application *</label>
                    <select name="application_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($approvedApplications as $app)
                            <option value="{{ $app->id }}">
                                {{ $app->application_no }} • {{ $app->customer?->user?->name }} ({{ $app->product?->name }} • Requested: ₹{{ number_format($app->requested_amount) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Sanctioning Bank / NBFC *</label>
                        <select name="lender_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            @foreach($lenders as $ldr)
                                <option value="{{ $ldr->id }}">{{ $ldr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Sanction Letter Number *</label>
                        <input type="text" name="sanction_letter_no" required placeholder="e.g. HDFC/SAN/2026/9021" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Sanctioned Amount (₹) *</label>
                        <input type="number" name="sanctioned_amount" required value="1000000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Approved APR (% p.a.) *</label>
                        <input type="number" step="0.01" name="interest_rate" required value="10.50" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tenure (Mos) *</label>
                        <input type="number" name="tenure_months" required value="60" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Sanction Date *</label>
                        <input type="date" name="sanction_date" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Valid Till *</label>
                        <input type="date" name="valid_till" required value="{{ date('Y-m-d', strtotime('+30 days')) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Upload Sanction Letter Copy (PDF/JPG)</label>
                    <input type="file" name="sanction_letter" accept=".pdf,image/*" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:outline-none">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Underwriter Remarks</label>
                    <textarea name="remarks" rows="2" placeholder="Approval conditions, pre-disbursement checklist items..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="recordModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Save Sanction
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Sanction Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-md w-full p-6 space-y-4" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="edit-3" class="w-5 h-5 text-[#064A78]"></i> Edit Sanction Terms
                </h3>
                <button @click="editModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('admin/finance/sanctions') }}/' + currentSanction.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Sanctioned Amount (₹) *</label>
                    <input type="number" name="sanctioned_amount" x-model="currentSanction.sanctioned_amount" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Interest Rate (% p.a.) *</label>
                        <input type="number" step="0.01" name="interest_rate" x-model="currentSanction.interest_rate" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tenure (Months) *</label>
                        <input type="number" name="tenure_months" x-model="currentSanction.tenure_months" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Status *</label>
                    <select name="status" x-model="currentSanction.status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="Sanctioned">Sanctioned</option>
                        <option value="Agreement Signed">Agreement Signed</option>
                        <option value="Ready for Disbursal">Ready for Disbursal</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Remarks</label>
                    <textarea name="remarks" x-model="currentSanction.remarks" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E8EDF3]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold">
                        Update Sanction
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
