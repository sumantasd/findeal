@extends('layouts.app')

@section('title', '404 - Page Not Found | FINDEAL')

@section('content')
<div class="min-h-[70vh] bg-[#02182B] flex items-center justify-center px-4 py-20 relative overflow-hidden text-center text-white">
    <!-- Subtle Background Graphic -->
    <div class="absolute inset-0 pointer-events-none opacity-10 flex items-center justify-center">
        <span class="text-[300px] font-black tracking-widest text-slate-500 select-none">404</span>
    </div>

    <div class="max-w-md mx-auto relative z-10 space-y-6">
        <div class="w-20 h-20 rounded-3xl bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-[#F15A24] shadow-2xl">
            <i data-lucide="compass" class="w-10 h-10 animate-spin-slow"></i>
        </div>

        <div class="space-y-2">
            <span class="inline-block px-3 py-1 rounded-full bg-orange-500/10 text-[#F15A24] font-black text-xs uppercase tracking-widest border border-orange-500/20">Error 404</span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Page Not Found</h1>
            <p class="text-slate-400 text-sm leading-relaxed">
                The financial resource or page you are looking for does not exist, has been removed, or is temporarily unavailable.
            </p>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-[#F15A24] text-white font-bold text-xs hover:bg-orange-600 transition shadow-lg flex items-center justify-center gap-2">
                <i data-lucide="home" class="w-4 h-4"></i> Return to Homepage
            </a>
            <a href="{{ route('public.compare') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-900 border border-slate-700 text-slate-200 font-bold text-xs hover:bg-slate-800 transition flex items-center justify-center gap-2">
                <i data-lucide="search" class="w-4 h-4 text-sky-400"></i> Compare Loans
            </a>
        </div>
    </div>
</div>
@endsection
