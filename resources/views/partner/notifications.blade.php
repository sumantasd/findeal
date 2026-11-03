@extends('layouts.portal')

@section('portal_title', 'DSA Partner Notifications - FINDEAL')
@section('portal_badge', 'DSA PARTNER PORTAL')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Partner Notifications</h1>
            <p class="text-slate-500 text-sm">Real-time alerts regarding application updates, document verifications, queries, and payouts.</p>
        </div>
    </div>

    <!-- Notifications Feed -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <div class="divide-y divide-slate-100">
            <div class="py-4 flex items-start gap-4 text-xs">
                <div class="w-9 h-9 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold shrink-0">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                </div>
                <div class="flex-1">
                    <span class="font-extrabold text-slate-900 text-sm block">DSA Partner Account Active</span>
                    <p class="text-slate-600 mt-0.5">Welcome to FINDEAL. Your partner portal is configured for Lead generation, Customer application submission, Document checklist verification, and Commission tracking.</p>
                    <span class="text-[10px] text-slate-400 font-mono mt-1 block">System Notification &bull; Active</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
