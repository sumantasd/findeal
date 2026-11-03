@extends('layouts.app')

@section('title', 'System Maintenance | FINDEAL')

@section('content')
<div class="min-h-[70vh] bg-[#02182B] flex items-center justify-center px-4 py-20 relative overflow-hidden text-center text-white">
    <div class="max-w-md mx-auto relative z-10 space-y-6">
        <div class="w-20 h-20 rounded-3xl bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-sky-400 shadow-2xl">
            <i data-lucide="wrench" class="w-10 h-10"></i>
        </div>

        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-sky-500/10 text-sky-400 font-black text-xs uppercase tracking-widest border border-sky-500/20">Maintenance</span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Scheduled System Upgrade</h1>
            <p class="text-slate-400 text-sm leading-relaxed">
                FINDEAL platform is currently undergoing brief maintenance to improve loan processing speeds. Please check back shortly.
            </p>
        </div>
    </div>
</div>
@endsection
