@extends('layouts.portal')

@section('portal_title', 'Staff Departments - FINDEAL Admin')
@section('page_title', 'Operational Departments & Roles')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Department Structure</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Functional departments and headcount distribution.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($departments as $dept)
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <div class="w-10 h-10 rounded-2xl bg-[#06345B] text-white flex items-center justify-center font-black">
                <i data-lucide="briefcase" class="w-5 h-5 text-[#F4511E]"></i>
            </div>
            <h3 class="font-extrabold text-[#172B45] text-base">{{ $dept['name'] }}</h3>
            <span class="text-2xl font-black text-[#064A78]">{{ $dept['count'] }} Officers</span>
        </div>
        @endforeach
    </div>
</div>
@endsection
