@extends('layouts.portal')

@section('portal_title', 'Permanent Delete Confirmation - Developer Control Center')
@section('page_title', 'Permanent Delete Confirmation')

@section('portal_content')
<div class="max-w-3xl space-y-6">
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-rose-200 p-6 space-y-4">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded bg-rose-100 text-rose-800 text-[10px] font-black uppercase">Irreversible Action</span>
            <h2 class="text-lg font-black text-[#172B45]">Permanent Delete {{ ucfirst($summary['type']) }} #{{ $summary['record']->id }}</h2>
        </div>

        <div class="p-4 rounded-xl bg-[#F4F7FB] border border-slate-200 text-xs space-y-1.5">
            <div><strong>Account Name:</strong> {{ $summary['user']?->name ?? 'Unknown' }}</div>
            <div><strong>Exclusive Files to Remove:</strong> {{ count($summary['exclusive_files']) }}</div>
            <div><strong>Retained Financial / Legal Records:</strong> {{ $summary['retained_financial_count'] }}</div>
            @if($summary['must_retain_history'])
                <div class="text-amber-800 font-semibold pt-1">
                    Note: Because financial, loan, or legal agreement records exist, those ledger records will be retained for accounting/compliance and personal PII on the account will be anonymized rather than breaking ledger integrity.
                </div>
            @endif
        </div>

        <form method="POST" action="{{ route('admin.developer.trash.permanent-delete.execute', [$summary['type'], $summary['record']->id]) }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Verified Database Backup *</label>
                    <select name="db_backup_id" required class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">Select Verified DB Backup...</option>
                        @foreach($dbBackups as $b)
                            <option value="{{ $b->id }}">#{{ $b->id }} - {{ $b->backup_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Verified Files Backup *</label>
                    <select name="files_backup_id" required class="w-full rounded-xl border-slate-300 text-xs">
                        <option value="">Select Verified Files Backup...</option>
                        @foreach($filesBackups as $b)
                            <option value="{{ $b->id }}">#{{ $b->id }} - {{ $b->backup_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Re-enter Developer Password *</label>
                <input type="password" name="password" required class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Type Exact Confirmation Phrase: <code>{{ $expectedPhrase }}</code> *</label>
                <input type="text" name="confirmation_phrase" required placeholder="{{ $expectedPhrase }}" class="w-full rounded-xl border-slate-300 text-sm font-mono">
            </div>

            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('admin.developer.trash') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow cursor-pointer">
                    Confirm Permanent Delete
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
