@extends('layouts.portal')

@section('portal_title', 'Backup & Restore Center - FINDEAL')
@section('page_title', 'Backup & Restore Center')

@section('portal_content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="rounded-2xl bg-gradient-to-r from-[#06345B] to-[#064A78] p-6 text-white shadow-lg flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/15 text-white">Disaster Recovery &amp; Data Protection</span>
            <h1 class="text-2xl font-black mt-1.5">FINDEAL Backup &amp; Restore Center</h1>
            <p class="text-xs text-slate-200 mt-1">Encrypted-secret-safe Database ZIP backups, Private &amp; Public Files archives, Full bundles, integrity verification, and safe pre-backed-up Restore.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.backup.create') }}">
                @csrf
                <input type="hidden" name="backup_type" value="database">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-white text-[#06345B] hover:bg-slate-100 text-xs font-extrabold shadow cursor-pointer">
                    + Database Backup
                </button>
            </form>
            <form method="POST" action="{{ route('admin.backup.create') }}">
                @csrf
                <input type="hidden" name="backup_type" value="files">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs font-extrabold cursor-pointer">
                    + Files Backup
                </button>
            </form>
            <form method="POST" action="{{ route('admin.backup.create') }}">
                @csrf
                <input type="hidden" name="backup_type" value="full">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-extrabold shadow cursor-pointer">
                    + Full Backup (DB + Files)
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold uppercase text-slate-400">Total Backups</div>
            <div class="text-2xl font-black text-[#06345B] mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold uppercase text-slate-400">Database Backups</div>
            <div class="text-2xl font-black text-[#064A78] mt-1">{{ $stats['database'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold uppercase text-slate-400">Files Backups</div>
            <div class="text-2xl font-black text-indigo-700 mt-1">{{ $stats['files'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold uppercase text-slate-400">Full Backups</div>
            <div class="text-2xl font-black text-[#F4511E] mt-1">{{ $stats['full'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <div class="text-[11px] font-bold uppercase text-slate-400">Verified Intact</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $stats['verified'] }}</div>
        </div>
    </div>

    <!-- Backup History Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-black text-[#172B45]">Backup History</h2>
            <span class="text-xs text-slate-500">Stored securely outside public web root (<code>storage/app/backups</code>)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Backup Name / File</th>
                        <th class="p-3.5">Type</th>
                        <th class="p-3.5">Size</th>
                        <th class="p-3.5">Integrity &amp; Status</th>
                        <th class="p-3.5">Created</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($backups as $b)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3.5">
                                <div class="font-bold text-[#172B45]">{{ $b->backup_name }}</div>
                                <div class="text-[10px] font-mono text-slate-400">{{ basename((string) $b->file_path) }}</div>
                            </td>
                            <td class="p-3.5">
                                <span class="px-2 py-0.5 rounded bg-[#06345B]/10 text-[#06345B] font-bold uppercase text-[10px]">{{ $b->backup_type }}</span>
                            </td>
                            <td class="p-3.5 font-mono font-bold">{{ $b->formatted_size }}</td>
                            <td class="p-3.5">
                                @if($b->integrity_ok)
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[11px]">Verified Intact</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 font-bold text-[11px]" title="{{ $b->integrity_reason }}">Verification Failed</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-mono text-[11px] text-slate-500">{{ $b->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="p-3.5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <form method="POST" action="{{ route('admin.backup.verify', $b->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg border border-slate-200 text-[#06345B] font-bold hover:bg-slate-50 cursor-pointer">Verify</button>
                                    </form>
                                    @if($b->integrity_ok)
                                        <a href="{{ route('admin.backup.download', $b->id) }}" class="px-2.5 py-1 rounded-lg bg-[#06345B] text-white font-bold hover:bg-[#064A78]">Download</a>
                                    @endif
                                    @if(auth()->user()?->isDeveloper() && $b->integrity_ok)
                                        <form method="POST" action="{{ route('admin.backup.restore', $b->id) }}" onsubmit="return confirm('Restore will create a fresh pre-restore backup first, then overwrite current data. Continue?');">
                                            @csrf
                                            <input type="hidden" name="confirm_restore" value="1">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#F4511E] text-white font-bold hover:bg-[#d84315] cursor-pointer">Restore</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-400">No backups created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Restore History -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-200">
            <h2 class="text-sm font-black text-[#172B45]">Restore History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Backup Restored</th>
                        <th class="p-3.5">Type</th>
                        <th class="p-3.5">Pre-Restore Safety Backup</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5">Summary</th>
                        <th class="p-3.5">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($restoreLogs as $rl)
                        <tr>
                            <td class="p-3.5 font-bold">#{{ $rl->backup_id }} {{ $rl->backup?->backup_name }}</td>
                            <td class="p-3.5 uppercase font-bold">{{ $rl->restore_type }}</td>
                            <td class="p-3.5 font-mono">#{{ $rl->pre_restore_backup_id ?: '—' }}</td>
                            <td class="p-3.5">
                                <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] {{ $rl->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $rl->status }}</span>
                            </td>
                            <td class="p-3.5 text-slate-600">{{ $rl->summary ?: $rl->error_message }}</td>
                            <td class="p-3.5 font-mono text-[11px] text-slate-500">{{ $rl->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-slate-400">No restore operations recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
