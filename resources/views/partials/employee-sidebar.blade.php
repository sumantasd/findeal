@php
    $emp = Auth::user()->employee;
@endphp

<div class="space-y-1 text-xs">
    <!-- Common Workspace Dashboard -->
    <a href="{{ route('employee.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('employee.dashboard') ? 'bg-[#F4511E] text-white shadow-md' : 'text-slate-200 hover:bg-[#064A78]' }}">
        <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
    </a>

    <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-black tracking-wider text-slate-400 border-t border-[#064A78]/60 mt-2">
        Core Operations
    </div>
    <a href="{{ route('employee.leads') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.leads*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="user-plus" class="w-4 h-4 text-sky-400"></i> Assigned Leads
    </a>
    <a href="{{ route('employee.applications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.applications*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="file-text" class="w-4 h-4 text-sky-400"></i> Loan Applications
    </a>
    <a href="{{ route('employee.documents') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.documents*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="file-check" class="w-4 h-4 text-amber-400"></i> Document Desk
    </a>
    <a href="{{ route('employee.followups') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.followups*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="calendar" class="w-4 h-4 text-amber-400"></i> Follow-ups
    </a>
    <a href="{{ route('employee.tasks') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.tasks*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="check-square" class="w-4 h-4 text-emerald-400"></i> My Tasks
    </a>
    <a href="{{ route('employee.customers') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.customers*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="users" class="w-4 h-4 text-sky-400"></i> Customers Directory
    </a>

    <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-black tracking-wider text-slate-400 border-t border-[#064A78]/60 mt-2">
        Work & Performance
    </div>
    <a href="{{ route('employee.attendance') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.attendance*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="clock" class="w-4 h-4 text-purple-400"></i> Attendance & Work Log
    </a>
    <a href="{{ route('employee.performance') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.performance*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="bar-chart-2" class="w-4 h-4 text-indigo-400"></i> Performance & Goals
    </a>
    <a href="{{ route('employee.notifications') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.notifications*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="bell" class="w-4 h-4 text-amber-400"></i> Notifications
    </a>

    <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-black tracking-wider text-slate-400 border-t border-[#064A78]/60 mt-2">
        Account & Security
    </div>
    <a href="{{ route('employee.profile') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.profile*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="user" class="w-4 h-4 text-slate-400"></i> My Profile
    </a>
    <a href="{{ route('employee.security') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('employee.security*') ? 'bg-[#064A78] text-white font-bold' : 'text-slate-300 hover:bg-[#064A78]/50' }}">
        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-400"></i> Security Settings
    </a>
</div>
