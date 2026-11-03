@extends('layouts.portal')

@section('portal_title', 'System Notifications - FINDEAL Admin')
@section('page_title', 'System Notifications & Broadcast Log')

@section('portal_content')
<div x-data="{ broadcastModal: false }" class="space-y-6">

    <!-- Header Actions Bar -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Administrative System Alerts & Broadcasts</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time alerts, critical status updates, partner bulletins, and system broadcasts.</p>
        </div>
        <button @click="broadcastModal = true" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold shadow-xs transition">
            <i data-lucide="send" class="w-4 h-4 text-[#F4511E]"></i> Dispatch Broadcast
        </button>
    </div>

    <!-- Notifications Feed Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden p-6 space-y-3">
        <h3 class="text-sm font-extrabold text-[#172B45] mb-2 flex items-center gap-2">
            <i data-lucide="radio" class="w-4 h-4 text-[#F4511E]"></i> Activity & Alert Log Feed
        </h3>

        @forelse($notifications as $notif)
            <div class="p-4 bg-slate-50/80 hover:bg-slate-50 rounded-2xl border border-slate-200/80 flex items-start gap-4 transition">
                <div class="w-10 h-10 rounded-xl bg-[#06345B] text-white font-black flex items-center justify-center shrink-0 shadow-xs">
                    <i data-lucide="bell" class="w-5 h-5 text-[#F4511E]"></i>
                </div>
                <div class="min-w-0 flex-grow">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-extrabold text-[#172B45] text-xs">{{ $notif->action ?? 'Notification' }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $notif->created_at?->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-slate-600 font-medium mt-1 leading-relaxed">{{ $notif->description }}</p>
                    @if($notif->user)
                        <span class="text-[10px] text-slate-400 font-medium mt-1 block">Triggered by: {{ $notif->user?->name ?? 'System' }}</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-12 text-center text-slate-400 text-xs font-semibold">
                No recent system notifications.
            </div>
        @endforelse
    </div>

    <!-- BROADCAST DISPATCH MODAL -->
    <div x-show="broadcastModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="broadcastModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="send" class="w-5 h-5 text-[#F4511E]"></i> Dispatch System Broadcast
                </h3>
                <button @click="broadcastModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.support.notifications.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Broadcast Subject / Title *</label>
                    <input type="text" name="title" required placeholder="e.g. RBI Repo Rate Update Notice" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Target Audience</label>
                    <select name="target_audience" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                        <option value="All System Users">All System Users</option>
                        <option value="DSA Partners & Agents">DSA Partners & Agents</option>
                        <option value="Operations Employees">Operations Employees</option>
                        <option value="Customers">Customers & Borrowers</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Message Content *</label>
                    <textarea name="message" required rows="3" placeholder="Enter broadcast announcement details..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="broadcastModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Send Broadcast</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
