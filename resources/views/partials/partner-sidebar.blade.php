<!-- FINDEAL Partner Portal Sidebar Navigation -->
@php
    $isOperationalPartnerApproved = Auth::user()?->partner?->isOperationalApproved() ?? false;
@endphp
<div class="space-y-1 text-xs">

    @if(!$isOperationalPartnerApproved)
        <div class="px-3 py-2 mb-2 rounded-xl bg-amber-500/15 border border-amber-400/30 text-amber-200 text-[11px] font-bold">
            Application Under Review
        </div>

        <a href="{{ route('partner.application-status') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.application-status') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <i data-lucide="clock" class="w-4 h-4 text-[#F4511E]"></i>
            <span>Application Status</span>
        </a>
    @else
        <!-- 1. Dashboard -->
        <a href="{{ route('partner.dashboard') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.dashboard') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#F4511E]"></i>
            <span>Dashboard</span>
        </a>

    <!-- Section Header: LEADS -->
    <div class="pt-4 pb-1 px-3 text-[10px] font-black text-slate-400 uppercase tracking-wider">
        Leads Management
    </div>

    <a href="{{ route('partner.leads') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.leads*') && !request()->routeIs('partner.followups*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="users" class="w-4 h-4 text-emerald-400"></i>
        <span>My Leads</span>
    </a>

    <a href="{{ route('partner.followups') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.followups*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="calendar-clock" class="w-4 h-4 text-amber-400"></i>
        <span>Follow-ups</span>
    </a>

    <!-- Section Header: APPLICATIONS -->
    <div class="pt-4 pb-1 px-3 text-[10px] font-black text-slate-400 uppercase tracking-wider">
        Loan Applications
    </div>

    <a href="{{ route('partner.applications') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.applications') || request()->routeIs('partner.applications.show') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="file-text" class="w-4 h-4 text-sky-400"></i>
        <span>My Applications</span>
    </a>

    <a href="{{ route('partner.applications.apply') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.applications.apply') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="plus-circle" class="w-4 h-4 text-emerald-400"></i>
        <span>New Loan Application</span>
    </a>

    <!-- Section Header: EARNINGS -->
    <div class="pt-4 pb-1 px-3 text-[10px] font-black text-slate-400 uppercase tracking-wider">
        Earnings & Payouts
    </div>

    <a href="{{ route('partner.commissions') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.commissions') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="dollar-sign" class="w-4 h-4 text-emerald-400"></i>
        <span>Commission Ledger</span>
    </a>

    <a href="{{ route('partner.payouts') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.payouts*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="wallet" class="w-4 h-4 text-amber-400"></i>
        <span>Payout Requests</span>
    </a>

    <!-- Section Header: ACCOUNT -->
    <div class="pt-4 pb-1 px-3 text-[10px] font-black text-slate-400 uppercase tracking-wider">
        My Account
    </div>

    <a href="{{ route('partner.profile') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.profile') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="user-check" class="w-4 h-4 text-indigo-400"></i>
        <span>My Profile</span>
    </a>

    <a href="{{ route('partner.kyc') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.kyc*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="shield-check" class="w-4 h-4 text-purple-400"></i>
        <span>Partner KYC</span>
    </a>
    @endif

    @if(!$isOperationalPartnerApproved)
        <div class="pt-4 pb-1 px-3 text-[10px] font-black text-slate-400 uppercase tracking-wider">
            My Account
        </div>
        <a href="{{ route('partner.profile') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.profile') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <i data-lucide="user-check" class="w-4 h-4 text-indigo-400"></i>
            <span>My Profile</span>
        </a>
    @endif

    <!-- Section Header: SUPPORT -->
    <div class="pt-4 pb-1 px-3 text-[10px] font-black text-slate-400 uppercase tracking-wider">
        Help & Support
    </div>

    <a href="{{ route('partner.support') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.support*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="help-circle" class="w-4 h-4 text-teal-400"></i>
        <span>Support Tickets</span>
    </a>

    <a href="{{ route('partner.notifications') }}" 
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('partner.notifications') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
        <i data-lucide="bell" class="w-4 h-4 text-amber-400"></i>
        <span>Notifications</span>
    </a>

</div>
