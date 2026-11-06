@extends('layouts.portal')

@section('portal_title', 'Help & Support — FINDEAL Customer Portal')
@section('page_title', 'Help & Support Tickets')

@section('portal_content')
<div class="space-y-8" x-data="{ newTicketModal: false }">

    <!-- Header Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Customer Helpdesk & Support</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">Direct communication with your designated loan operations and underwriting officer.</p>
        </div>
        <button @click="newTicketModal = true" 
                class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-black text-xs uppercase tracking-wider shadow-sm transition">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Raise New Ticket
        </button>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Support Status Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
        @php
            $supportTabs = [
                'all' => ['label' => 'All Tickets', 'count' => $tabCounts['all']],
                'open' => ['label' => 'Open', 'count' => $tabCounts['open']],
                'in_progress' => ['label' => 'In Progress', 'count' => $tabCounts['in_progress']],
                'resolved' => ['label' => 'Resolved', 'count' => $tabCounts['resolved']],
                'closed' => ['label' => 'Closed', 'count' => $tabCounts['closed']],
            ];
        @endphp

        @foreach($supportTabs as $sKey => $sVal)
            <a href="{{ route('customer.support', ['tab' => $sKey]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2
               {{ $tab === $sKey ? 'bg-[#06345B] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                <span>{{ $sVal['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] font-black {{ $tab === $sKey ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                    {{ $sVal['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Tickets List -->
    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-2xs space-y-4">
        
        @if($tickets->isEmpty())
            <div class="py-16 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="headphones" class="w-7 h-7"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-700">No support tickets found</h3>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">Have a query regarding your loan application, interest rates, or disbursement? Create a ticket to reach our staff.</p>
                <button @click="newTicketModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#06345B] text-white text-xs font-bold uppercase tracking-wider shadow-xs hover:bg-[#064A78] transition">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Raise a Ticket
                </button>
            </div>
        @else

            <div class="divide-y divide-slate-100">
                @foreach($tickets as $tck)
                    <div class="py-4.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/60 p-3 rounded-2xl transition">
                        <div class="min-w-0 space-y-1">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="font-black text-xs text-[#064A78]">#{{ $tck->ticket_no }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase border
                                    {{ $tck->status === 'Open' ? 'bg-blue-50 text-blue-800 border-blue-200' : ($tck->status === 'In Progress' ? 'bg-amber-50 text-amber-800 border-amber-200' : ($tck->status === 'Resolved' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200')) }}">
                                    {{ $tck->status }}
                                </span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">
                                    Priority: {{ $tck->priority }}
                                </span>
                            </div>

                            <h3 class="font-bold text-sm text-[#172B45] truncate">{{ $tck->subject }}</h3>
                            
                            <div class="flex items-center gap-3 text-xs text-slate-500 pt-0.5">
                                <span>Category: <strong class="text-slate-700">{{ $tck->category }}</strong></span>
                                &bull;
                                <span>{{ $tck->messages->count() }} Message(s)</span>
                                &bull;
                                <span>{{ $tck->created_at->format('d M, Y') }}</span>
                            </div>
                        </div>

                        <div class="self-end sm:self-auto shrink-0">
                            <a href="{{ route('customer.support.show', $tck->id) }}" 
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition">
                                <span>Open Thread</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                {{ $tickets->links() }}
            </div>

        @endif

    </div>

    <!-- ======================================================== -->
    <!-- RAISE SUPPORT TICKET MODAL                               -->
    <!-- ======================================================== -->
    <div x-show="newTicketModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto" @click.away="newTicketModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="text-base font-black text-[#172B45]">Create New Support Ticket</h3>
                <button @click="newTicketModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route('customer.support.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Subject / Inquiry Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="subject" required placeholder="e.g. Query regarding Sanction Letter interest rate"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Category <span class="text-rose-500">*</span></label>
                        <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                            <option value="Loan Application">Loan Application</option>
                            <option value="KYC & Documents">KYC & Documents</option>
                            <option value="Sanction & Disbursement">Sanction & Disbursement</option>
                            <option value="Repayment & EMI">Repayment & EMI</option>
                            <option value="Account & Profile">Account & Profile</option>
                            <option value="Other Assistance">Other Assistance</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Priority <span class="text-rose-500">*</span></label>
                        <select name="priority" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                            <option value="High">High</option>
                            <option value="Urgent">Urgent</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Related Application (Optional)</label>
                    <select name="application_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]">
                        <option value="">-- No specific application --</option>
                        @foreach($applications as $app)
                            <option value="{{ $app->id }}">#{{ $app->application_no }} ({{ $app->category?->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Message / Detailed Description <span class="text-rose-500">*</span></label>
                    <textarea name="message" rows="4" required placeholder="Please describe your query or problem in detail..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Attach Document / Screenshot (Optional)</label>
                    <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.zip"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white hover:file:bg-[#064A78]">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="newTicketModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs uppercase">
                        Cancel
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider transition">
                        Submit Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
