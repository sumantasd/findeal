@extends('layouts.portal')

@section('portal_title', 'Staff Operations Assignment - FINDEAL Admin')
@section('page_title', 'Operations & Staff Workload Assignment')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Operational Task & Lead Allocation</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Distribute incoming leads and loan applications across operations staff.</p>
    </div>

    <!-- Quick Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase">Unassigned Leads</span>
                <div class="text-2xl font-black text-[#F4511E]">{{ $unassignedLeads }}</div>
            </div>
            <a href="{{ route('admin.leads.assignment') }}" class="px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold">Assign Leads</a>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase">Unassigned Applications</span>
                <div class="text-2xl font-black text-[#064A78]">{{ $unassignedApps }}</div>
            </div>
            <a href="{{ route('admin.applications') }}" class="px-4 py-2 rounded-xl bg-[#064A78] text-white text-xs font-bold">Manage Applications</a>
        </div>
    </div>

    <!-- Staff List -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 space-y-4">
        <h3 class="font-extrabold text-[#172B45] text-base">Active Operations Officers</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($staff as $emp)
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#06345B] text-white font-black flex items-center justify-center text-xs">
                        {{ strtoupper(substr($emp->user->name ?? 'E', 0, 1)) }}
                    </div>
                    <div>
                        <span class="font-bold text-[#172B45] block text-xs">{{ $emp->user?->name ?? 'Staff' }}</span>
                        <span class="text-[10px] text-slate-500 font-bold uppercase">{{ $emp->department }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
