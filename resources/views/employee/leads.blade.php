@extends('layouts.portal')

@section('portal_title', 'Assigned Leads Queue - Staff Operations')
@section('portal_badge', 'STAFF OPERATIONS')
@section('page_title', 'My Assigned Leads Queue')

@section('portal_content')
<div class="space-y-6" x-data="{ 
    modalOpen: false, 
    activeLead: null,
    statusVal: '',
    remarksVal: '',
    followUpDateVal: '',
    followUpTypeVal: 'Call',
    openEditModal(lead) {
        this.activeLead = lead;
        this.statusVal = lead.status;
        this.remarksVal = lead.remarks || '';
        this.followUpDateVal = '';
        this.followUpTypeVal = 'Call';
        this.modalOpen = true;
    }
}">

    <!-- Page Header & Stage Filter Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Assigned Leads Queue</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage borrower inquiries assigned to your queue, qualify requirements, and schedule calls.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200">
                Total Assigned: <strong class="text-slate-900">{{ $stageCounts['all'] }}</strong>
            </span>
        </div>
    </div>

    <!-- Stage Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1" style="scrollbar-width: thin;">
        @php
            $stages = [
                '' => ['label' => 'All Leads', 'count' => $stageCounts['all']],
                'New' => ['label' => 'New Inquiries', 'count' => $stageCounts['New']],
                'Contacted' => ['label' => 'Contacted', 'count' => $stageCounts['Contacted']],
                'In Progress' => ['label' => 'In Progress', 'count' => $stageCounts['In Progress']],
                'Converted' => ['label' => 'Converted', 'count' => $stageCounts['Converted']],
                'Lost' => ['label' => 'Lost / Dropped', 'count' => $stageCounts['Lost']],
            ];
            $currentStatus = request('status', '');
        @endphp

        @foreach($stages as $key => $meta)
            <a href="{{ route('employee.leads', array_merge(request()->query(), ['status' => $key, 'page' => 1])) }}"
               class="px-4 py-2 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-2 {{ $currentStatus === $key ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
                <span>{{ $meta['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $currentStatus === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                    {{ $meta['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-xs">
        <form method="GET" action="{{ route('employee.leads') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="sm:col-span-3 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by borrower name, lead code, phone, city..."
                       class="w-full pl-10 pr-4 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#F4511E]/20">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center justify-center gap-1.5">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('employee.leads') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition" title="Clear Filters">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Leads Data Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th>Lead Info</th>
                        <th>Contact</th>
                        <th>Profile & Income</th>
                        <th>Category & Amount</th>
                        <th>Current Stage</th>
                        <th>Latest Remarks</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td>
                                <div class="font-black text-slate-900">#{{ $lead->lead_code }}</div>
                                <div class="text-[11px] text-slate-500">Assigned {{ $lead->created_at->diffForHumans() }}</div>
                                @if($lead->partner)
                                    <div class="text-[10px] text-sky-600 font-semibold mt-0.5">
                                        Via Partner: {{ $lead->partner->partner_code ?? 'Partner' }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">{{ $lead->full_name }}</div>
                                <div class="text-xs text-slate-600 flex items-center gap-1 mt-0.5">
                                    <i data-lucide="phone" class="w-3 h-3 text-slate-400"></i> {{ $lead->phone }}
                                </div>
                                <div class="text-[11px] text-slate-400 truncate max-w-[150px]">{{ $lead->email }}</div>
                            </td>
                            <td>
                                <div class="text-xs font-bold text-slate-700">{{ $lead->employment_type ?? 'Salaried' }}</div>
                                <div class="text-[11px] text-slate-500">
                                    Income: {{ $lead->monthly_income ? '₹' . number_format($lead->monthly_income) . '/mo' : '—' }}
                                </div>
                                <div class="text-[10px] text-slate-400">{{ $lead->city ?? 'Location N/A' }}</div>
                            </td>
                            <td>
                                <div class="font-bold text-slate-800">{{ $lead->category->name ?? 'Loan' }}</div>
                                <div class="text-xs font-black text-slate-900 mt-0.5">₹{{ number_format($lead->requested_amount) }}</div>
                            </td>
                            <td>
                                @php
                                    $stColor = match($lead->status) {
                                        'New' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'Contacted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'In Progress' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Converted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Lost' => 'bg-slate-100 text-slate-600 border-slate-300',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $stColor }}">
                                    {{ $lead->status }}
                                </span>
                            </td>
                            <td>
                                <p class="text-xs text-slate-600 max-w-xs line-clamp-2">
                                    {{ $lead->remarks ?? '—' }}
                                </p>
                            </td>
                            <td class="text-right">
                                <button type="button"
                                        @click="openEditModal({{ json_encode($lead) }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-[#F4511E] text-white text-xs font-bold transition shadow-xs">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Update / Call
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i data-lucide="inbox" class="w-10 h-10 mx-auto text-slate-300 mb-2"></i>
                                <p class="text-xs font-bold text-slate-600">No leads found matching your criteria</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Try clearing filters or check back when new inquiries are assigned.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $leads->links() }}
            </div>
        @endif
    </div>

    <!-- UPDATE LEAD & LOG CALL MODAL -->
    <div x-show="modalOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.away="modalOpen = false" 
             class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
            
            <div class="px-6 py-5 bg-gradient-to-r from-[#06345B] to-[#064A78] text-white flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold flex items-center gap-2">
                        <i data-lucide="phone-call" class="w-4 h-4 text-[#F4511E]"></i>
                        Update Lead & Log Contact
                    </h3>
                    <p class="text-xs text-slate-300 mt-0.5" x-text="activeLead ? '#' + activeLead.lead_code + ' • ' + activeLead.full_name : ''"></p>
                </div>
                <button type="button" @click="modalOpen = false" class="text-slate-300 hover:text-white transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form :action="'{{ url('employee/leads') }}/' + (activeLead ? activeLead.id : '')" method="POST" class="p-6 space-y-4">
                @csrf

                <!-- Borrower Quick Info Card -->
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between text-xs">
                    <div>
                        <div class="text-slate-500 font-semibold">Phone Contact</div>
                        <a :href="'tel:' + (activeLead ? activeLead.phone : '')" class="font-bold text-sky-600 hover:underline flex items-center gap-1 mt-0.5">
                            <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                            <span x-text="activeLead ? activeLead.phone : '—'"></span>
                        </a>
                    </div>
                    <div class="text-right">
                        <div class="text-slate-500 font-semibold">Requested Loan</div>
                        <div class="font-black text-slate-900 mt-0.5" x-text="activeLead ? '₹' + Number(activeLead.requested_amount).toLocaleString('en-IN') : '—'"></div>
                    </div>
                </div>

                <!-- Update Status -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Pipeline Status <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" x-model="statusVal" required class="w-full px-3 py-2.5 text-xs rounded-xl border border-slate-200 font-bold">
                        <option value="New">New Inquiry</option>
                        <option value="Contacted">Contacted & Discussion Held</option>
                        <option value="In Progress">In Progress (Documentation / KYC)</option>
                        <option value="Converted">Converted to Application</option>
                        <option value="Lost">Lost / Not Interested</option>
                    </select>
                </div>

                <!-- Remarks / Call Discussion Notes -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Call Notes & Discussion Summary
                    </label>
                    <textarea name="remarks" x-model="remarksVal" rows="3"
                              placeholder="Record client requirements, eligibility discussion, or next steps..."
                              class="w-full px-3.5 py-2.5 text-xs rounded-xl border border-slate-200 focus:outline-none"></textarea>
                </div>

                <!-- Optional Follow-up Scheduling -->
                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/60 space-y-3">
                    <div class="text-xs font-bold text-amber-900 flex items-center gap-1.5">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-amber-600"></i>
                        Schedule Next Follow-up (Optional)
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Date</label>
                            <input type="date" name="follow_up_date" x-model="followUpDateVal" min="{{ date('Y-m-d') }}"
                                   class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Follow-up Type</label>
                            <select name="follow_up_type" x-model="followUpTypeVal" class="w-full px-2.5 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                                <option value="Call">Phone Call</option>
                                <option value="WhatsApp">WhatsApp</option>
                                <option value="Document Collection">Document Collection</option>
                                <option value="Meeting">In-Person Meeting</option>
                                <option value="Email">Email</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white text-xs font-black shadow-md transition">
                        Save Lead Updates
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
