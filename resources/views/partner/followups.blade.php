@extends('layouts.portal')

@section('portal_title', 'Scheduled Follow-ups - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6" x-data="{ addFollowUpModal: false, rescheduleModal: false, rescheduleId: null, rescheduleTarget: '', rescheduleCurrentDate: '' }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Scheduled Follow-ups</h1>
            <p class="text-slate-500 text-sm">Stay organized with scheduled customer calls, document pickups, and status updates.</p>
        </div>
        <button @click="addFollowUpModal = true" class="px-5 py-3 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
            <i data-lucide="calendar-plus" class="w-4 h-4"></i> Schedule Follow-up
        </button>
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

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex justify-between items-center text-xs">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-bold text-slate-700">Filter Status:</span>
            <a href="{{ route('partner.followups') }}" class="px-3 py-1.5 rounded-xl {{ !request('status') ? 'bg-[#06345B] text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">All</a>
            <a href="{{ route('partner.followups', ['status' => 'Pending']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Pending' ? 'bg-amber-500 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Pending</a>
            <a href="{{ route('partner.followups', ['status' => 'Completed']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Completed' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Completed</a>
            <a href="{{ route('partner.followups', ['status' => 'Missed']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Missed' ? 'bg-rose-600 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Missed</a>
            <a href="{{ route('partner.followups', ['status' => 'Cancelled']) }}" class="px-3 py-1.5 rounded-xl {{ request('status') === 'Cancelled' ? 'bg-slate-600 text-white font-bold' : 'bg-slate-100 text-slate-600 font-medium' }}">Cancelled</a>
        </div>
    </div>

    <!-- Follow-ups Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Scheduled Date & Time</th>
                        <th class="px-6 py-4">Target (Lead / App)</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Goal / Remarks</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($followUps as $fu)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <span class="font-extrabold text-slate-900 block text-sm">
                                    {{ \Carbon\Carbon::parse($fu->follow_up_date)->format('d M Y, h:i A') }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-mono">{{ \Carbon\Carbon::parse($fu->follow_up_date)->diffForHumans() }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($fu->lead)
                                    <a href="{{ route('partner.leads.show', $fu->lead->id) }}" class="font-bold text-[#064A78] hover:underline block text-sm">
                                        Lead: {{ $fu->lead->full_name }}
                                    </a>
                                    <span class="text-[10px] text-slate-400">Phone: {{ $fu->lead->phone }}</span>
                                @elseif($fu->application)
                                    <a href="{{ route('partner.applications.show', $fu->application->id) }}" class="font-bold text-[#064A78] hover:underline block text-sm">
                                        App: {{ $fu->application->application_no }}
                                    </a>
                                    <span class="text-[10px] text-slate-400">Customer: {{ $fu->application->customer->user->name ?? 'N/A' }}</span>
                                @else
                                    <span class="text-slate-400 font-bold">General</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 font-bold text-[11px] border border-sky-100">
                                    {{ $fu->follow_up_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <span class="text-slate-800 font-medium text-xs">{{ $fu->remarks }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider inline-block
                                    @if($fu->status === 'Completed') bg-emerald-100 text-emerald-800
                                    @elseif($fu->status === 'Pending') bg-amber-100 text-amber-800
                                    @elseif($fu->status === 'Cancelled') bg-rose-100 text-rose-800
                                    @else bg-slate-100 text-slate-800 @endif">
                                    {{ $fu->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($fu->status === 'Pending')
                                    <div class="inline-flex items-center gap-1.5">
                                        <form action="{{ route('partner.followups.status', $fu->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="Completed">
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold text-[11px] hover:bg-emerald-700 transition" title="Mark as Completed">
                                                ✓ Done
                                            </button>
                                        </form>
                                        <button type="button" @click="rescheduleModal = true; rescheduleId = {{ $fu->id }}; rescheduleTarget = '{{ $fu->lead ? addslashes($fu->lead->full_name) : ($fu->application ? addslashes($fu->application->application_no) : 'General') }}'; rescheduleCurrentDate = '{{ \Carbon\Carbon::parse($fu->follow_up_date)->format('Y-m-d\TH:i') }}'" 
                                                class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 font-bold text-[11px] transition">
                                            Reschedule
                                        </button>
                                        <form action="{{ route('partner.followups.status', $fu->id) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this follow-up interaction?')">
                                            @csrf
                                            <input type="hidden" name="status" value="Cancelled">
                                            <button type="submit" class="p-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 transition" title="Cancel Follow-up">
                                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="calendar-x" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No follow-ups found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $followUps->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Schedule Follow-up Modal -->
    <div x-show="addFollowUpModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div @click.away="addFollowUpModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i data-lucide="calendar-plus" class="w-5 h-5 text-amber-500"></i> Schedule New Follow-up
                </h3>
                <button @click="addFollowUpModal = false" class="text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form action="{{ route('partner.followups.store') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select Sourced Lead (Optional)</label>
                    <select name="lead_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                        <option value="">Select Lead...</option>
                        @foreach($myLeads as $ld)
                            <option value="{{ $ld->id }}">{{ $ld->full_name }} ({{ $ld->phone }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Select Application (Optional)</label>
                    <select name="application_id" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                        <option value="">Select Loan Application...</option>
                        @foreach($myApplications as $ap)
                            <option value="{{ $ap->id }}">{{ $ap->application_no }} - {{ $ap->customer->user->name ?? '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Follow-up Date & Time *</label>
                    <input type="datetime-local" name="follow_up_date" required class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Interaction Type *</label>
                    <select name="follow_up_type" required class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                        <option value="Phone Call">Phone Call</option>
                        <option value="WhatsApp / Message">WhatsApp / Message</option>
                        <option value="In-Person Meeting">In-Person Meeting</option>
                        <option value="Document Collection">Document Collection</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Goal / Remarks *</label>
                    <textarea name="remarks" rows="3" required placeholder="Details about scheduled discussion..." class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="addFollowUpModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-amber-500 text-white font-extrabold uppercase tracking-wider">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reschedule Follow-up Modal -->
    <div x-show="rescheduleModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div @click.away="rescheduleModal = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i data-lucide="clock" class="w-5 h-5 text-sky-600"></i> Reschedule Follow-up
                </h3>
                <button @click="rescheduleModal = false" class="text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <div class="p-3 bg-sky-50 rounded-2xl border border-sky-100 text-xs">
                <span class="text-slate-500 block">Target Prospect / Application:</span>
                <span class="text-sky-900 font-extrabold text-sm" x-text="rescheduleTarget"></span>
            </div>

            <form :action="'{{ url('/partner/follow-ups') }}/' + rescheduleId + '/reschedule'" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">New Follow-up Date & Time *</label>
                    <input type="datetime-local" name="follow_up_date" :value="rescheduleCurrentDate" required class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Reason for Rescheduling</label>
                    <textarea name="reschedule_reason" rows="2" placeholder="e.g. Customer requested evening callback, busy in meeting..." class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="rescheduleModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold uppercase tracking-wider">Confirm Reschedule</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
