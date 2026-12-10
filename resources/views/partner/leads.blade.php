@extends('layouts.portal')

@section('portal_title', 'Partner Lead Management - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="space-y-6" x-data="{ createModalOpen: false }">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Partner Lead Management</h1>
            <p class="text-slate-500 text-sm">Capture, track, follow up, and convert loan prospects into customer applications.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('partner.leads.export', request()->query()) }}" class="px-4 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-bold text-xs tracking-wider uppercase shadow-xs transition flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4 text-[#064A78]"></i> Export CSV
            </a>
            <button @click="createModalOpen = true" class="px-5 py-3 rounded-2xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold text-xs tracking-wider uppercase shadow-md transition flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Add New Lead
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <form action="{{ route('partner.leads') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, phone, email or code..." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#064A78] focus:outline-none">
            </div>
            <div>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#064A78] focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="New" {{ request('status') === 'New' ? 'selected' : '' }}>New</option>
                    <option value="Contacted" {{ request('status') === 'Contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="Follow-up" {{ request('status') === 'Follow-up' ? 'selected' : '' }}>Follow-up</option>
                    <option value="Interested" {{ request('status') === 'Interested' ? 'selected' : '' }}>Interested</option>
                    <option value="Documents Pending" {{ request('status') === 'Documents Pending' ? 'selected' : '' }}>Documents Pending</option>
                    <option value="Converted" {{ request('status') === 'Converted' ? 'selected' : '' }}>Converted</option>
                    <option value="Not Interested" {{ request('status') === 'Not Interested' ? 'selected' : '' }}>Not Interested</option>
                    <option value="Not Eligible" {{ request('status') === 'Not Eligible' ? 'selected' : '' }}>Not Eligible</option>
                    <option value="Lost" {{ request('status') === 'Lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>
            <div>
                <select name="category_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#064A78] focus:outline-none">
                    <option value="">All Loan Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-[#06345B] hover:bg-[#064A78] text-white rounded-xl text-xs font-bold transition">
                    Filter Leads
                </button>
                <a href="{{ route('partner.leads') }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Quick Status Filter Pills -->
        <div class="flex flex-wrap items-center gap-1.5 pt-3 mt-3 border-t border-slate-100 text-xs">
            <span class="text-slate-400 font-bold text-[11px] mr-1">Quick Filter:</span>
            @php
                $statusPills = ['' => 'All Leads', 'New' => 'New', 'Contacted' => 'Contacted', 'Follow-up' => 'Follow-up', 'Interested' => 'Interested', 'Documents Pending' => 'Docs Pending', 'Converted' => 'Converted', 'Lost' => 'Lost'];
            @endphp
            @foreach($statusPills as $val => $lbl)
                <a href="{{ route('partner.leads', array_merge(request()->except('page'), ['status' => $val])) }}"
                   class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition {{ request('status', '') === $val ? 'bg-[#06345B] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $lbl }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Leads Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Lead Code & Name</th>
                        <th class="px-6 py-4">Contact Info</th>
                        <th class="px-6 py-4">Loan Category</th>
                        <th class="px-6 py-4">Req. Amount</th>
                        <th class="px-6 py-4">Income & Work</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <a href="{{ route('partner.leads.show', $lead->id) }}" class="font-extrabold text-slate-900 hover:text-[#064A78] block text-sm">
                                    {{ $lead->full_name }}
                                </a>
                                <span class="text-[10px] text-slate-400 font-mono">#{{ $lead->lead_code }} &bull; {{ $lead->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="block font-bold text-slate-800">{{ $lead->phone }}</span>
                                <span class="block text-slate-400 text-[11px]">{{ $lead->email }}</span>
                                <span class="text-slate-400 text-[10px]">{{ $lead->city ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 font-bold text-[11px] border border-sky-100">
                                    {{ $lead->category->name ?? 'General Loan' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-black text-slate-900 text-sm">₹{{ number_format($lead->requested_amount) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="block capitalize font-bold text-slate-800">{{ $lead->employment_type }}</span>
                                <span class="text-slate-400 text-[11px]">₹{{ number_format($lead->monthly_income) }}/mo</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full font-extrabold text-[10px] uppercase tracking-wider inline-block
                                    @if($lead->status === 'New') bg-sky-100 text-sky-800
                                    @elseif($lead->status === 'Converted') bg-emerald-100 text-emerald-800
                                    @elseif($lead->status === 'Follow-up') bg-amber-100 text-amber-800
                                    @elseif($lead->status === 'Interested') bg-teal-100 text-teal-800
                                    @elseif($lead->status === 'Lost' || $lead->status === 'Not Eligible') bg-rose-100 text-rose-800
                                    @else bg-slate-100 text-slate-800 @endif">
                                    {{ $lead->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('partner.leads.show', $lead->id) }}" class="p-2 rounded-xl bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-700 transition" title="View Lead Details">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('partner.leads.edit', $lead->id) }}" class="p-2 rounded-xl bg-slate-100 hover:bg-amber-500 hover:text-white text-slate-700 transition" title="Edit Lead Details">
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </a>
                                    @if($lead->status !== 'Converted')
                                        <form action="{{ route('partner.leads.convert-customer', $lead->id) }}" method="POST" onsubmit="return confirm('Convert this lead into Customer profile for loan application?')">
                                            @csrf
                                            <button type="submit" class="p-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 transition" title="Convert to Customer Application">
                                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <i data-lucide="users-round" class="w-12 h-12 mx-auto text-slate-300 mb-3"></i>
                                <p class="text-sm font-bold">No leads found in your partner portal.</p>
                                <p class="text-xs text-slate-400 mt-1">Click "Add New Lead" above to start adding customer loan inquiries.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $leads->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Create Lead Modal Drawer -->
    <div x-show="createModalOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div @click.away="createModalOpen = false" class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="h-16 px-6 bg-[#06345B] text-white flex items-center justify-between">
                <h3 class="font-extrabold text-base flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Add New Partner Customer Lead
                </h3>
                <button @click="createModalOpen = false" class="text-slate-400 hover:text-white"><i data-lucide="x" class="w-6 h-6"></i></button>
            </div>
            
            <form action="{{ route('partner.leads.store') }}" method="POST" class="p-6 overflow-y-auto space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="full_name" required placeholder="Customer Full Name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Number *</label>
                        <input type="text" name="phone" required placeholder="10-digit Mobile" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">City / Location</label>
                        <input type="text" name="city" placeholder="City" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Loan Category *</label>
                        <select name="loan_category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                            <option value="">Select Loan Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Required Loan Amount (INR) *</label>
                        <input type="number" name="requested_amount" min="10000" step="5000" required placeholder="e.g. 500000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Employment Type *</label>
                        <select name="employment_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                            <option value="salaried">Salaried Employee</option>
                            <option value="self_employed">Self Employed Professional</option>
                            <option value="business">Business Owner / MSME</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Monthly Income / Turnover (INR) *</label>
                        <input type="number" name="monthly_income" min="0" required placeholder="e.g. 50000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Customer Remarks / Loan Purpose</label>
                    <textarea name="remarks" rows="3" placeholder="Enter customer requirements, existing EMI details or preferred contact schedule..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="createModalOpen = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white font-extrabold uppercase tracking-wider">Save & Create Lead</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
