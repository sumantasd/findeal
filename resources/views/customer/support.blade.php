@extends('layouts.portal')

@section('portal_title', 'Support Tickets - Customer Portal')
@section('portal_badge', 'CUSTOMER PORTAL')
@section('page_title', 'Support Tickets')

@section('sidebar_menu')
<a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
</a>
<a href="{{ route('customer.apply') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="plus-circle" class="w-4 h-4"></i> Apply for Loan
</a>
<a href="{{ route('customer.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="file-text" class="w-4 h-4"></i> Document Vault
</a>
<a href="{{ route('customer.support') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold">
    <i data-lucide="help-circle" class="w-4 h-4"></i> Support Tickets
</a>
<a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 text-slate-300 font-medium">
    <i data-lucide="user" class="w-4 h-4"></i> My Profile
</a>
@endsection

@section('portal_content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm h-fit">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Open Support Ticket</h3>

        <form action="{{ route('customer.support.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Subject</label>
                <input type="text" name="subject" required placeholder="Issue subject" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Category</label>
                    <select name="category" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                        <option value="Application">Application</option>
                        <option value="KYC">KYC</option>
                        <option value="Technical">Technical</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Priority</label>
                    <select name="priority" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Message</label>
                <textarea name="message" rows="4" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold"></textarea>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
                Submit Ticket
            </button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-extrabold text-slate-900 mb-6">Your Support Tickets</h3>
        <div class="divide-y divide-slate-100">
            @forelse($tickets as $ticket)
                <div class="py-4">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-900 text-sm">#{{ $ticket->ticket_no }} &bull; {{ $ticket->subject }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase">{{ $ticket->status }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">{{ $ticket->messages->first()->message ?? '' }}</p>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 text-sm">No support tickets found.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
