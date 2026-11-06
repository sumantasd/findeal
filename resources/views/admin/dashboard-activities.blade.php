@extends('layouts.portal')

@section('portal_title', 'Recent Activities & Audit Trail - FINDEAL Admin')
@section('page_title', 'Recent System Activities')

@section('portal_content')
<div class="space-y-6" x-data="{
    activeModal: null,
    formatProperties(props) {
        if (!props) return 'No extra metadata payload recorded.';
        try {
            return JSON.stringify(props, null, 2);
        } catch(e) {
            return String(props);
        }
    }
}">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Audit & Compliance</span>
                <span class="text-xs text-slate-400 font-semibold">• Live Stream</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Recent System Activities</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Immutable audit trail of administrative, operational and user events across the FINDEAL ecosystem.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Overview
            </a>
            <a href="{{ route('admin.dashboard.activities') }}" class="px-3.5 py-2 rounded-xl bg-[#06345B] hover:bg-[#084273] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh Log
            </a>
        </div>
    </div>

    <!-- Quick Audit Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Total Recorded Events</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($totalActivities) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">All Time</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Events Today</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#06345B]">{{ number_format($todayActivities) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-600">Live</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">System Actors</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#172B45]">{{ number_format($uniqueActorsCount) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-600">Active</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 block uppercase tracking-wider">Monitored Actions</span>
            <div class="flex items-baseline justify-between mt-1.5">
                <span class="text-2xl font-black text-[#F4511E]">{{ number_format($distinctActions->count()) }}</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-orange-50 text-[#F4511E]">Distinct</span>
            </div>
        </div>
    </div>

    <!-- Filter Control Panel -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.dashboard.activities') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <!-- Search -->
                <div class="lg:col-span-2 relative">
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Search Keywords</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search description, action, IP, actor..."
                               class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] focus:ring-1 focus:ring-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                    </div>
                </div>

                <!-- Action Type -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Action Type</label>
                    <select name="action" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All Action Types</option>
                        @foreach($distinctActions as $actName)
                            <option value="{{ $actName }}" {{ $selectedAction === $actName ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $actName)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Module / Scope -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Domain / Scope</label>
                    <select name="module" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All Domains</option>
                        @foreach($distinctModules as $modKey => $modLabel)
                            <option value="{{ $modKey }}" {{ $selectedModule === $modKey ? 'selected' : '' }}>{{ $modLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Actor / User -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Actor / User</label>
                    <select name="user_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
                        <option value="">All Actors</option>
                        @foreach($actors as $actor)
                            <option value="{{ $actor->id }}" {{ $selectedActor == $actor->id ? 'selected' : '' }}>{{ $actor->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Date Range & Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-3 border-t border-slate-100">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <span class="text-[11px] font-bold text-slate-500 whitespace-nowrap">Date Filter:</span>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                    <span class="text-xs text-slate-400 font-bold">to</span>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-700 focus:outline-none focus:border-[#F4511E]">
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    @if($searchQuery || $selectedAction || $selectedModule || $selectedActor || $dateFrom || $dateTo)
                        <a href="{{ route('admin.dashboard.activities') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i> Filter Activities
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Activities Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-[#172B45] tracking-tight">System Events Stream</h2>
                <p class="text-[11px] text-slate-500 font-medium">Showing {{ $activities->firstItem() ?? 0 }} to {{ $activities->lastItem() ?? 0 }} of {{ $activities->total() }} activity logs</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Page {{ $activities->currentPage() }} of {{ $activities->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-600">
                        <th class="py-3 px-4">Timestamp</th>
                        <th class="py-3 px-4">Actor</th>
                        <th class="py-3 px-4">Action Type</th>
                        <th class="py-3 px-4">Target Entity</th>
                        <th class="py-3 px-4">Event Description</th>
                        <th class="py-3 px-4">IP Address</th>
                        <th class="py-3 px-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($activities as $act)
                    @php
                        $actionLower = strtolower($act->action);
                        $badgeBg = 'bg-slate-100 text-slate-700 border-slate-200';
                        if (str_contains($actionLower, 'create') || str_contains($actionLower, 'convert')) {
                            $badgeBg = 'bg-emerald-50 text-emerald-700 border-emerald-200/60';
                        } elseif (str_contains($actionLower, 'update') || str_contains($actionLower, 'edit')) {
                            $badgeBg = 'bg-amber-50 text-amber-700 border-amber-200/60';
                        } elseif (str_contains($actionLower, 'delete') || str_contains($actionLower, 'reject')) {
                            $badgeBg = 'bg-rose-50 text-rose-700 border-rose-200/60';
                        } elseif (str_contains($actionLower, 'notification') || str_contains($actionLower, 'broadcast')) {
                            $badgeBg = 'bg-purple-50 text-purple-700 border-purple-200/60';
                        } elseif (str_contains($actionLower, 'application')) {
                            $badgeBg = 'bg-sky-50 text-sky-700 border-sky-200/60';
                        }

                        $entityLabel = 'System Operation';
                        if ($act->entity_type) {
                            $entityParts = explode('\\', $act->entity_type);
                            $entityLabel = end($entityParts) . ($act->entity_id ? ' #' . $act->entity_id : '');
                        }
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition">
                        <!-- Timestamp -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-[#172B45] block">{{ $act->created_at->format('M d, Y') }}</span>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $act->created_at->format('h:i:s A') }} ({{ $act->created_at->diffForHumans() }})</span>
                        </td>

                        <!-- Actor -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-[#06345B] text-white flex items-center justify-center font-black text-[10px]">
                                    {{ strtoupper(substr($act->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <span class="font-bold text-[#172B45] block text-xs">{{ $act->user->name ?? 'System Automated' }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $act->user->email ?? 'internal@findeal.in' }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Action Type Badge -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold border {{ $badgeBg }}">
                                {{ ucwords(str_replace('_', ' ', $act->action)) }}
                            </span>
                        </td>

                        <!-- Target Entity -->
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded text-[11px] font-mono">
                                {{ $entityLabel }}
                            </span>
                        </td>

                        <!-- Description -->
                        <td class="py-3.5 px-4 max-w-xs md:max-w-md truncate" title="{{ $act->description }}">
                            <span class="text-slate-700 font-medium">{{ $act->description }}</span>
                        </td>

                        <!-- IP Address -->
                        <td class="py-3.5 px-4 whitespace-nowrap font-mono text-[11px] text-slate-500">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">
                                {{ $act->ip_address ?: '127.0.0.1' }}
                            </span>
                        </td>

                        <!-- Inspect Button -->
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <button type="button" 
                                    @click="activeModal = {{ json_encode([
                                        'id' => $act->id,
                                        'action' => $act->action,
                                        'description' => $act->description,
                                        'user_name' => $act->user->name ?? 'System Automated',
                                        'user_email' => $act->user->email ?? 'internal@findeal.in',
                                        'entity_type' => $act->entity_type ?: 'System Operation',
                                        'entity_id' => $act->entity_id ?: 'N/A',
                                        'ip_address' => $act->ip_address ?: '127.0.0.1',
                                        'user_agent' => $act->user_agent ?: 'Standard HTTP Client',
                                        'created_at' => $act->created_at->format('M d, Y h:i:s A'),
                                        'created_relative' => $act->created_at->diffForHumans(),
                                        'properties' => $act->properties ? (is_string($act->properties) ? json_decode($act->properties, true) : $act->properties) : null,
                                    ]) }}"
                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#06345B] hover:text-white text-[#06345B] text-xs font-bold transition flex items-center gap-1 ml-auto">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> Inspect
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-4 text-center">
                            <div class="max-w-xs mx-auto text-center space-y-2">
                                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                                    <i data-lucide="inbox" class="w-6 h-6"></i>
                                </div>
                                <h3 class="font-extrabold text-sm text-[#172B45]">No Activity Records Found</h3>
                                <p class="text-xs text-slate-500">There are no system activity logs matching your selected filters or search keyword.</p>
                                <a href="{{ route('admin.dashboard.activities') }}" class="inline-block px-3.5 py-1.5 rounded-lg bg-[#06345B] text-white text-xs font-bold">
                                    Reset Filters
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $activities->links() }}
        </div>
        @endif
    </div>

    <!-- Activity Details Alpine Modal -->
    <div x-cloak x-show="activeModal !== null" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden"
             @click.away="activeModal = null"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded bg-[#F4511E] text-white text-[10px] font-black uppercase tracking-wider">Log #<span x-text="activeModal?.id"></span></span>
                    <h3 class="font-bold text-sm tracking-tight" x-text="'Activity: ' + (activeModal?.action || '')"></h3>
                </div>
                <button type="button" @click="activeModal = null" class="text-slate-400 hover:text-white transition p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-xs text-slate-700">
                <!-- Description Banner -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Event Narrative</span>
                    <p class="text-xs font-semibold text-[#172B45] leading-relaxed" x-text="activeModal?.description"></p>
                </div>

                <!-- 2-col Metadata Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-100 space-y-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Actor Information</span>
                        <div>
                            <span class="font-extrabold text-[#172B45] block" x-text="activeModal?.user_name"></span>
                            <span class="text-slate-500 font-medium" x-text="activeModal?.user_email"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-100 space-y-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Timestamp</span>
                        <div>
                            <span class="font-extrabold text-[#172B45] block" x-text="activeModal?.created_at"></span>
                            <span class="text-slate-500 font-medium" x-text="activeModal?.created_relative"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-100 space-y-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Target Entity</span>
                        <div>
                            <span class="font-extrabold text-[#172B45] block font-mono" x-text="activeModal?.entity_type"></span>
                            <span class="text-slate-500 font-medium" x-text="'Entity ID: ' + activeModal?.entity_id"></span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-100 space-y-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Network Origin</span>
                        <div>
                            <span class="font-extrabold text-[#172B45] block font-mono" x-text="activeModal?.ip_address"></span>
                            <span class="text-slate-500 font-mono text-[10px] truncate block" x-text="activeModal?.user_agent"></span>
                        </div>
                    </div>
                </div>

                <!-- Properties JSON Payload -->
                <div class="space-y-1.5">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Extended Metadata Payload (JSON)</span>
                    <pre class="p-3.5 bg-[#0B0F19] text-emerald-400 rounded-xl text-[11px] font-mono overflow-x-auto max-h-48 border border-slate-800"
                         x-text="formatProperties(activeModal?.properties)"></pre>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                <span class="text-[11px] text-slate-400 font-medium">Record is tamper-evident & permanently preserved.</span>
                <button type="button" @click="activeModal = null" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition">
                    Close Details
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
