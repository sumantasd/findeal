<!-- FINDEAL Central Admin Sidebar Navigation -->
<div x-data="{ 
    openMenu: '{{ 
        request()->routeIs('admin.dashboard*') ? 'dashboard' : (
        request()->routeIs('admin.cms*') ? 'website' : (
        request()->routeIs('admin.users*') ? 'users' : (
        request()->routeIs('admin.agents*') ? 'agents' : (
        request()->routeIs('admin.leads*') ? 'leads' : (
        request()->routeIs('admin.loans*') || request()->routeIs('admin.applications*') || request()->routeIs('admin.products*') ? 'loans' : (
        request()->routeIs('admin.lenders*') ? 'lenders' : (
        request()->routeIs('admin.operations*') ? 'operations' : (
        request()->routeIs('admin.commissions*') || request()->routeIs('admin.finance*') ? 'finance' : (
        request()->routeIs('admin.staff*') ? 'staff' : (
        request()->routeIs('admin.reports*') ? 'reports' : (
        request()->routeIs('admin.support*') ? 'support' : (
        request()->routeIs('admin.audit*') ? 'audit' : (
        request()->routeIs('admin.settings*') ? 'settings' : 'dashboard')))))))))))))
    }}' 
}" class="space-y-1 text-xs">

    <!-- 1. Dashboard -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'dashboard' ? '' : 'dashboard')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.dashboard*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#F4511E]"></i>
                <span>1. Dashboard</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'dashboard' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'dashboard'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.dashboard') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.dashboard') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Overview</a>
            <a href="{{ route('admin.dashboard.kpis') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.dashboard.kpis') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">KPIs</a>
            <a href="{{ route('admin.dashboard.activities') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.dashboard.activities') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Recent Activities</a>
            <a href="{{ route('admin.dashboard.tasks') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.dashboard.tasks') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Pending Tasks</a>
        </div>
    </div>

    <!-- 2. Website Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'website' ? '' : 'website')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.cms*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="globe" class="w-4 h-4 text-[#F4511E]"></i>
                <span>2. Website Management</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'website' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'website'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.cms.homepage') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.homepage*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Homepage CMS</a>
            <a href="{{ route('admin.cms.pages') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.pages*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Pages</a>
            <a href="{{ route('admin.cms.navigation') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.navigation*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Navigation</a>
            <a href="{{ route('admin.cms.media') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.media*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Media Library</a>
            <a href="{{ route('admin.cms.footer') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.footer*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Footer</a>
            <a href="{{ route('admin.cms.seo') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.seo*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">SEO</a>
            <a href="{{ route('admin.cms.settings') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.cms.settings*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Global Settings</a>
        </div>
    </div>

    <!-- 3. User & Access Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'users' ? '' : 'users')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.users*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="users" class="w-4 h-4 text-[#F4511E]"></i>
                <span>3. User & Access</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'users' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'users'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.users') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.users') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">All Users</a>
            <a href="{{ route('admin.users.roles') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.users.roles*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Roles & Permissions</a>
            <a href="{{ route('admin.users.activity') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.users.activity*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Login Activity</a>
        </div>
    </div>

    <!-- 4. Agent / DSA Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'agents' ? '' : 'agents')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.agents*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="user-check" class="w-4 h-4 text-[#F4511E]"></i>
                <span>4. Agent / DSA</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'agents' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'agents'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.agents.registrations') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.agents.registrations*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Registrations</a>
            <a href="{{ route('admin.agents.kyc') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.agents.kyc*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">KYC Records</a>
            <a href="{{ route('admin.agents.verification') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.agents.verification*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Verification Queue</a>
            <a href="{{ route('admin.agents.active') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.agents.active*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Active Agents</a>
            <a href="{{ route('admin.agents.suspended') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.agents.suspended*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Suspended Agents</a>
        </div>
    </div>

    <!-- 5. Leads & Customers -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'leads' ? '' : 'leads')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.leads*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F4511E]"></i>
                <span>5. Leads & Customers</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'leads' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'leads'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.leads.website') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.leads.website*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Website Leads</a>
            <a href="{{ route('admin.leads.agent') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.leads.agent*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Agent Leads</a>
            <a href="{{ route('admin.leads.customers') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.leads.customers*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Customers Directory</a>
            <a href="{{ route('admin.leads.assignment') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.leads.assignment*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Lead Assignment</a>
            <a href="{{ route('admin.leads.followups') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.leads.followups*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Follow-ups</a>
        </div>
    </div>

    <!-- 6. Loan Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'loans' ? '' : 'loans')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ (request()->routeIs('admin.loans*') || request()->routeIs('admin.applications*') || request()->routeIs('admin.products*')) ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="file-text" class="w-4 h-4 text-[#F4511E]"></i>
                <span>6. Loan Management</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'loans' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'loans'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.applications') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.applications*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Applications</a>
            <a href="{{ route('admin.products') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.products*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Loan Products</a>
            <a href="{{ route('admin.loans.documents') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.loans.documents*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Documents</a>
            <a href="{{ route('admin.loans.verification') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.loans.verification*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Verification Queue</a>
            <a href="{{ route('admin.loans.queries') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.loans.queries*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Queries & Support</a>
            <a href="{{ route('admin.loans.timeline') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.loans.timeline*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Status Timeline</a>
        </div>
    </div>

    <!-- 7. Bank & NBFC Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'lenders' ? '' : 'lenders')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.lenders*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="building-2" class="w-4 h-4 text-[#F4511E]"></i>
                <span>7. Bank & NBFC</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'lenders' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'lenders'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.lenders') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.lenders') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Lenders Directory</a>
            <a href="{{ route('admin.lenders.schemes') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.lenders.schemes*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Loan Schemes</a>
            <a href="{{ route('admin.lenders.mapping') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.lenders.mapping*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Product Mapping</a>
            <a href="{{ route('admin.lenders.processing') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.lenders.processing*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Processing Tracking</a>
        </div>
    </div>

    <!-- 8. Operations Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'operations' ? '' : 'operations')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.operations*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="layers" class="w-4 h-4 text-[#F4511E]"></i>
                <span>8. Operations</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'operations' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'operations'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.operations.assignment') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.operations.assignment*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Staff Assignment</a>
            <a href="{{ route('admin.operations.tasks') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.operations.tasks*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Task Queue</a>
            <a href="{{ route('admin.operations.priorities') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.operations.priorities*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Priorities</a>
            <a href="{{ route('admin.operations.workflow') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.operations.workflow*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Processing Workflow</a>
        </div>
    </div>

    <!-- 9. Disbursement & Finance -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'finance' ? '' : 'finance')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ (request()->routeIs('admin.finance*') || request()->routeIs('admin.commissions*')) ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="wallet" class="w-4 h-4 text-[#F4511E]"></i>
                <span>9. Disbursement & Finance</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'finance' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'finance'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.finance.sanctions') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.finance.sanctions*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Sanctions</a>
            <a href="{{ route('admin.finance.disbursements') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.finance.disbursements*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Disbursements</a>
            <a href="{{ route('admin.finance.commission-rules') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.finance.commission-rules*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Commission Rules</a>
            <a href="{{ route('admin.commissions') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.commissions*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Commission Approval</a>
            <a href="{{ route('admin.finance.payouts') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.finance.payouts*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Agent Payouts</a>
        </div>
    </div>

    <!-- 10. Staff Management -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'staff' ? '' : 'staff')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.staff*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="briefcase" class="w-4 h-4 text-[#F4511E]"></i>
                <span>10. Staff Management</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'staff' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'staff'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.staff.accounts') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.staff.accounts*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Staff Accounts</a>
            <a href="{{ route('admin.staff.departments') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.staff.departments*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Departments / Roles</a>
            <a href="{{ route('admin.staff.workload') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.staff.workload*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Workload Tracker</a>
            <a href="{{ route('admin.staff.performance') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.staff.performance*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Performance</a>
        </div>
    </div>

    <!-- 11. Reports & Analytics -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'reports' ? '' : 'reports')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.reports*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#F4511E]"></i>
                <span>11. Reports & Analytics</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'reports' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'reports'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.reports.loans') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.reports.loans*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Loan Reports</a>
            <a href="{{ route('admin.reports.agents') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.reports.agents*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Agent Reports</a>
            <a href="{{ route('admin.reports.staff') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.reports.staff*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Staff Reports</a>
            <a href="{{ route('admin.reports.financial') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.reports.financial*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Financial Reports</a>
            <a href="{{ route('admin.reports.exports') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.reports.exports*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Data Exports</a>
        </div>
    </div>

    <!-- 12. Notifications & Support -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'support' ? '' : 'support')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.support*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="headphones" class="w-4 h-4 text-[#F4511E]"></i>
                <span>12. Notifications & Support</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'support' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'support'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.support.notifications') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.support.notifications*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Notifications</a>
            <a href="{{ route('admin.support.messaging-status') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.support.messaging-status*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Email / SMS Status</a>
            <a href="{{ route('admin.support.tickets') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.support.tickets*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Support Tickets</a>
        </div>
    </div>

    <!-- 13. Audit Logs -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'audit' ? '' : 'audit')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.audit*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="shield" class="w-4 h-4 text-[#F4511E]"></i>
                <span>13. Audit Logs</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'audit' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'audit'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.audit.admin-actions') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.audit.admin-actions*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Admin Actions</a>
            <a href="{{ route('admin.audit.status-changes') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.audit.status-changes*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Status Changes</a>
            <a href="{{ route('admin.audit.document-access') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.audit.document-access*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Document Access</a>
            <a href="{{ route('admin.audit.finance-activity') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.audit.finance-activity*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Finance Activity</a>
        </div>
    </div>

    <!-- 14. System Settings -->
    <div class="rounded-xl overflow-hidden">
        <button @click="openMenu = (openMenu === 'settings' ? '' : 'settings')" 
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-200 hover:bg-[#064A78]/50 {{ request()->routeIs('admin.settings*') ? 'bg-[#064A78] text-white font-bold' : 'font-semibold' }}">
            <div class="flex items-center gap-3">
                <i data-lucide="settings" class="w-4 h-4 text-[#F4511E]"></i>
                <span>14. System Settings</span>
            </div>
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenu === 'settings' ? 'rotate-180' : ''"></i>
        </button>
        <div x-show="openMenu === 'settings'" x-collapse class="pl-9 pr-2 py-1.5 space-y-1 bg-[#06345B]/60">
            <a href="{{ route('admin.settings.security') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.settings.security*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Security</a>
            <a href="{{ route('admin.settings.authentication') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.settings.authentication*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Authentication</a>
            <a href="{{ route('admin.settings.upload-rules') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.settings.upload-rules*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Upload Rules</a>
            <a href="{{ route('admin.settings.backup-status') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.settings.backup-status*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">Backup Status</a>
            <a href="{{ route('admin.settings.configuration') }}" class="block py-1.5 px-3 rounded-lg text-slate-300 hover:text-white hover:bg-[#064A78]/30 {{ request()->routeIs('admin.settings.configuration*') ? 'text-[#F4511E] font-bold bg-[#064A78]/40' : '' }}">App Configuration</a>
        </div>
    </div>

</div>
