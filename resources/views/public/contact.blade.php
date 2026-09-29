@extends('layouts.app')

@section('title', 'Contact Us - FINDEAL Support')

@section('content')
<div class="bg-slate-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-black">Contact FINDEAL</h1>
        <p class="text-slate-300 text-sm mt-1">We are here to assist with your loan applications, partnership inquiries, or general support.</p>
    </div>
</div>

<div class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-8 rounded-3xl border border-slate-200 space-y-6">
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase">Head Office</span>
                        <p class="font-extrabold text-slate-900 text-base mt-1">FINDEAL Tower, Financial District, Bandra Kurla Complex, Mumbai, Maharashtra 400051</p>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase">Toll-Free Helpline</span>
                        <p class="font-extrabold text-slate-900 text-lg mt-1">{{ \App\Models\Setting::get('header_phone', '+91 1800-123-4567') }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase">Support Email</span>
                        <p class="font-extrabold text-slate-900 text-base mt-1">{{ \App\Models\Setting::get('header_email', 'support@findeal.in') }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200">
                <h3 class="text-xl font-extrabold mb-6">Send Us a Message</h3>
                <form class="space-y-4" onsubmit="event.preventDefault(); alert('Thank you! Your message has been sent to FINDEAL support.');">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Your Name</label>
                            <input type="text" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Mobile Number</label>
                            <input type="tel" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Email Address</label>
                        <input type="email" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Message</label>
                        <textarea rows="4" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold"></textarea>
                    </div>
                    <button type="submit" class="px-8 py-3.5 rounded-xl gradient-emerald text-white font-extrabold text-sm shadow-md">
                        Submit Inquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
