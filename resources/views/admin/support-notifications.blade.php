@extends('layouts.portal')

@section('portal_title', 'System Notifications - FINDEAL Admin')
@section('page_title', 'System Notifications & Broadcast Log')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Administrative System Alerts</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time alerts, critical status updates, and system broadcasts.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-3">
        @forelse($notifications as $notif)
        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white font-black flex items-center justify-center shrink-0">
                <i data-lucide="bell" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
            <div>
                <span class="font-bold text-[#172B45] text-xs block">{{ $notif->description }}</span>
                <span class="text-[10px] text-slate-400 font-mono">{{ $notif->created_at->diffForHumans() }}</span>
            </div>
        </div>
        @empty
        <p class="text-slate-400 text-xs font-semibold text-center py-4">No recent system notifications.</p>
        @endforelse
    </div>
</div>
@endsection
