@extends('layouts.portal')

@section('portal_title', 'Processing Workflow Stages - FINDEAL Admin')
@section('page_title', 'Loan Application Processing Workflow')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Pipeline Workflow Breakdown</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Live distribution of applications across approval pipeline stages.</p>
    </div>

    <!-- Workflow Pipeline Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($stages as $stageName => $count)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm text-center space-y-2">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">{{ $stageName }}</span>
            <div class="text-2xl font-black text-[#06345B]">{{ $count }}</div>
            <span class="text-[10px] font-bold text-[#F4511E] bg-[#F4511E]/10 px-2 py-0.5 rounded-md inline-block">Stage Active</span>
        </div>
        @endforeach
    </div>
</div>
@endsection
