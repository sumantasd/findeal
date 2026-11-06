@extends('layouts.portal')

@section('portal_title', 'DSA Partner Notifications - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Partner Notifications</h1>
                @if(($unreadCount ?? 0) > 0)
                    <span class="px-2.5 py-0.5 rounded-full bg-[#F4511E] text-white text-xs font-black">
                        {{ $unreadCount }} Unread
                    </span>
                @endif
            </div>
            <p class="text-slate-500 text-sm">Real-time alerts regarding application updates, document verifications, queries, and payouts.</p>
        </div>

        @if(($unreadCount ?? 0) > 0)
            <form action="{{ route('partner.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Notifications Feed -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $item)
                @php
                    $isUnread = empty($item->read_at);
                    $notif = $item->notification ?? $item->systemNotification;
                @endphp
                <div class="py-4 flex items-start gap-4 text-xs transition {{ $isUnread ? 'bg-sky-50/40 -mx-6 px-6 rounded-2xl' : '' }}">
                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-bold shrink-0 {{ $isUnread ? 'bg-[#06345B] text-white shadow-xs' : 'bg-slate-100 text-slate-600' }}">
                        <i data-lucide="{{ $isUnread ? 'bell-ring' : 'bell' }}" class="w-4 h-4"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <span class="font-extrabold text-slate-900 text-sm block">
                                {{ $notif->title ?? 'Platform Notification' }}
                            </span>
                            @if($isUnread)
                                <span class="w-2.5 h-2.5 rounded-full bg-[#F4511E] shrink-0 mt-1" title="Unread"></span>
                            @endif
                        </div>
                        <p class="text-slate-600 mt-1 leading-relaxed">
                            {{ $notif->message ?? $notif->body ?? 'Your partner portal activity status has been updated.' }}
                        </p>
                        <div class="flex items-center gap-4 mt-2 text-[10px] text-slate-400 font-mono">
                            <span>{{ $item->created_at->format('d M Y, h:i A') }} ({{ $item->created_at->diffForHumans() }})</span>
                            @if($notif?->channel)
                                <span class="capitalize px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-sans font-bold">Via {{ $notif->channel }}</span>
                            @endif
                        </div>
                    </div>
                    @if($isUnread)
                        <div class="shrink-0 self-center">
                            <form action="{{ route('partner.notifications.read', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-[11px] shadow-2xs transition">
                                    Mark Read
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-12 text-center text-slate-400">
                    <i data-lucide="bell-off" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                    <p class="text-sm font-bold">No notifications right now.</p>
                    <p class="text-xs text-slate-400 mt-1">You will receive notifications when loan application statuses change or payouts are processed.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
