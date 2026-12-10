@extends('layouts.portal')

@section('portal_title', 'General Configuration - FINDEAL Central Admin')
@section('page_title', 'Platform General & Infrastructure Configuration')

@section('portal_content')
<div class="space-y-6" x-data="{ activeTab: 'website' }">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#06345B]/10 text-[#06345B]">
                    System Architecture
                </span>
                <span class="flex items-center gap-1 text-xs text-emerald-600 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Dynamic Key-Value Storage
                </span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45] mt-1">General Configuration</h1>
            <p class="text-sm text-[#64748B] mt-0.5">Centralized management of website metadata, verified company contact details, branding assets, and SMTP email gateways.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-xs font-bold text-[#172B45] border border-[#E8EDF3]">
                Environment: <span class="text-[#F4511E] uppercase">{{ config('app.env') }}</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold space-y-1">
            @foreach($errors->all() as $err)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600"></i>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 border-b border-[#E8EDF3] bg-white p-2 rounded-2xl shadow-xs overflow-x-auto">
        <button @click="activeTab = 'website'" 
                :class="activeTab === 'website' ? 'bg-[#06345B] text-white shadow-xs font-bold' : 'text-[#64748B] hover:text-[#172B45] font-semibold'"
                class="px-4 py-2 text-xs rounded-xl transition flex items-center gap-2 whitespace-nowrap">
            <i data-lucide="globe" class="w-4 h-4"></i> Website & Localization
        </button>
        <button @click="activeTab = 'company'" 
                :class="activeTab === 'company' ? 'bg-[#06345B] text-white shadow-xs font-bold' : 'text-[#64748B] hover:text-[#172B45] font-semibold'"
                class="px-4 py-2 text-xs rounded-xl transition flex items-center gap-2 whitespace-nowrap">
            <i data-lucide="building" class="w-4 h-4"></i> Company Information
        </button>
        <button @click="activeTab = 'branding'" 
                :class="activeTab === 'branding' ? 'bg-[#06345B] text-white shadow-xs font-bold' : 'text-[#64748B] hover:text-[#172B45] font-semibold'"
                class="px-4 py-2 text-xs rounded-xl transition flex items-center gap-2 whitespace-nowrap">
            <i data-lucide="palette" class="w-4 h-4"></i> Branding & Appearance
        </button>
        <button @click="activeTab = 'smtp'" 
                :class="activeTab === 'smtp' ? 'bg-[#06345B] text-white shadow-xs font-bold' : 'text-[#64748B] hover:text-[#172B45] font-semibold'"
                class="px-4 py-2 text-xs rounded-xl transition flex items-center gap-2 whitespace-nowrap">
            <i data-lucide="mail" class="w-4 h-4"></i> SMTP Mail Gateway
        </button>
    </div>

    <!-- TAB 1: WEBSITE & LOCALIZATION -->
    <div x-show="activeTab === 'website'" x-cloak>
        <form action="{{ route('admin.settings.configuration.save') }}" method="POST" class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-6">
            @csrf
            <input type="hidden" name="_group" value="general">
            
            <div class="border-b border-[#E8EDF3] pb-4">
                <h3 class="text-base font-extrabold text-[#172B45]">Website Identity & Locale</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Configure platform branding title, base URLs, timezone and currency standards.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Platform Name</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'FINDEAL' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Platform Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? 'Find the Right Financial Solution' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Platform URL</label>
                    <input type="url" name="site_url" value="{{ $settings['site_url'] ?? config('app.url') }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Default Timezone</label>
                    <input type="text" name="default_timezone" value="{{ $settings['default_timezone'] ?? 'Asia/Kolkata' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Date Format</label>
                    <input type="text" name="date_format" value="{{ $settings['date_format'] ?? 'd M, Y' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-[#172B45] mb-1">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? '₹' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#172B45] mb-1">Currency Code</label>
                        <input type="text" name="currency_code" value="{{ $settings['currency_code'] ?? 'INR' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Customer Minimum Monthly Income (₹)</label>
                    <input type="number" name="customer_min_monthly_income" min="1000" step="500"
                           value="{{ $settings['customer_min_monthly_income'] ?? '15000' }}"
                           class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                    <p class="text-[11px] text-slate-400 mt-1">Minimum net monthly income required on Customer Loan Applications.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Customer Employment Type Options (One per line)</label>
                    <textarea name="customer_employment_types" rows="4"
                              class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">{{ $settings['customer_employment_types'] ?? "Salaried\nSelf-Employed Professional\nSelf-Employed Business\nContractor / Consultant" }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-[#E8EDF3]">
                <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save Website Settings
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: COMPANY INFORMATION -->
    <div x-show="activeTab === 'company'" x-cloak>
        <form action="{{ route('admin.settings.configuration.save') }}" method="POST" class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-6">
            @csrf
            <input type="hidden" name="_group" value="general">
            
            <div class="border-b border-[#E8EDF3] pb-4">
                <h3 class="text-base font-extrabold text-[#172B45]">Verified Company Information</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Corporate entity records, registered addresses, and statutory contact points.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Customer Support Email</label>
                    <input type="email" name="support_email" value="{{ $settings['support_email'] ?? 'info@findeal.in' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">General Inquiries Email</label>
                    <input type="email" name="info_email" value="{{ $settings['info_email'] ?? 'info@findeal.in' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Support Phone Helpline</label>
                    <input type="text" name="support_phone" value="{{ $settings['support_phone'] ?? '+91 98002 10503' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Company CIN / Registration No</label>
                    <input type="text" name="company_cin" value="{{ $settings['company_cin'] ?? 'U65999WB2026PTC123456' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Registered Corporate Office Address</label>
                    <textarea name="registered_office" rows="2" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">{{ $settings['registered_office'] ?? '1st Floor, Spencer Plaza, Burdwan Road, Siliguri – 734001, West Bengal, India.' }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-[#E8EDF3]">
                <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save Company Details
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 3: BRANDING & APPEARANCE -->
    <div x-show="activeTab === 'branding'" x-cloak>
        <form action="{{ route('admin.settings.configuration.save') }}" method="POST" class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-6">
            @csrf
            <input type="hidden" name="_group" value="branding">
            
            <div class="border-b border-[#E8EDF3] pb-4">
                <h3 class="text-base font-extrabold text-[#172B45]">Branding Assets & Styling</h3>
                <p class="text-xs text-[#64748B] mt-0.5">Asset paths for public header logo, admin console emblem, and footer descriptions.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Website Logo Path</label>
                    <input type="text" name="site_logo" value="{{ $settings['site_logo'] ?? '/images/findeal-official-logo.jpg' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Admin Panel Logo Path</label>
                    <input type="text" name="admin_logo" value="{{ $settings['admin_logo'] ?? '/images/findeal-official-logo.jpg' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Favicon Path</label>
                    <input type="text" name="site_favicon" value="{{ $settings['site_favicon'] ?? '/images/findeal_logo.png' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Logo Alt Text</label>
                    <input type="text" name="logo_alt_text" value="{{ $settings['logo_alt_text'] ?? 'FINDEAL Official Logo' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Footer Description</label>
                    <textarea name="footer_description" rows="2" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">{{ $settings['footer_description'] ?? 'FINDEAL is a financial product discovery and assistance platform helping individuals and businesses explore loan options, eligibility criteria, documentation, and partner opportunities.' }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-[#E8EDF3]">
                <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save Branding Assets
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 4: SMTP EMAIL GATEWAY -->
    <div x-show="activeTab === 'smtp'" x-cloak>
        <form action="{{ route('admin.settings.configuration.save') }}" method="POST" class="bg-white p-6 rounded-2xl border border-[#E8EDF3] shadow-xs space-y-6">
            @csrf
            <input type="hidden" name="_group" value="email">
            
            <div class="border-b border-[#E8EDF3] pb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-[#172B45]">SMTP Mail Gateway Configuration</h3>
                    <p class="text-xs text-[#64748B] mt-0.5">Parameters for automated transactional emails, commission notices, and password reset dispatches.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Protected Credentials
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Mail Driver</label>
                    <input type="text" name="mail_mailer" value="{{ $settings['mail_mailer'] ?? 'smtp' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">SMTP Host</label>
                    <input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? 'smtp.mailtrap.io' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">SMTP Port</label>
                    <input type="number" name="mail_port" value="{{ $settings['mail_port'] ?? '2525' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">SMTP Username</label>
                    <input type="text" name="mail_username" value="{{ $settings['mail_username'] ?? 'findeal_smtp_user' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">SMTP Password</label>
                    <input type="password" name="mail_password" value="" placeholder="•••••••••••••••• (Leave blank to keep existing)" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Encryption Mode</label>
                    <select name="mail_encryption" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none bg-white">
                        <option value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="" {{ empty($settings['mail_encryption']) ? 'selected' : '' }}>None</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Sender Email (From)</label>
                    <input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? 'notifications@findeal.in' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172B45] mb-1">Sender Display Name</label>
                    <input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? 'FINDEAL Platform' }}" class="w-full px-4 py-2 text-xs rounded-xl border border-[#E8EDF3] focus:border-[#F4511E] outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-[#E8EDF3]">
                <button type="submit" class="px-6 py-2.5 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl transition flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Save SMTP Configuration
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
