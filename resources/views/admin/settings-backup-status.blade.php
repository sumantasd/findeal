@extends('layouts.portal')

@section('portal_title', 'Backup Diagnostics - FINDEAL Central Admin')
@section('page_title', 'Database Snapshots, Storage Health & Backup Diagnostics')

@section('portal_content')
<div class="space-y-6" x-data="{ createModalOpen: false, restoreWarningOpen: false, selectedBackup: null }">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    Disaster Recovery & Redundancy
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> DB Storage Active
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Backup Diagnostics & Snapshots</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Real-time database integrity monitoring, automated snapshot verification, disk storage metrics, and manual backup generator.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModalOpen = true" 
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition shadow-xs">
                <i data-lucide="database-backup" class="w-4 h-4 text-[#F4511E]"></i> Generate Backup Snapshot
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Diagnostic KPI Meters -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Database Status</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <i data-lucide="database" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-xl font-black text-emerald-600 mt-2">{{ $database['status'] }}</p>
            <p class="text-xs text-[#64748B] mt-1 font-medium">{{ $database['table_count'] }} Tables &bull; {{ number_format($database['total_records']) }} Core Records</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Storage Disk Usage</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                    <i data-lucide="hard-drive" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-xl font-black text-[#172B45] mt-2">{{ $disk['usage_pct'] }}% <span class="text-xs font-normal text-slate-400">Used</span></p>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-[#06345B] h-1.5 rounded-full" style="width: {{ min(100, $disk['usage_pct']) }}%"></div>
            </div>
            <p class="text-[11px] text-[#64748B] mt-1 font-medium">{{ $disk['free_space'] }} Available</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Latest Backup</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-lg font-black text-[#172B45] mt-2">
                {{ $lastBackup ? $lastBackup->created_at->format('d M, H:i') : 'No Backups' }}
            </p>
            <p class="text-xs text-[#64748B] mt-1 font-medium">
                {{ $lastBackup ? $lastBackup->formatted_size : 'Awaiting initialization' }}
            </p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#64748B] uppercase tracking-wider">Directory Permissions</span>
                <div class="w-8 h-8 rounded-lg {{ $environment['backup_dir_writable'] ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center">
                    <i data-lucide="{{ $environment['backup_dir_writable'] ? 'check-circle' : 'alert-circle' }}" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="text-lg font-black {{ $environment['backup_dir_writable'] ? 'text-[#172B45]' : 'text-rose-600' }} mt-2">
                {{ $environment['backup_dir_writable'] ? 'Writable (0755)' : 'Read-Only Warning' }}
            </p>
            <p class="text-xs text-[#64748B] mt-1 font-mono truncate" title="{{ $environment['backup_dir'] }}">storage/app/backups</p>
        </div>
    </div>

    <!-- Backups Table Card -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E8EDF3] flex items-center justify-between">
            <h3 class="font-bold text-[#172B45] text-sm flex items-center gap-2">
                <i data-lucide="archive" class="w-4 h-4 text-[#F4511E]"></i> Available System Backups
                <span class="text-xs font-normal text-[#64748B]">({{ count($backups) }} snapshots registered)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F7FA] text-[#64748B] font-bold uppercase text-[10px] tracking-wider border-b border-[#E8EDF3]">
                    <tr>
                        <th class="p-4">Snapshot Name</th>
                        <th class="p-4">Type</th>
                        <th class="p-4">File Size</th>
                        <th class="p-4">Disk Integrity</th>
                        <th class="p-4">Created Date</th>
                        <th class="p-4">Generated By</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3] font-medium text-[#172B45]">
                    @forelse($backups as $b)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $b->backup_name }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ basename($b->file_path) }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] uppercase font-bold bg-[#06345B]/10 text-[#06345B]">
                                {{ $b->backup_type }}
                            </span>
                        </td>
                        <td class="p-4 whitespace-nowrap font-mono font-bold text-[#172B45]">
                            {{ $b->formatted_size }}
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            @if($b->file_exists_on_disk && $b->is_readable)
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center gap-1">
                                    <i data-lucide="check" class="w-3 h-3"></i> Verified Intact
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 inline-flex items-center gap-1">
                                    <i data-lucide="alert-triangle" class="w-3 h-3"></i> Missing on Disk
                                </span>
                            @endif
                        </td>
                        <td class="p-4 font-mono text-[11px] text-[#64748B] whitespace-nowrap">
                            {{ $b->created_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            {{ $b->creator?->name ?? 'System Automated' }}
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-2">
                                @if($b->file_exists_on_disk)
                                    <a href="{{ route('admin.settings.backup.download', $b->id) }}" 
                                       class="px-2.5 py-1.5 rounded-lg border border-[#E8EDF3] hover:bg-[#F5F7FA] text-xs font-bold text-[#06345B] transition flex items-center gap-1">
                                        <i data-lucide="download" class="w-3.5 h-3.5 text-[#F4511E]"></i> Download
                                    </a>
                                @endif
                                <button @click="selectedBackup = {{ json_encode($b) }}; restoreWarningOpen = true;" 
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-600 transition">
                                    Restore Protocol
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-[#64748B]">
                            <i data-lucide="archive" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No manual or scheduled backups recorded yet.</p>
                            <p class="text-xs text-slate-400 mt-1">Click "Generate Backup Snapshot" above to create your first verified snapshot.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Database Table Distribution Breakdown -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs p-6 space-y-4">
        <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
            <div>
                <h3 class="text-base font-extrabold text-[#172B45]">Core Database Table Statistics</h3>
                <p class="text-xs text-[#64748B]">Transactional volume and row counts across primary FINDEAL business models.</p>
            </div>
            <span class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold text-xs rounded-lg font-mono">
                {{ $database['database'] }} ({{ $database['driver'] }})
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
            @foreach($database['table_breakdowns'] as $tableName => $rowCount)
                <div class="p-3 bg-slate-50 rounded-xl border border-[#E8EDF3]">
                    <span class="text-[10px] uppercase font-bold text-[#64748B] block truncate" title="{{ $tableName }}">{{ $tableName }}</span>
                    <span class="text-base font-black text-[#172B45] mt-1 block">{{ number_format($rowCount) }} <span class="text-[10px] font-normal text-slate-400">rows</span></span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ROOT Restore Governance Notice -->
    <div class="bg-[#06345B]/5 border border-[#06345B]/20 rounded-2xl p-5 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="shield-alert" class="w-5 h-5 text-[#F4511E]"></i>
        </div>
        <div class="space-y-1 text-xs text-[#172B45]">
            <h4 class="font-black text-[#06345B] text-sm">Disaster Recovery & Restore Governance</h4>
            <p class="text-[#64748B]">
                In accordance with enterprise compliance guidelines, automated or unconfirmed database restores are strictly prohibited. Database restoration requires explicit ROOT (Super Admin) credentials, a mandatory pre-restore verification snapshot, and cold-standby maintenance isolation.
            </p>
        </div>
    </div>

    <!-- Create Backup Modal -->
    <div x-show="createModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[#E8EDF3] space-y-4" @click.away="createModalOpen = false">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                        <i data-lucide="database-backup" class="w-4 h-4 text-[#F4511E]"></i>
                    </div>
                    <h4 class="font-extrabold text-[#172B45] text-base">Generate Database Backup</h4>
                </div>
                <button @click="createModalOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('admin.settings.backup.create') }}" method="POST" class="space-y-4">
                @csrf
                <p class="text-xs text-[#64748B]">
                    This will extract all 26 core business tables into an integrity-verified JSON backup file stored on secure storage disk.
                </p>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Backup Scope</label>
                    <select name="backup_type" class="w-full px-3 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                        <option value="database">Full Database Schema & Records (JSON)</option>
                        <option value="system">Full System Configuration Snapshot</option>
                    </select>
                </div>

                <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-[11px] text-emerald-800 font-medium">
                    ✓ Non-locking read operations will not disrupt live platform users.
                </div>

                <div class="pt-3 border-t border-[#E8EDF3] flex justify-end gap-2">
                    <button type="button" @click="createModalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-[#06345B] hover:bg-[#064A78] text-white font-bold rounded-xl text-xs transition flex items-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4 text-[#F4511E]"></i> Confirm & Execute Backup
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Restore Warning Modal -->
    <div x-show="restoreWarningOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[#E8EDF3] space-y-4" @click.away="restoreWarningOpen = false">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-600">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                    <h4 class="font-extrabold text-[#172B45] text-base">Restoration Security Protocol</h4>
                </div>
                <button @click="restoreWarningOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs text-[#172B45]">
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-900">
                    <span class="font-bold block mb-1">Destructive Action Warning</span>
                    Restoring a database snapshot completely replaces existing table records. In local development and production alike, live UI restore is disabled to prevent accidental database destruction.
                </div>

                <div class="p-3 bg-slate-50 border border-[#E8EDF3] rounded-xl space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400">Selected Snapshot Metadata</span>
                    <p class="font-bold text-[#172B45]" x-text="selectedBackup?.backup_name"></p>
                    <p class="text-[11px] text-slate-500 font-mono" x-text="'Path: ' + selectedBackup?.file_path"></p>
                    <p class="text-[11px] text-slate-500 font-mono" x-text="'Size: ' + selectedBackup?.formatted_size"></p>
                </div>

                <div class="space-y-1 text-[#64748B]">
                    <span class="font-bold text-[#172B45] block">Manual Server Restoration Steps:</span>
                    <ol class="list-decimal list-inside space-y-1 pl-1">
                        <li>Log in to the server terminal with root privileges.</li>
                        <li>Place platform into maintenance mode (<code class="font-mono text-[#06345B]">php artisan down</code>).</li>
                        <li>Verify checksum of the snapshot file.</li>
                        <li>Import snapshot data into MySQL.</li>
                        <li>Run migration verification and clear cache.</li>
                    </ol>
                </div>
            </div>

            <div class="pt-2 border-t border-[#E8EDF3] flex justify-end">
                <button @click="restoreWarningOpen = false" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white font-bold rounded-xl text-xs transition">
                    Acknowledge & Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
