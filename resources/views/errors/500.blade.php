@extends('layouts.app')

@section('title', '500 - System Error | FINDEAL')

@section('content')
<div class="min-h-[70vh] bg-[#02182B] flex items-center justify-center px-4 py-20 relative overflow-hidden text-center text-white">
    <div class="max-w-md mx-auto relative z-10 space-y-6">
        <div class="w-20 h-20 rounded-3xl bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-amber-500 shadow-2xl">
            <i data-lucide="server-crash" class="w-10 h-10"></i>
        </div>

        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 font-black text-xs uppercase tracking-widest border border-amber-500/20">Error 500</span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">System Error</h1>
            <p class="text-slate-400 text-sm leading-relaxed">
                An unexpected system event occurred while processing your request. Our technical team has been notified.
            </p>
        </div>

        <div class="pt-4 flex items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl bg-[#F15A24] text-white font-bold text-xs hover:bg-orange-600 transition shadow-lg flex items-center justify-center gap-2">
                <i data-lucide="home" class="w-4 h-4"></i> Back to Homepage
            </a>
        </div>
    </div>
</div>
@endsection
