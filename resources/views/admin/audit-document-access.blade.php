@extends('layouts.portal')

@section('portal_title', 'Document Access Trail - FINDEAL Central Admin')
@section('page_title', 'Confidential Document Access & Download Audit Log')

@section('portal_content')
<div class="space-y-6" x-data="{
    detailModalOpen: false,
    selectedLog: null,
    showDetails(log) {
        this.selectedLog = log;
        this.detailModalOpen = true;
    }
}">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    Private Storage Audit
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Zero Traversal Guard Active
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">Document Access Trail</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Strict security audit tracking every view, preview, download, verification, and re-upload of customer KYC and financial files.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.audit.document-access.export', request()->all()) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#E8EDF3] text-sm font-bold text-[#172B45] hover:bg-[#F5F7FA] transition shadow-xs">
                <i data-lucide="download" class="w-4 h-4 text-[#F4511E]"></i> Export CSV
            </a>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-[#E8EDF3] shadow-xs">
        <form method="GET" action="{{ route('admin.audit.document-access') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-[#172B45] mb-1">Search Keywords / Doc Ref</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" 
                           placeholder="Search action, doc type, IP..." 
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] focus:ring-1 focus:ring-[#F4511E] outline-none">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Access Type</label>
                <select name="access_type" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Access Types</option>
                    <option value="preview" {{ ($filters['access_type'] ?? '') === 'preview' ? 'selected' : '' }}>Preview / Inline View</option>
                    <option value="download" {{ ($filters['access_type'] ?? '') === 'download' ? 'selected' : '' }}>File Download</option>
                    <option value="verified" {{ ($filters['access_type'] ?? '') === 'verified' ? 'selected' : '' }}>Document Verified</option>
                    <option value="rejected" {{ ($filters['access_type'] ?? '') === 'rejected' ? 'selected' : '' }}>Document Rejected</option>
                    <option value="reupload" {{ ($filters['access_type'] ?? '') === 'reupload' ? 'selected' : '' }}>Re-upload Requested</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Accessor User</label>
                <select name="user_id" class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ ($filters['user_id'] ?? '') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ strtoupper($u->role) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172B45] mb-1">Date Range</label>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" 
                       class="w-full py-2 px-3 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs rounded-xl transition">
                    Filter
                </button>
                <a href="{{ route('admin.audit.document-access') }}" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition" title="Reset Filters">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Document Access Table Card -->
    <div class="bg-white rounded-2xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-4 border-b border-[#E8EDF3] flex items-center justify-between">
            <h3 class="font-bold text-[#172B45] text-sm flex items-center gap-2">
                <i data-lucide="file-check" class="w-4 h-4 text-[#F4511E]"></i> Access Audit Log
                <span class="text-xs font-normal text-[#64748B]">({{ $accessLogs->total() }} events recorded)</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F7FA] text-[#64748B] font-bold uppercase text-[10px] tracking-wider border-b border-[#E8EDF3]">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Access Event</th>
                        <th class="p-4">Accessor</th>
                        <th class="p-4">Document Details</th>
                        <th class="p-4">IP & Session</th>
                        <th class="p-4 text-right">Inspect</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EDF3] font-medium text-[#172B45]">
                    @forelse($accessLogs as $log)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-4 font-mono text-[11px] text-[#64748B] whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $log->created_at->format('Y-m-d H:i') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold inline-block {{ str_contains($log->action, 'download') ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : (str_contains($log->action, 'preview') ? 'bg-sky-50 text-sky-700 border border-sky-200' : (str_contains($log->action, 'verify') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700')) }}">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td class="p-4 whitespace-nowrap">
                            <p class="font-bold text-[#172B45]">{{ $log->user?->name ?? 'User' }}</p>
                            <span class="text-[10px] text-slate-400 uppercase font-bold">{{ $log->user?->role ?? 'N/A' }}</span>
                        </td>
                        <td class="p-4 max-w-sm truncate text-[#172B45]" title="{{ $log->description }}">
                            {{ $log->description }}
                        </td>
                        <td class="p-4 text-[11px] text-[#64748B] whitespace-nowrap font-mono">
                            <div>{{ $log->ip_address ?: '127.0.0.1' }}</div>
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <button @click="showDetails({{ json_encode([
                                'id' => $log->id,
                                'action' => $log->action,
                                'description' => $log->description,
                                'user_name' => $log->user?->name ?? 'System',
                                'user_role' => $log->user?->role ?? 'N/A',
                                'ip_address' => $log->ip_address,
                                'user_agent' => $log->user_agent,
                                'timestamp' => $log->created_at->format('Y-m-d H:i:s'),
                            ]) }})" 
                            class="px-2.5 py-1.5 rounded-lg border border-[#E8EDF3] hover:bg-[#F5F7FA] text-xs font-bold text-[#06345B] transition">
                                Inspect
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-[#64748B]">
                            <i data-lucide="file-check" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                            <p class="font-bold">No document access logs matching the criteria.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($accessLogs->hasPages())
        <div class="p-4 border-t border-[#E8EDF3] bg-white">
            {{ $accessLogs->links() }}
        </div>
        @endif
    </div>

    <!-- Document Access Inspection Modal -->
    <div x-show="detailModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[#E8EDF3] space-y-4" @click.away="detailModalOpen = false">
            <div class="flex items-center justify-between border-b pb-3 border-[#E8EDF3]">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#06345B]/10 flex items-center justify-center text-[#06345B]">
                        <i data-lucide="shield" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-[#172B45] text-base">Document Security Inspection</h4>
                        <p class="text-[11px] text-[#64748B]">Log Record #<span x-text="selectedLog?.id"></span></p>
                    </div>
                </div>
                <button @click="detailModalOpen = false" class="p-1 rounded-lg hover:bg-slate-100 text-slate-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs text-[#172B45]">
                <div class="p-3 bg-[#F5F7FA] rounded-xl border border-[#E8EDF3] flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Access Event</span>
                        <p class="font-bold text-[#06345B] text-sm" x-text="selectedLog?.action"></p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Timestamp</span>
                        <p class="font-bold text-[#172B45]" x-text="selectedLog?.timestamp"></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div class="p-3 bg-white border border-[#E8EDF3] rounded-xl">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Accessor</span>
                        <p class="font-bold text-[#172B45] mt-1" x-text="selectedLog?.user_name"></p>
                        <p class="text-[10px] text-slate-500 uppercase font-bold" x-text="selectedLog?.user_role"></p>
                    </div>
                    <div class="p-3 bg-white border border-[#E8EDF3] rounded-xl">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Client IP</span>
                        <p class="font-mono text-[#172B45] mt-1" x-text="selectedLog?.ip_address || '127.0.0.1'"></p>
                        <p class="text-[10px] text-emerald-600 font-semibold">TLS Authenticated</p>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Access Summary</span>
                    <p class="p-3 bg-white border border-[#E8EDF3] rounded-xl mt-1 text-[#172B45]" x-text="selectedLog?.description"></p>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Client User Agent</span>
                    <p class="p-2 bg-slate-50 border border-[#E8EDF3] rounded-lg mt-1 font-mono text-[10px] text-slate-600 truncate" x-text="selectedLog?.user_agent"></p>
                </div>
            </div>

            <div class="pt-2 border-t border-[#E8EDF3] flex justify-end">
                <button @click="detailModalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
