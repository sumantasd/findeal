@extends('layouts.portal')

@section('portal_title', 'Demo Data Cleanup - Developer Control Center')
@section('page_title', 'Demo Data Cleanup')

@section('portal_content')
<div class="space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white rounded-2xl border border-rose-200 p-4">
            <div class="text-[10px] font-bold uppercase text-rose-600">Demo Customers</div>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $preview['counts']['demo_customers'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 p-4">
            <div class="text-[10px] font-bold uppercase text-rose-600">Demo Partners</div>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $preview['counts']['demo_partners'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-4">
            <div class="text-[10px] font-bold uppercase text-emerald-600">Real Records (Safe)</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $preview['counts']['real_customers'] + $preview['counts']['real_partners'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-4">
            <div class="text-[10px] font-bold uppercase text-amber-600">Unclassified (Untouched)</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $preview['counts']['unclassified_customers'] + $preview['counts']['unclassified_partners'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[10px] font-bold uppercase text-slate-500">Exclusive Demo Files</div>
            <div class="text-2xl font-black text-[#06345B] mt-1">{{ $preview['counts']['exclusive_files'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200 p-4">
            <div class="text-[10px] font-bold uppercase text-sky-700">Retained Financial/Legal</div>
            <div class="text-2xl font-black text-sky-800 mt-1">{{ $preview['counts']['retained_financial_records'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-sm font-black text-[#172B45]">Execute Verified Demo Cleanup</h2>
        <p class="text-xs text-slate-600">Only records explicitly tagged with <code>is_demo = true</code> (without financial/legal ledger locks) and their exclusive files will be removed. Real and Unclassified records are never modified.</p>

        <form method="POST" action="{{ route('admin.developer.demo-cleanup.execute') }}" class="space-y-4">
            @csrf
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

            <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                <input type="checkbox" name="confirm_cleanup" value="1" required class="rounded border-slate-300 text-[#F4511E]">
                <span>I confirm both backups are verified and approve deleting ONLY explicitly tagged demo records.</span>
            </label>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-extrabold shadow cursor-pointer">
                Execute Demo Cleanup
            </button>
        </form>
    </div>
</div>
@endsection
