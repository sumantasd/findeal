@extends('layouts.portal')

@section('portal_title', 'System Notifications & Broadcasts - FINDEAL Admin')
@section('page_title', 'System Notifications & Audience Broadcasts')

@section('portal_content')
<div x-data="{ 
    broadcastModal: false,
    viewModal: false,
    currentNotification: {},
    openView(n) {
        this.currentNotification = n;
        this.viewModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Administrative System Alerts & Broadcasts</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Publish bulletins, partner notifications, policy updates, and critical system alerts across customer and partner portals.</p>
        </div>
        <button @click="broadcastModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="send" class="w-4 h-4 text-[#F4511E]"></i> Create Broadcast Alert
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

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.support.notifications') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search alert title or body..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="target_audience" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Audiences</option>
                    <option value="all_users" {{ request('target_audience') === 'all_users' ? 'selected' : '' }}>All Platform Users</option>
                    <option value="all_partners" {{ request('target_audience') === 'all_partners' ? 'selected' : '' }}>FINDEAL Partners Only</option>
                    <option value="all_customers" {{ request('target_audience') === 'all_customers' ? 'selected' : '' }}>Borrowers Only</option>
                    <option value="staff" {{ request('target_audience') === 'staff' ? 'selected' : '' }}>Internal Staff</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Broadcast Statuses</option>
                    <option value="Sent" {{ request('status') === 'Sent' ? 'selected' : '' }}>Sent / Published</option>
                    <option value="Scheduled" {{ request('status') === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                    <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'target_audience', 'status']))
                    <a href="{{ route('admin.support.notifications') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Notifications Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-extrabold uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6">Alert Subject</th>
                        <th class="py-4 px-4">Target Audience</th>
                        <th class="py-4 px-4">Channels</th>
                        <th class="py-4 px-4">Priority & Type</th>
                        <th class="py-4 px-4">Recipients</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($notifications as $n)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#06345B]/10 text-[#06345B] flex items-center justify-center shrink-0">
                                    <i data-lucide="bell" class="w-4 h-4 text-[#F4511E]"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-[#172B45] text-xs truncate">{{ $n->title }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono truncate">{{ $n->created_at?->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 font-bold text-slate-700 capitalize">
                            {{ str_replace('_', ' ', $n->target_audience) }}
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                @foreach($n->channels ?? ['in_app'] as $ch)
                                    <span class="px-2 py-0.5 rounded-md text-[9.5px] font-mono font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $ch }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $n->type }} • {{ $n->priority }}
                            </span>
                        </td>
                        <td class="py-4 px-4 font-mono font-bold text-[#064A78]">
                            {{ $n->recipients_count }} users
                        </td>
                        <td class="py-4 px-4">
                            @if($n->status === 'Sent')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Dispatched
                                </span>
                            @elseif($n->status === 'Scheduled')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">
                                    Scheduled
                                </span>
                            @elseif($n->status === 'Draft')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                    Draft
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-50 text-rose-700 border border-rose-200">
                                    Cancelled
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openView({{ json_encode($n) }})" class="p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition" title="View Message">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                </button>
                                @if(in_array($n->status, ['Draft', 'Scheduled']))
                                    <form action="{{ route('admin.support.notifications.cancel', $n->id) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this notification?');">
                                        @csrf
                                        <button type="submit" class="p-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 transition" title="Cancel Notification">
                                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-slate-400 font-semibold">No system broadcasts found matching criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($notifications->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>

    <!-- VIEW NOTIFICATION MODAL -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-black text-[#172B45]" x-text="currentNotification.title"></h3>
                    <p class="text-xs text-slate-400 font-mono" x-text="'Audience: ' + (currentNotification.target_audience || 'All')"></p>
                </div>
                <button @click="viewModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs font-medium text-slate-700 leading-relaxed whitespace-pre-wrap" x-text="currentNotification.message">
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">In-App Delivery</span>
                    <span class="font-bold text-slate-700" x-text="currentNotification.in_app_delivery_status || 'N/A'"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">SMS Gateway Status</span>
                    <span class="font-bold text-slate-700" x-text="currentNotification.sms_delivery_status || 'not_requested'"></span>
                </div>
            </div>

            <div class="flex justify-end pt-2 border-t border-slate-100">
                <button type="button" @click="viewModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Close</button>
            </div>
        </div>
    </div>

    <!-- CREATE BROADCAST MODAL -->
    <div x-show="broadcastModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="broadcastModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="send" class="w-5 h-5 text-[#F4511E]"></i> Compose Broadcast Notification
                </h3>
                <button @click="broadcastModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.support.notifications.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Notification Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Scheduled Maintenance & Bank Gateway Cutoff" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Audience *</label>
                        <select name="target_audience" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="all_users">All Users</option>
                            <option value="all_partners">FINDEAL Partners</option>
                            <option value="all_customers">Borrowers</option>
                            <option value="staff">Internal Staff</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Category Type</label>
                        <select name="type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="info">Information</option>
                            <option value="alert">Alert / Critical</option>
                            <option value="success">Success</option>
                            <option value="warning">Warning</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Priority</label>
                        <select name="priority" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="normal">Normal</option>
                            <option value="low">Low</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Delivery Channels</label>
                    <div class="flex items-center gap-4 py-1">
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="channels[]" value="in_app" checked class="rounded border-slate-300 text-[#06345B] focus:ring-[#06345B]">
                            <span>In-App Banner / Feed</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="channels[]" value="sms" class="rounded border-slate-300 text-[#06345B] focus:ring-[#06345B]">
                            <span>SMS Alert (Simulated)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
                            <input type="checkbox" name="channels[]" value="email" class="rounded border-slate-300 text-[#06345B] focus:ring-[#06345B]">
                            <span>Transactional Email</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Broadcast Message Body *</label>
                    <textarea name="message" required rows="4" placeholder="Enter broadcast body..." class="w-full px-3.5 py-2 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-600">
                        <input type="checkbox" name="is_draft" value="1" class="rounded border-slate-300 text-slate-600">
                        <span>Save as Draft only</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="broadcastModal = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d44315] text-white font-extrabold shadow-sm transition">Dispatch Broadcast</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
