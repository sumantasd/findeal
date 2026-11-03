@php
    $emp = Auth::user()->employee;
    $designation = strtolower($emp?->designation ?? '');
    $department = strtolower($emp?->department ?? '');
    $email = Auth::user()->email;

    $isManager = str_contains($designation, 'manager') || str_contains($department, 'loan') || $email === 'qa.loanmanager@findeal.in';
    $isVerification = str_contains($designation, 'verification') || str_contains($department, 'verification') || $email === 'qa.verification@findeal.in';
    $isFinance = str_contains($designation, 'account') || str_contains($designation, 'finance') || str_contains($department, 'finance') || $email === 'qa.accounts@findeal.in';
@endphp

<div class="space-y-1 text-xs">
    <!-- Common Workspace Dashboard -->
    <a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('employee.dashboard') ? 'bg-emerald-600 text-white shadow-md' : 'text-slate-200 hover:bg-[#064A78]' }}">
        <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#F4511E]"></i> Operations Overview
    </a>

    <!-- LOAN MANAGER MENU ITEMS -->
    @if($isManager || Auth::user()->isAdmin())
        <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-black tracking-wider text-slate-400 border-t border-[#064A78]/60 mt-2">
            Loan Operations
        </div>
        <a href="{{ route('employee.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.leads') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="user-plus" class="w-4 h-4 text-sky-400"></i> Assigned Leads Queue
        </a>
        <a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.applications*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="file-text" class="w-4 h-4 text-sky-400"></i> Applications Queue
        </a>
        <a href="{{ route('admin.leads.customers') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.leads.customers*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="users" class="w-4 h-4 text-sky-400"></i> Customers Directory
        </a>
        <a href="{{ route('admin.leads.assignment') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.leads.assignment*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="git-pull-request" class="w-4 h-4 text-sky-400"></i> Lead Assignment
        </a>
        <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.products*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="package" class="w-4 h-4 text-sky-400"></i> Loan Products
        </a>
        <a href="{{ route('admin.lenders.mapping') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.lenders.mapping*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="building-2" class="w-4 h-4 text-sky-400"></i> Lender Product Mapping
        </a>
        <a href="{{ route('admin.reports.loans') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.reports.loans*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="bar-chart-2" class="w-4 h-4 text-sky-400"></i> Loan Operational Reports
        </a>
    @endif

    <!-- VERIFICATION OFFICER MENU ITEMS -->
    @if($isVerification || Auth::user()->isAdmin())
        <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-black tracking-wider text-slate-400 border-t border-[#064A78]/60 mt-2">
            Verification & Audit Queue
        </div>
        <a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.applications*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="file-check" class="w-4 h-4 text-amber-400"></i> Assigned Applications Queue
        </a>
        <a href="{{ route('admin.loans.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.loans.documents*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="shield-check" class="w-4 h-4 text-amber-400"></i> Customer & Application Documents
        </a>
        <a href="{{ route('admin.loans.verification') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.loans.verification*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="check-square" class="w-4 h-4 text-amber-400"></i> KYC Verification Queue
        </a>
        <a href="{{ route('admin.leads.followups') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.leads.followups*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="calendar" class="w-4 h-4 text-amber-400"></i> Verification Follow-ups
        </a>
        <a href="{{ route('admin.reports.loans') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.reports.loans*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="bar-chart-3" class="w-4 h-4 text-amber-400"></i> Verification Metrics
        </a>
    @endif

    <!-- ACCOUNT OFFICER / FINANCE MENU ITEMS -->
    @if($isFinance || Auth::user()->isAdmin())
        <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-black tracking-wider text-slate-400 border-t border-[#064A78]/60 mt-2">
            Finance & Disbursement
        </div>
        <a href="{{ route('admin.finance.sanctions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.finance.sanctions*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="file-badge" class="w-4 h-4 text-emerald-400"></i> Sanction Letters & Ledger
        </a>
        <a href="{{ route('admin.finance.disbursements') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.finance.disbursements*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="banknote" class="w-4 h-4 text-emerald-400"></i> Loan Disbursements
        </a>
        <a href="{{ route('admin.finance.commission-rules') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.finance.commission-rules*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="percent" class="w-4 h-4 text-emerald-400"></i> Commission Rules
        </a>
        <a href="{{ route('admin.commissions') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.commissions*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i> Commission Approval Queue
        </a>
        <a href="{{ route('admin.finance.payouts') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.finance.payouts*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="arrow-down-right" class="w-4 h-4 text-emerald-400"></i> Agent Payout Requests
        </a>
        <a href="{{ route('admin.reports.financial') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('admin.reports.financial*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
            <i data-lucide="pie-chart" class="w-4 h-4 text-emerald-400"></i> Financial Ledger Reports
        </a>
    @endif
</div>
