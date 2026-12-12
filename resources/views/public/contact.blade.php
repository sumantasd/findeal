@extends('layouts.app')

@section('title', $cmsPage?->meta_title ?: 'Contact Us - FINDEAL')
@section('meta_description', $cmsPage?->meta_description ?: 'Have questions about loan eligibility, partner onboarding, or ongoing applications? Our dedicated team is here to assist you across India.')
@if(!empty($cmsPage?->meta_keywords))
    @section('meta_keywords', $cmsPage->meta_keywords)
@endif

@section('content')
<div class="bg-[#06345B] text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <span class="text-xs font-extrabold text-[#FF6500] uppercase tracking-widest">Get in Touch</span>
        <h1 class="text-4xl font-black">{{ $sections['main_heading'] ?? 'Contact FINDEAL Financial Services' }}</h1>
        <p class="text-slate-300 max-w-2xl mx-auto">{{ $sections['subtitle'] ?? 'Have questions about loan eligibility, partner onboarding, or ongoing applications? Our dedicated team is here to assist you across India.' }}</p>
    </div>
</div>

@include('partials.cms-page-extras')

<div class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-8 rounded-3xl border border-slate-200 space-y-6 shadow-xs">
                    <div>
                        <span class="text-xs font-bold text-[#F4511E] uppercase tracking-wider">Official Helpline</span>
                        <div class="space-y-1.5 mt-2">
                            <a href="tel:+919800210503" class="block font-extrabold text-[#06345B] hover:text-[#F4511E] text-lg transition">+91 98002 10503</a>
                            <a href="tel:+917679096826" class="block font-extrabold text-[#06345B] hover:text-[#F4511E] text-lg transition">+91 76790 96826</a>
                        </div>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-[#F4511E] uppercase tracking-wider">Email Address</span>
                        <a href="mailto:info@findeal.in" class="block font-extrabold text-[#06345B] hover:text-[#F4511E] text-base mt-1 transition">info@findeal.in</a>
                    </div>
                    <div class="pt-4 border-t border-slate-100 text-xs text-slate-600 leading-relaxed">
                        <strong class="text-[#06345B] block mb-1">Digital Assistance Hours</strong>
                        Monday to Saturday, 9:30 AM – 6:30 PM IST. Pan-India digital support for borrowers and FINDEAL Franchise Partners.
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-xs">
                <h3 class="text-xl font-black text-[#06345B] mb-6">Send Us a Message</h3>

                @if(session('success'))
                    <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold space-y-1">
                        @foreach($errors->all() as $err)
                            <div>&bull; {{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('public.contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Your Name *</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Enter full name"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 bg-white focus:outline-none focus:border-[#F4511E]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number *</label>
                            <div class="flex items-stretch">
                                <span class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-slate-300 bg-slate-100 text-xs font-black text-[#06345B] select-none">+91</span>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="10" inputmode="numeric" placeholder="10-digit mobile"
                                       class="w-full px-4 py-3 rounded-r-xl rounded-l-none border border-slate-300 text-sm font-semibold text-slate-900 bg-white focus:outline-none focus:border-[#F4511E]">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 bg-white focus:outline-none focus:border-[#F4511E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Message *</label>
                        <textarea name="message" rows="4" required placeholder="Tell us how we can assist you..."
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 bg-white focus:outline-none focus:border-[#F4511E]">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white font-black text-sm shadow-md transition cursor-pointer">
                        Submit Inquiry &rarr;
                    </button>
                </form>
            </div>
        </div>

        <!-- Pan-India Digital Service Coverage Map -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-xs">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F4511E]/10 text-[#F4511E] text-[11px] font-black uppercase tracking-wider">
                        Pan-India Network
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#06345B] leading-tight">
                        FINDEAL &ndash; Pan-India Digital Service Coverage
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Through our cloud-based loan facilitation platform and Authorized Franchise Partner network, FINDEAL delivers digital financial service coverage across North, East, West, Central, South, and North-East India.
                    </p>
                    <div class="grid grid-cols-2 gap-3 text-xs pt-2">
                        @foreach(['North India Hub', 'East & North-East', 'West India Hub', 'South India Hub'] as $region)
                            <div class="p-3 rounded-2xl bg-[#F4F7FB] border border-slate-200 flex items-center gap-2 font-bold text-[#06345B]">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#F4511E] shrink-0"></span>
                                <span>{{ $region }}</span>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-[11px] text-slate-400">
                        * Illustrative visualization of Pan-India digital service availability (not physical branch office locations).
                    </p>
                </div>

                <div class="lg:col-span-7">
                    <div class="relative rounded-3xl bg-gradient-to-br from-[#06345B] via-[#074171] to-[#04233F] p-2 sm:p-3 shadow-lg overflow-hidden">
                        <img src="{{ asset('images/findeal-pan-india-coverage.jpg') }}"
                             alt="Illustrative Pan-India digital financial service coverage network map for FINDEAL"
                             loading="lazy"
                             class="w-full h-auto rounded-2xl object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
