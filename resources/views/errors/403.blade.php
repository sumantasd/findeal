@extends('layouts.app')

@section('title', '403 - Access Forbidden | FINDEAL')

@section('content')
<div class="min-h-[70vh] bg-[#02182B] flex items-center justify-center px-4 py-20 relative overflow-hidden text-center text-white">
    <div class="max-w-md mx-auto relative z-10 space-y-6">
        <div class="w-20 h-20 rounded-3xl bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-rose-500 shadow-2xl">
            <i data-lucide="shield-alert" class="w-10 h-10"></i>
        </div>

        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-rose-500/10 text-rose-400 font-black text-xs uppercase tracking-widest border border-rose-500/20">Error 403</span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Access Forbidden</h1>
            <p class="text-slate-400 text-sm leading-relaxed">
                You do not have authorization to view this protected portal or access this restricted financial record.
            </p>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-[#F15A24] text-white font-bold text-xs hover:bg-orange-600 transition shadow-lg flex items-center justify-center gap-2">
                <i data-lucide="home" class="w-4 h-4"></i> Back to Safety
            </a>
            <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-900 border border-slate-700 text-slate-200 font-bold text-xs hover:bg-slate-800 transition flex items-center justify-center gap-2">
                <i data-lucide="log-in" class="w-4 h-4 text-sky-400"></i> Switch Account
            </a>
        </div>
    </div>
</div>
@endsection
