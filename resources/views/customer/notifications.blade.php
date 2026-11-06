@extends('layouts.portal')

@section('portal_title', 'Notifications — FINDEAL Customer Portal')
@section('page_title', 'Customer Notifications')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Notifications & Alerts</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Updates on your loan files, milestone verifications, and compliance reminders.</p>
        </div>

        @if($notifications->isNotEmpty())
            <form action="{{ route('customer.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2">
        <a href="{{ route('customer.notifications', ['filter' => 'all']) }}" 
           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $filter === 'all' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            All Notifications
        </a>
        <a href="{{ route('customer.notifications', ['filter' => 'unread']) }}" 
           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $filter === 'unread' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Unread
        </a>
        <a href="{{ route('customer.notifications', ['filter' => 'read']) }}" 
           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $filter === 'read' ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            Read History
        </a>
    </div>

    <!-- Notification Cards List -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-4">
        
        @if($notifications->isEmpty())
            <div class="py-16 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="bell-off" class="w-7 h-7"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-700">No notifications found</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">You're all caught up! New application milestones and alerts will appear here.</p>
            </div>
        @else

            <div class="divide-y divide-slate-100">
                @foreach($notifications as $notif)
                    @php
                        $isRead = in_array($notif->id, $readNotificationIds);
                    @endphp
                    <div class="py-4 sm:p-4 rounded-2xl transition flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ !$isRead ? 'bg-blue-50/40 border border-blue-100 sm:my-1' : 'hover:bg-slate-50' }}">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ !$isRead ? 'bg-[#06345B] text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                                <i data-lucide="{{ $notif->type === 'alert' ? 'alert-circle' : ($notif->type === 'reminder' ? 'clock' : 'bell') }}" class="w-5 h-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="text-xs sm:text-sm font-black text-[#172B45]">{{ $notif->title }}</h4>
                                    @if(!$isRead)
                                        <span class="px-2 py-0.5 rounded-full bg-[#F4511E] text-white text-[9px] font-black uppercase tracking-wider">
                                            New
                                        </span>
                                    @endif
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                        {{ $notif->priority ?? 'Normal' }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $notif->message }}</p>
                                <span class="text-[10.5px] text-slate-400 font-medium block mt-1.5">
                                    {{ $notif->created_at->diffForHumans() }} ({{ $notif->created_at->format('d M, Y h:i A') }})
                                </span>
                            </div>
                        </div>

                        <!-- Mark Read Button -->
                        @if(!$isRead)
                            <div class="self-end sm:self-auto shrink-0">
                                <form action="{{ route('customer.notifications.read', $notif->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs">
                                        <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Mark Read
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>

        @endif

    </div>

</div>
@endsection

