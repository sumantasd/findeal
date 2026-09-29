@extends('layouts.portal')

@section('portal_title', 'Pending Administrative Tasks - FINDEAL Admin')
@section('page_title', 'Pending Operational Tasks')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Pending Items Requiring Action</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Tasks requiring approval, assignment, or verification from administrators.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Unassigned Leads -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-[#172B45] text-sm flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i> Unassigned Leads ({{ $pendingLeads->count() }})
                </h3>
                <a href="{{ route('admin.leads.assignment') }}" class="text-xs font-bold text-[#064A78] hover:underline">View Queue</a>
            </div>
            <div class="space-y-2 text-xs">
                @forelse($pendingLeads->take(5) as $lead)
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex justify-between items-center">
                    <div>
                        <span class="font-bold text-[#172B45] block">{{ $lead->full_name }} ({{ $lead->phone }})</span>
                        <span class="text-[11px] text-slate-500 font-semibold">Req: ₹{{ number_format($lead->requested_amount) }}</span>
                    </div>
                    <a href="{{ route('admin.leads.assignment') }}" class="px-3 py-1.5 rounded-lg bg-[#06345B] text-white text-[11px] font-bold">Assign</a>
                </div>
                @empty
                <p class="text-slate-400 text-xs py-2">No unassigned leads pending.</p>
                @endforelse
            </div>
        </div>

        <!-- Pending Applications -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-[#172B45] text-sm flex items-center gap-2">
                    <i data-lucide="file-text" class="w-4 h-4 text-[#064A78]"></i> Applications Pending Review ({{ $pendingApplications->count() }})
                </h3>
                <a href="{{ route('admin.applications') }}" class="text-xs font-bold text-[#064A78] hover:underline">View All</a>
            </div>
            <div class="space-y-2 text-xs">
                @forelse($pendingApplications->take(5) as $app)
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex justify-between items-center">
                    <div>
                        <span class="font-bold text-[#172B45] block">{{ $app->customer->user->name ?? 'Applicant' }}</span>
                        <span class="text-[11px] text-slate-500 font-semibold">{{ $app->product->name ?? 'Loan' }} | ₹{{ number_format($app->amount) }}</span>
                    </div>
                    <a href="{{ route('admin.applications') }}" class="px-3 py-1.5 rounded-lg bg-[#F4511E] text-white text-[11px] font-bold">Review</a>
                </div>
                @empty
                <p class="text-slate-400 text-xs py-2">No pending applications for review.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
