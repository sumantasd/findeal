@extends('layouts.portal')

@section('portal_title', 'Follow-up Management - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'Client & Case Follow-ups')

@section('portal_content')
<div class="space-y-6" x-data="{ 
    newModalOpen: false, 
    rescheduleModalOpen: false, 
    completeModalOpen: false,
    activeItem: null,
    rescheduleDate: '',
    rescheduleReason: '',
    outcomeRemarks: '',
    openReschedule(item) {
        this.activeItem = item;
        this.rescheduleDate = '';
        this.rescheduleReason = '';
        this.rescheduleModalOpen = true;
    },
    openComplete(item) {
        this.activeItem = item;
        this.outcomeRemarks = '';
        this.completeModalOpen = true;
    }
}">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Follow-up Scheduler</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Track borrower callbacks, document collections, and underwriting follow-ups.</p>
        </div>

        <button type="button" @click="newModalOpen = true"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs shadow-md transition">
            <i data-lucide="plus" class="w-4 h-4"></i> Schedule New Follow-up
        </button>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
        @php
            $tabItems = [
                'today' => ['label' => 'Today\'s Agenda', 'count' => $counts['today'], 'icon' => 'calendar'],
                'upcoming' => ['label' => 'Upcoming', 'count' => $counts['upcoming'], 'icon' => 'calendar-days'],
                'overdue' => ['label' => 'Overdue', 'count' => $counts['overdue'], 'icon' => 'alert-circle'],
                'completed' => ['label' => 'Completed History', 'count' => $counts['completed'], 'icon' => 'check-circle-2'],
            ];
            $currentTab = request('tab', 'today');
        @endphp

        @foreach($tabItems as $tKey => $meta)
            <a href="{{ route('employee.followups', array_merge(request()->query(), ['tab' => $tKey, 'page' => 1])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-2 {{ $currentTab === $tKey ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
                <i data-lucide="{{ $meta['icon'] }}" class="w-3.5 h-3.5 {{ $tKey === 'overdue' && $counts['overdue'] > 0 ? 'text-rose-400' : '' }}"></i>
                <span>{{ $meta['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $currentTab === $tKey ? 'bg-white/20 text-white' : ($tKey === 'overdue' && $counts['overdue'] > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                    {{ $meta['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Follow-ups List Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Scheduled Date</th>
                        <th>Type</th>
                        <th>Associated Entity</th>
                        <th>Remarks / Purpose</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followups as $fu)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td>
                                <div class="font-extrabold text-slate-900">
                                    {{ \Carbon\Carbon::parse($fu->follow_up_date)->format('d M Y') }}
                                </div>
                                <div class="text-[11px] {{ \Carbon\Carbon::parse($fu->follow_up_date)->isPast() && $fu->status === 'Pending' ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                                    {{ \Carbon\Carbon::parse($fu->follow_up_date)->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[10.5px] font-bold border border-purple-200 uppercase tracking-wider">
                                    {{ $fu->follow_up_type }}
                                </span>
                            </td>
                            <td>
                                @if($fu->lead)
                                    <div class="font-bold text-slate-800">{{ $fu->lead->full_name }}</div>
                                    <div class="text-[11px] text-sky-600 font-semibold">Lead #{{ $fu->lead->lead_code }} &bull; {{ $fu->lead->phone }}</div>
                                @elseif($fu->application)
                                    <div class="font-bold text-slate-800">{{ $fu->application->customer->user->name ?? 'Borrower' }}</div>
                                    <div class="text-[11px] text-sky-600 font-semibold">App #{{ $fu->application->application_no }}</div>
                                @else
                                    <span class="text-slate-400 italic">General Follow-up</span>
                                @endif
                            </td>
                            <td>
                                <p class="text-xs text-slate-700 max-w-sm line-clamp-2">
                                    {{ $fu->remarks ?? 'No notes recorded' }}
                                </p>
                            </td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $fu->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $fu->status }}
                                </span>
                            </td>
                            <td class="text-right">
                                @if($fu->status === 'Pending')
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" @click="openComplete({{ json_encode($fu) }})"
                                                class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1 shadow-xs" title="Mark Completed">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Complete
                                        </button>
                                        <button type="button" @click="openReschedule({{ json_encode($fu) }})"
                                                class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1" title="Reschedule">
                                            <i data-lucide="clock" class="w-3.5 h-3.5"></i> Reschedule
                                        </button>
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Resolved</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i data-lucide="calendar-x-2" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No follow-ups in this tab</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Use the "Schedule New Follow-up" button to record scheduled calls and tasks.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($followups->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $followups->links() }}
            </div>
        @endif
    </div>

    <!-- SCHEDULE NEW FOLLOW-UP MODAL -->
    <div x-show="newModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="newModalOpen = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-5 bg-gradient-to-r from-[#06345B] to-[#064A78] text-white flex items-center justify-between">
                <h3 class="text-base font-extrabold flex items-center gap-2">
                    <i data-lucide="calendar-plus" class="w-4 h-4 text-[#F4511E]"></i>
                    Schedule Follow-up
                </h3>
                <button type="button" @click="newModalOpen = false" class="text-slate-300 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form action="{{ route('employee.followups.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <!-- Link to Entity -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Link to Assigned Lead
                        </label>
                        <select name="lead_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                            <option value="">-- Optional Lead --</option>
                            @foreach($myLeads as $l)
                                <option value="{{ $l->id }}">#{{ $l->lead_code }} • {{ $l->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Link to Loan Application
                        </label>
                        <select name="application_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                            <option value="">-- Optional Application --</option>
                            @foreach($myApps as $a)
                                <option value="{{ $a->id }}">App #{{ $a->application_no }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Scheduled Date <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="follow_up_date" required min="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Follow-up Channel <span class="text-rose-500">*</span>
                        </label>
                        <select name="follow_up_type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                            <option value="Call">Phone Call</option>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Document Collection">Document Collection</option>
                            <option value="Meeting">Client Meeting</option>
                            <option value="Email">Email Communication</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Purpose & Discussion Remarks <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="remarks" required rows="3" placeholder="Specify requirements, pending documents, or reason for callback..."
                              class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="newModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white font-bold hover:bg-[#E64A19] shadow-md">
                        Schedule Follow-up
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MARK COMPLETED MODAL -->
    <div x-show="completeModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="completeModalOpen = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 bg-emerald-600 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i> Complete Follow-up
                </h3>
                <button type="button" @click="completeModalOpen = false" class="text-emerald-100 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="'{{ url('employee/followups') }}/' + (activeItem ? activeItem.id : '') + '/complete'" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Outcome Remarks / Call Notes</label>
                    <textarea name="outcome_remarks" x-model="outcomeRemarks" rows="3"
                              placeholder="Record the resolution or result of this conversation..."
                              class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="completeModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700">
                        Mark as Completed
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RESCHEDULE MODAL -->
    <div x-show="rescheduleModalOpen" 
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="rescheduleModalOpen = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold flex items-center gap-2">
                    <i data-lucide="calendar" class="w-4 h-4 text-sky-400"></i> Reschedule Follow-up
                </h3>
                <button type="button" @click="rescheduleModalOpen = false" class="text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="'{{ url('employee/followups') }}/' + (activeItem ? activeItem.id : '') + '/reschedule'" method="POST" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">New Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="follow_up_date" x-model="rescheduleDate" required min="{{ date('Y-m-d') }}"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Reason for Rescheduling</label>
                    <textarea name="reason" x-model="rescheduleReason" rows="2"
                              placeholder="Client requested callback tomorrow, borrower busy..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" @click="rescheduleModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800">
                        Confirm Reschedule
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

