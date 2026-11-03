@extends('layouts.portal')

@section('portal_title', 'Agent / DSA Registrations - FINDEAL Admin')
@section('page_title', 'Agent / DSA Registration Directory')

@section('portal_content')
<div x-data="{ createModal: false }" class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-[#172B45]">Direct Selling Agents (DSA) & Partners</h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Manage registered referral partners, agent profiles, and onboardings.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="px-4 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold text-xs flex items-center gap-2 shadow-xs transition">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Onboard Partner
            </button>
            <a href="{{ route('admin.agents.verification') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition">
                Review Pending Queue
            </a>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.agents.registrations') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, phone, email, firm..." 
                       class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
            </div>
            <div>
                <select name="status" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#06345B]">
                    <option value="">All Account Statuses</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Suspended" {{ request('status') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex-1">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.agents.registrations') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Agent Code</th>
                        <th class="p-4">Name / Entity</th>
                        <th class="p-4">Contact Details</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">KYC State</th>
                        <th class="p-4">Earnings</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($agents as $agent)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $agent->dsa_code ?? 'DSA-'.$agent->id }}</td>
                        <td class="p-4">
                            <span class="font-bold block text-[#172B45]">{{ $agent->user->name ?? 'Partner' }}</span>
                            <span class="text-[11px] text-slate-500">{{ $agent->company_name ?? 'Individual' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="block text-slate-700 font-semibold">{{ $agent->user->email ?? '' }}</span>
                            <span class="text-[11px] text-slate-500">{{ $agent->user->phone ?? 'N/A' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $agent->status === 'Approved' ? 'bg-emerald-50 text-emerald-700' : ($agent->status === 'Pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                {{ $agent->status }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $agent->kyc_status === 'Approved' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $agent->kyc_status ?? 'Pending' }}
                            </span>
                        </td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($agent->total_earnings ?? 0, 2) }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.agents.status', $agent->id) }}" method="POST" class="inline-flex gap-1">
                                @csrf
                                <input type="hidden" name="status" value="{{ $agent->status === 'Approved' ? 'Suspended' : 'Approved' }}">
                                <button type="submit" class="px-3 py-1 rounded-lg text-[11px] font-bold {{ $agent->status === 'Approved' ? 'bg-rose-50 text-rose-700 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                    {{ $agent->status === 'Approved' ? 'Suspend' : 'Approve' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-6 text-center text-slate-400 font-semibold">No agent registrations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($agents->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $agents->links() }}</div>
        @endif
    </div>

    <!-- ONBOARD PARTNER MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 border border-slate-200 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-black text-[#172B45] flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-[#F4511E]"></i> Onboard Direct DSA Partner
                </h3>
                <button @click="createModal = false" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">✕</button>
            </div>

            <form action="{{ route('admin.agents.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Partner Full Name *</label>
                    <input type="text" name="name" required placeholder="Full Name of DSA Contact" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="partner@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mobile Phone *</label>
                        <input type="text" name="phone" required placeholder="9876543210" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Company / Agency Name</label>
                        <input type="text" name="company_name" placeholder="Firm or Agency Name" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Business Type</label>
                        <select name="business_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                            <option value="Individual">Individual DSA</option>
                            <option value="Proprietorship">Proprietorship</option>
                            <option value="Partnership">Partnership</option>
                            <option value="Private Limited">Private Limited</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Initial Password *</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimum 6 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-[#064A78]">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-slate-300 font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold shadow-xs">Onboard DSA Partner</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
