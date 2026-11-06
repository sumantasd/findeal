@extends('layouts.portal')

@section('portal_title', 'Staff Notifications - FINDEAL')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Notifications & Operational Alerts')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">System Alerts & Notifications</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Application assignments, document upload alerts, and administrative updates.</p>
        </div>

        <div class="flex items-center gap-2">
            @if($unreadCount > 0)
                <form action="{{ route('employee.notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="check-check" class="w-3.5 h-3.5"></i> Mark All as Read
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2">
        <a href="{{ route('employee.notifications') }}"
           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !request('filter') ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            All Notifications
        </a>
        <a href="{{ route('employee.notifications', ['filter' => 'unread']) }}"
           class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ request('filter') === 'unread' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            <span>Unread</span>
            @if($unreadCount > 0)
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ request('filter') === 'unread' ? 'bg-rose-500 text-white' : 'bg-rose-100 text-rose-700' }}">
                    {{ $unreadCount }}
                </span>
            @endif
        </a>
    </div>

    <!-- Notification Feed Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $item)
                @php
                    $notif = $item->notification;
                    $isUnread = is_null($item->read_at);
                @endphp
                <div class="p-5 flex items-start justify-between gap-4 transition {{ $isUnread ? 'bg-sky-50/40' : 'hover:bg-slate-50/70' }}">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div class="w-9 h-9 rounded-2xl flex items-center justify-center shrink-0 {{ $isUnread ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20' : 'bg-slate-100 text-slate-500' }}">
                            <i data-lucide="{{ $notif?->type === 'alert' ? 'alert-circle' : 'bell' }}" class="w-4 h-4"></i>
                        </div>
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs font-extrabold text-slate-900">{{ $notif->title ?? 'Operational Update' }}</h3>
                                @if($isUnread)
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-rose-500 text-white">
                                        Unread
                                    </span>
                                @endif
                                <span class="text-[11px] text-slate-400">
                                    {{ $item->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $notif->message ?? 'No additional details.' }}
                            </p>
                        </div>
                    </div>

                    @if($isUnread)
                        <form action="{{ route('employee.notifications.read', $item->id) }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-emerald-600 transition" title="Mark Read">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="py-16 text-center text-slate-400">
                    <i data-lucide="bell-off" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                    <p class="text-xs font-bold text-slate-600">No notifications in your feed</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Operational case assignments and system alerts will arrive here.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

