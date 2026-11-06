@extends('layouts.portal')

@section('portal_title', 'DSA Partner Help & Support - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6" x-data="{ createTicketModal: false }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Help & Support Center</h1>
            <p class="text-slate-500 text-sm">Raise support tickets to FINDEAL operations, loan managers, and finance team.</p>
        </div>
        <button @click="createTicketModal = true" class="px-5 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Create Support Ticket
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

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('partner.support') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Ticket No or Subject..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78] focus:outline-none font-medium">
            </div>
            <div>
                <select name="category" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 font-medium focus:ring-2 focus:ring-[#064A78]">
                    <option value="">All Categories</option>
                    <option value="Lead Inquiry" {{ request('category') === 'Lead Inquiry' ? 'selected' : '' }}>Lead Inquiry</option>
                    <option value="Application Underwriting" {{ request('category') === 'Application Underwriting' ? 'selected' : '' }}>Application Underwriting</option>
                    <option value="Document Verification" {{ request('category') === 'Document Verification' ? 'selected' : '' }}>Document Verification</option>
                    <option value="Commission / Payout" {{ request('category') === 'Commission / Payout' ? 'selected' : '' }}>Commission / Payout</option>
                    <option value="Technical Support" {{ request('category') === 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                    <option value="General" {{ request('category') === 'General' ? 'selected' : '' }}>General</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 font-medium focus:ring-2 focus:ring-[#064A78]">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#06345B] hover:bg-[#064A78] text-white rounded-xl font-bold transition">
                    Filter
                </button>
                <a href="{{ route('partner.support') }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl font-bold transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Support Tickets Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Ticket No.</th>
                        <th class="px-6 py-4">Subject & Category</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Priority</th>
                        <th class="px-6 py-4">Date Created</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($tickets as $tkt)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <a href="{{ route('partner.support.show', $tkt->id) }}" class="font-extrabold text-[#064A78] hover:underline block text-sm">
                                    {{ $tkt->ticket_no }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-900 block text-sm">{{ $tkt->subject }}</span>
                                <span class="text-slate-400 text-[11px] capitalize">Category: {{ $tkt->category }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider inline-block
                                    @if($tkt->status === 'open') bg-sky-100 text-sky-800
                                    @elseif($tkt->status === 'closed') bg-slate-100 text-slate-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $tkt->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 capitalize font-bold text-slate-600">
                                {{ $tkt->priority }}
                            </td>
                            <td class="px-6 py-4 text-slate-400 font-mono text-[11px]">
                                {{ $tkt->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('partner.support.show', $tkt->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-700 font-bold text-xs transition">
                                    View Thread →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="help-circle" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No support tickets found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Create Ticket Modal -->
    <div x-show="createTicketModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div @click.away="createTicketModal = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl p-6 space-y-4">
            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i data-lucide="help-circle" class="w-5 h-5 text-[#F4511E]"></i> Create Support Ticket
                </h3>
                <button @click="createTicketModal = false" class="text-slate-400 hover:text-slate-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form action="{{ route('partner.support.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Issue Category *</label>
                    <select name="category" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800">
                        <option value="Lead Inquiry">Lead Inquiry</option>
                        <option value="Application Underwriting">Application Underwriting</option>
                        <option value="Document Verification">Document Verification</option>
                        <option value="Commission / Payout">Commission / Payout Issue</option>
                        <option value="Technical Support">Technical Support</option>
                        <option value="General">General Inquiry</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Subject / Summary *</label>
                    <input type="text" name="subject" required placeholder="Brief summary of issue" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Detailed Description *</label>
                    <textarea name="message" rows="4" required placeholder="Describe your query or issue in detail..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Attachment (Optional)</label>
                    <input type="file" name="attachment" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="createTicketModal = false" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white font-extrabold uppercase tracking-wider shadow-md">Create Ticket</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
