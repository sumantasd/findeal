@extends('layouts.portal')

@section('portal_title', 'Email & SMS Gateway Status - FINDEAL Admin')
@section('page_title', 'Email & SMS Messaging Gateway Status')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Notification Gateway Status</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Integration status of SMTP mailer, SMS OTP gateway, and WhatsApp notification providers.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="font-extrabold text-[#06345B] text-sm">Transactional SMTP Email Gateway</span>
                <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-emerald-50 text-emerald-700">Configured (log)</span>
            </div>
            <p class="text-xs text-slate-500">Laravel Mailer configured via standard environment settings.</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <span class="font-extrabold text-[#06345B] text-sm">SMS & OTP Gateway</span>
                <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-amber-50 text-amber-700">Simulation Mode</span>
            </div>
            <p class="text-xs text-slate-500">SMS OTP carrier gateway is operating in secure simulation mode. No external credentials exposed.</p>
        </div>
    </div>
</div>
@endsection
