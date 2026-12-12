@extends('layouts.portal')

@section('portal_title', 'Full Website Data Reset - Developer Control Center')
@section('page_title', 'Full Website Data Reset')

@section('portal_content')
<div class="space-y-6" x-data="{ selectAll() { document.querySelectorAll('.reset-cat-checkbox').forEach(cb => cb.checked = true); } }">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#06345B] to-[#064A78] p-6 text-white shadow-lg flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E] text-white">Developer-Only Controlled Operation</span>
            <h1 class="text-2xl font-black mt-1.5">Full Website Business Data Reset</h1>
            <p class="text-xs text-slate-200 mt-1">Selectively reset business data categories with mandatory pre-reset DB &amp; Files backups, compliance retention, and two-step verification. System settings, CMS, Admin &amp; Developer accounts remain protected.</p>
        </div>
        <form method="POST" action="{{ route('admin.developer.full-reset.backups') }}">
            @csrf
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-white text-[#06345B] hover:bg-slate-100 text-xs font-extrabold shadow cursor-pointer">
                + Create Fresh DB &amp; Files Backups Now
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Live Business Data Overview -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach([
            'Customers' => $overview['customers'],
            'Partners' => $overview['partners'],
            'Leads' => $overview['leads'],
            'Loan Applications' => $overview['loan_applications'],
            'Partner Apps' => $overview['partner_applications'],
            'KYC Records' => $overview['kyc_records'],
            'Uploaded Docs' => $overview['uploaded_documents'],
            'Agreements (Retained)' => $overview['agreements'],
            'Payments' => $overview['payments'],
            'Commissions (Retained)' => $overview['commissions'],
            'Disbursements (Retained)' => $overview['disbursements'],
            'Support Tickets' => $overview['support_tickets'],
        ] as $label => $count)
            <div class="bg-white rounded-2xl border border-slate-200 p-3.5">
                <div class="text-[10px] font-bold uppercase text-slate-400">{{ $label }}</div>
                <div class="text-xl font-black text-[#06345B] mt-1">{{ $count }}</div>
            </div>
        @endforeach
    </div>

    <!-- Step 1: Select Categories & Preview -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-black text-[#172B45]">Step 1: Select Eligible Business Data Categories &amp; Preview</h2>
                <p class="text-xs text-slate-500">System configuration, CMS pages, roles/permissions, Admin &amp; Developer accounts, and audit/backup logs are automatically protected.</p>
            </div>
            <button type="button" @click="selectAll()" class="px-3.5 py-1.5 rounded-xl bg-[#06345B]/10 text-[#06345B] text-xs font-extrabold hover:bg-[#06345B]/20 cursor-pointer">
                Select All Eligible Business Data
            </button>
        </div>

        <form method="POST" action="{{ route('admin.developer.full-reset.preview') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($categories as $key => $meta)
                    <label class="p-3.5 rounded-xl border border-slate-200 hover:border-[#06345B] flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="categories[]" value="{{ $key }}"
                               @checked(in_array($key, $selectedCategories, true))
                               class="reset-cat-checkbox mt-0.5 rounded border-slate-300 text-[#F4511E]">
                        <div>
                            <div class="text-xs font-black text-[#172B45]">{{ $meta['label'] }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $meta['description'] }}</div>
                        </div>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-extrabold cursor-pointer">
                Generate Reset Preview &rarr;
            </button>
        </form>
    </div>

    @if($preview)
        <!-- Step 2: Detailed Preview & Two-Step Confirmation -->
        <div class="bg-white rounded-2xl border-2 border-[#F4511E] p-6 space-y-5">
            <div>
                <span class="px-2.5 py-0.5 rounded bg-rose-100 text-rose-800 text-[10px] font-black uppercase">Step 2: Preview &amp; Two-Step Confirmation</span>
                <h2 class="text-lg font-black text-[#172B45] mt-1">RESET ALL ELIGIBLE BUSINESS DATA</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-[#F4F7FB] border border-slate-200 space-y-1">
                    <div class="font-black text-[#06345B] uppercase text-[10px]">Tables &amp; Deletable Counts</div>
                    @foreach($preview['deletable_counts'] as $tbl => $cnt)
                        <div class="flex justify-between"><span class="font-mono">{{ $tbl }}</span><strong>{{ $cnt }}</strong></div>
                    @endforeach
                    <div class="flex justify-between pt-1 border-t border-slate-200"><span>Exclusive Files</span><strong>{{ count($preview['exclusive_files']) }}</strong></div>
                </div>

                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 space-y-1">
                    <div class="font-black text-amber-900 uppercase text-[10px]">Retained for Financial / Legal Compliance</div>
                    @forelse($preview['retained_counts'] as $rk => $rc)
                        <div class="flex justify-between"><span>{{ $rk }}</span><strong>{{ $rc }}</strong></div>
                    @empty
                        <div class="text-amber-800">No compliance-locked records in selected scope.</div>
                    @endforelse
                </div>

                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 space-y-1">
                    <div class="font-black text-emerald-900 uppercase text-[10px]">Protected &amp; Never Deleted</div>
                    @foreach($protectedTables as $pt)
                        <div class="text-[11px] text-emerald-800">&bull; {{ $pt }}</div>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('admin.developer.full-reset.execute') }}" class="space-y-4 pt-3 border-t border-slate-200">
                @csrf
                @foreach($preview['selected_categories'] as $cat)
                    <input type="hidden" name="categories[]" value="{{ $cat }}">
                @endforeach

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Verified Database Backup *</label>
                        <select name="db_backup_id" required class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="">Select Verified DB Backup...</option>
                            @foreach($dbBackups as $b)
                                <option value="{{ $b->id }}">#{{ $b->id }} - {{ $b->backup_name }} ({{ $b->formatted_size }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Verified Files Backup *</label>
                        <select name="files_backup_id" required class="w-full rounded-xl border-slate-300 text-xs">
                            <option value="">Select Verified Files Backup...</option>
                            @foreach($filesBackups as $b)
                                <option value="{{ $b->id }}">#{{ $b->id }} - {{ $b->backup_name }} ({{ $b->formatted_size }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Re-enter Developer Password *</label>
                        <input type="password" name="password" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Type Exact Phrase: <code>{{ $expectedPhrase }}</code> *</label>
                        <input type="text" name="confirmation_phrase" required placeholder="{{ $expectedPhrase }}" class="w-full rounded-xl border-slate-300 text-sm font-mono">
                    </div>
                </div>

                <button type="submit" class="px-6 py-3 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-black uppercase tracking-wider shadow cursor-pointer">
                    RESET ALL ELIGIBLE BUSINESS DATA
                </button>
            </form>
        </div>
    @endif

    <!-- Full Data Reset History -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200">
            <h2 class="text-sm font-black text-[#172B45]">Full Data Reset History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Operation ID</th>
                        <th class="p-3.5">Developer</th>
                        <th class="p-3.5">Categories</th>
                        <th class="p-3.5">Backups Used</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($resetLogs as $rl)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-[#06345B]">{{ $rl->operation_uid }}</td>
                            <td class="p-3.5">{{ $rl->performer?->name ?? 'Developer' }}</td>
                            <td class="p-3.5 font-mono text-[11px]">{{ implode(', ', $rl->selected_categories_json ?? []) }}</td>
                            <td class="p-3.5 font-mono text-[11px]">DB #{{ $rl->db_backup_id }} / Files #{{ $rl->files_backup_id }}</td>
                            <td class="p-3.5">
                                <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] {{ $rl->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $rl->status }}</span>
                            </td>
                            <td class="p-3.5 font-mono text-[11px] text-slate-400">{{ $rl->created_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-400">No Full Website Data Reset operations recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
