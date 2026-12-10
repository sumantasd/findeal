@extends('layouts.portal')

@section('portal_title', 'Data Export Center - FINDEAL Admin')
@section('page_title', 'Authorized Data Export Center (CSV / Structured Streams)')

@section('portal_content')
<div x-data="{ 
    exportModal: false, 
    selectedCategory: 'applications' 
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">System Data Export Center</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Stream and download authorized corporate datasets into standardized UTF-8 CSV formats with complete audit tracking.</p>
        </div>
        <button @click="exportModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="download-cloud" class="w-4 h-4 text-[#F4511E]"></i> Generate New Export
        </button>
    </div>

    <!-- Feedback Alerts -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- 10 Export Categories Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @php
            $catalog = [
                ['cat' => 'applications', 'label' => 'Loan Applications', 'icon' => 'file-text', 'desc' => 'Customer loan applications and lifecycle statuses.'],
                ['cat' => 'disbursements', 'label' => 'Disbursements', 'icon' => 'banknote', 'desc' => 'Multi-tranche bank disbursals & verification stamps.'],
                ['cat' => 'commissions', 'label' => 'Commission Ledger', 'icon' => 'wallet', 'desc' => 'Gross, TDS 5%, and net partner commission snapshots.'],
                ['cat' => 'payouts', 'label' => 'Payout Vouchers', 'icon' => 'send', 'desc' => 'Bank settlement vouchers and transaction UTR numbers.'],
                ['cat' => 'partners', 'label' => 'FINDEAL Partners', 'icon' => 'user-check', 'desc' => 'Registered partner directory, earnings & PAN records.'],
                ['cat' => 'customers', 'label' => 'Customer Profiles', 'icon' => 'contact', 'desc' => 'Borrower contact info, KYC markers & income data.'],
                ['cat' => 'employees', 'label' => 'Staff Directory', 'icon' => 'users', 'desc' => 'Internal employee directory & department allocations.'],
                ['cat' => 'departments', 'label' => 'Departments', 'icon' => 'layers', 'desc' => 'Divisional structures, heads & headcount totals.'],
                ['cat' => 'tasks', 'label' => 'Task Operations', 'icon' => 'check-square', 'desc' => 'Staff follow-ups, overdue statuses & notes.'],
                ['cat' => 'financials', 'label' => 'Financial Summary', 'icon' => 'bar-chart-2', 'desc' => 'Consolidated revenue, disbursal & tax metrics.'],
            ];
        @endphp

        @foreach($catalog as $item)
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between hover:border-[#06345B]/40 transition group">
            <div class="space-y-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center group-hover:bg-[#06345B] group-hover:text-white transition">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 text-[#F4511E] group-hover:text-white transition"></i>
                </div>
                <h4 class="font-extrabold text-[#172B45] text-xs leading-tight">{{ $item['label'] }}</h4>
                <p class="text-[11px] text-slate-500 font-medium leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            <div class="pt-4 mt-3 border-t border-slate-100">
                <form action="{{ route('admin.reports.exports.generate') }}" method="POST">
                    @csrf
                    <input type="hidden" name="category" value="{{ $item['cat'] }}">
                    <button type="submit" class="w-full py-1.5 rounded-xl border border-slate-200 hover:border-[#06345B] hover:bg-slate-50 text-[#06345B] text-[11px] font-bold transition flex items-center justify-center gap-1.5">
                        <i data-lucide="download" class="w-3.5 h-3.5 text-[#F4511E]"></i> Export CSV
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Export History Audit Log Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-[#172B45]">Export Activity & Download Audit Trail</h3>
                <p class="text-xs text-slate-400 font-medium mt-0.5">Immutable record of corporate dataset extractions, requesting administrators, and generated files.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i> Sanitized & Encrypted
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Dataset Category</th>
                        <th class="py-4 px-4">Filename</th>
                        <th class="py-4 px-4">Exported By</th>
                        <th class="py-4 px-4">Records Count</th>
                        <th class="py-4 px-4">File Size</th>
                        <th class="py-4 px-4">Timestamp</th>
                        <th class="py-4 px-6 text-right">Download</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($exports as $exp)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-[#06345B]/10 text-[#06345B]">
                                {{ $exp->category }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-slate-700">
                            {{ $exp->filename }}
                        </td>
                        <td class="py-4 px-4">
                            <span class="font-extrabold text-[#172B45]">{{ $exp->user?->name ?? 'Administrator' }}</span>
                            <span class="text-[10px] text-slate-400 font-mono block">{{ $exp->user?->email }}</span>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ number_format($exp->row_count) }} rows
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-600">
                            {{ $exp->formatted_size }}
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-500">
                            {{ $exp->created_at?->format('d M Y, H:i') }}
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('admin.reports.exports.download', $exp->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-[11px] font-bold shadow-2xs transition">
                                <i data-lucide="download" class="w-3.5 h-3.5 text-[#F4511E]"></i> Download
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No data export records generated yet. Click any category above to generate.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exports->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $exports->links() }}
        </div>
        @endif
    </div>

    <!-- CUSTOM EXPORT MODAL -->
    <div x-show="exportModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="exportModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="download-cloud" class="w-5 h-5 text-[#F4511E]"></i> Configure Custom Export
                </h3>
                <button @click="exportModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.reports.exports.generate') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Target Category *</label>
                    <select name="category" x-model="selectedCategory" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        @foreach($catalog as $cat)
                            <option value="{{ $cat['cat'] }}">{{ $cat['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">From Date (Optional)</label>
                        <input type="date" name="from_date" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">To Date (Optional)</label>
                        <input type="date" name="to_date" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-slate-500 text-[11px] leading-relaxed">
                    <strong class="text-slate-700 block mb-0.5">Security Compliance Note:</strong>
                    Personal authentication credentials, passwords, tokens, and raw OTP secrets are automatically redacted from all generated exports.
                </div>

                <div class="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                    <button type="button" @click="exportModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold shadow-sm transition">Generate Stream</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
