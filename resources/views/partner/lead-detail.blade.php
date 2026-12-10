@extends('layouts.portal')

@section('portal_title', 'Lead Details #' . $lead->lead_code . ' - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6">

    <!-- Top Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.leads') }}" class="text-xs font-bold text-[#064A78] hover:underline flex items-center gap-1 mb-1">
                ← Back to My Leads
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                {{ $lead->full_name }}
                <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider
                    @if($lead->status === 'New') bg-sky-100 text-sky-800
                    @elseif($lead->status === 'Converted') bg-emerald-100 text-emerald-800
                    @elseif($lead->status === 'Follow-up') bg-amber-100 text-amber-800
                    @elseif($lead->status === 'Interested') bg-teal-100 text-teal-800
                    @elseif($lead->status === 'Lost' || $lead->status === 'Not Eligible') bg-rose-100 text-rose-800
                    @else bg-slate-100 text-slate-800 @endif">
                    {{ $lead->status }}
                </span>
            </h1>
            <span class="text-xs text-slate-400 font-mono">Lead Code: #{{ $lead->lead_code }} &bull; Sourced via Partner Portal &bull; {{ $lead->created_at->format('d M Y, h:i A') }}</span>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('partner.leads.edit', $lead->id) }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center gap-2">
                <i data-lucide="edit" class="w-4 h-4"></i> Edit Lead
            </a>
            @if($lead->status !== 'Converted')
                <form action="{{ route('partner.leads.convert-customer', $lead->id) }}" method="POST" onsubmit="return confirm('Convert this lead to a Customer profile?')">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider transition flex items-center gap-2 shadow-sm">
                        <i data-lucide="user-check" class="w-4 h-4"></i> Convert to Customer
                    </button>
                </form>
            @endif
        </div>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Lead Information -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Information Cards Grid -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-6">
                <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i data-lucide="user" class="w-5 h-5 text-[#F4511E]"></i> Prospect & Requirements Details
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 font-bold block mb-1">Contact Phone</span>
                        <span class="text-slate-900 font-extrabold text-sm">{{ $lead->phone }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 font-bold block mb-1">Email Address</span>
                        <span class="text-slate-900 font-extrabold text-sm">{{ $lead->email }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 font-bold block mb-1">Requested Loan Category</span>
                        <span class="text-sky-700 font-black text-sm">{{ $lead->category->name ?? 'General Loan' }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 font-bold block mb-1">Required Loan Amount</span>
                        <span class="text-emerald-700 font-black text-base">₹{{ number_format($lead->requested_amount) }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 font-bold block mb-1">Employment Type</span>
                        <span class="text-slate-900 capitalize font-bold text-sm">{{ str_replace('_', ' ', $lead->employment_type) }}</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 font-bold block mb-1">Monthly Income / Turnover</span>
                        <span class="text-slate-900 font-extrabold text-sm">₹{{ number_format($lead->monthly_income) }}/mo</span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 md:col-span-2">
                        <span class="text-slate-400 font-bold block mb-1">City / Location</span>
                        <span class="text-slate-900 font-bold text-sm">{{ $lead->city ?? 'Not specified' }}</span>
                    </div>
                </div>

                @if($lead->remarks)
                    <div class="pt-4 border-t border-slate-100">
                        <span class="text-slate-400 font-bold text-xs block mb-1">Partner Remarks & Notes</span>
                        <p class="text-slate-700 text-xs whitespace-pre-line bg-amber-50/50 p-4 rounded-2xl border border-amber-100 leading-relaxed font-mono">
                            {{ $lead->remarks }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Scheduled Follow-ups & History -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
                <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <i data-lucide="history" class="w-5 h-5 text-amber-500"></i> Follow-up Log & History
                </h3>

                <div class="space-y-3 divide-y divide-slate-100">
                    @forelse($lead->followUps as $fu)
                        <div class="pt-3 first:pt-0 flex justify-between items-start text-xs">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-extrabold text-slate-900">{{ $fu->follow_up_type }}</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[10px]">{{ $fu->status }}</span>
                                </div>
                                <p class="text-slate-600 text-xs">{{ $fu->remarks }}</p>
                                <span class="text-[10px] text-slate-400 block mt-1">Logged by {{ $fu->user->name ?? 'Partner' }} &bull; {{ \Carbon\Carbon::parse($fu->follow_up_date)->format('d M Y, h:i A') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-slate-400 text-xs">No follow-ups recorded for this lead yet.</div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right Column: Quick Action Sidebar -->
        <div class="space-y-6">

            <!-- Status Update Panel -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="rotate-cw" class="w-4 h-4 text-sky-500"></i> Update Lead Status
                </h3>

                <form action="{{ route('partner.leads.status', $lead->id) }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Lifecycle Status</label>
                        <select name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 font-bold text-slate-800">
                            <option value="New" {{ $lead->status === 'New' ? 'selected' : '' }}>New</option>
                            <option value="Contacted" {{ $lead->status === 'Contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="Follow-up" {{ $lead->status === 'Follow-up' ? 'selected' : '' }}>Follow-up Required</option>
                            <option value="Interested" {{ $lead->status === 'Interested' ? 'selected' : '' }}>Interested</option>
                            <option value="Documents Pending" {{ $lead->status === 'Documents Pending' ? 'selected' : '' }}>Documents Pending</option>
                            <option value="Converted" {{ $lead->status === 'Converted' ? 'selected' : '' }}>Converted</option>
                            <option value="Not Interested" {{ $lead->status === 'Not Interested' ? 'selected' : '' }}>Not Interested</option>
                            <option value="Not Eligible" {{ $lead->status === 'Not Eligible' ? 'selected' : '' }}>Not Eligible</option>
                            <option value="Lost" {{ $lead->status === 'Lost' ? 'selected' : '' }}>Lost</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Status Update Remark</label>
                        <textarea name="remarks" rows="2" placeholder="Add details regarding this status update..." class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs uppercase tracking-wider transition">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Schedule Follow-up Panel -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="calendar-plus" class="w-4 h-4 text-amber-500"></i> Schedule Follow-up
                </h3>

                <form action="{{ route('partner.leads.followup', $lead->id) }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Follow-up Date & Time *</label>
                        <input type="datetime-local" name="follow_up_date" required class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Interaction Type</label>
                        <select name="follow_up_type" required class="w-full px-3 py-2 rounded-xl border border-slate-200 font-medium">
                            <option value="Phone Call">Phone Call</option>
                            <option value="WhatsApp / Message">WhatsApp / Message</option>
                            <option value="In-Person Meeting">In-Person Meeting</option>
                            <option value="Document Collection">Document Collection</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Follow-up Goal / Notes *</label>
                        <textarea name="remarks" rows="2" required placeholder="What needs to be discussed?" class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs uppercase tracking-wider transition">
                        Schedule Follow-up
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
