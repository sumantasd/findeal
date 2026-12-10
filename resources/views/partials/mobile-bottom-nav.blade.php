@php
    $authUser = Auth::user();
    $role = $authUser?->role ?? 'admin';
@endphp

<!-- Fixed Role-Aware Mobile Bottom Navigation Bar (App-Like Experience for < 768px) -->
<nav class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E8EDF3] md:hidden shadow-[0_-4px_20px_rgba(0,0,0,0.06)]"
     style="padding-bottom: env(safe-area-inset-bottom, 0px);"
     aria-label="Mobile Navigation">
    <div class="grid {{ $authUser?->isCustomer() ? 'grid-cols-4' : 'grid-cols-5' }} items-stretch h-16 max-w-lg mx-auto px-1">
        @if($authUser?->isPartner())
            @if(!$authUser->partner?->isOperationalApproved())
                <a href="{{ route('partner.application-status') }}"
                   class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ request()->routeIs('partner.application-status') ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                    <i data-lucide="clock" class="w-5 h-5 stroke-2"></i>
                    <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Status</span>
                </a>
                <a href="{{ route('partner.profile') }}"
                   class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ request()->routeIs('partner.profile') ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                    <i data-lucide="user" class="w-5 h-5 stroke-2"></i>
                    <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Profile</span>
                </a>
                <a href="{{ route('partner.support') }}"
                   class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ request()->routeIs('partner.support*') ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                    <i data-lucide="help-circle" class="w-5 h-5 stroke-2"></i>
                    <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Support</span>
                </a>
                <a href="{{ route('partner.notifications') }}"
                   class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ request()->routeIs('partner.notifications') ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                    <i data-lucide="bell" class="w-5 h-5 stroke-2"></i>
                    <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Alerts</span>
                </a>
                <button type="button"
                        @click="sidebarOpen = true"
                        class="h-full w-full flex flex-col items-center justify-center gap-1 text-slate-500 hover:text-slate-900 transition-all group focus:outline-none">
                    <i data-lucide="grid" class="w-5 h-5 stroke-2"></i>
                    <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">More</span>
                </button>
            @else
            <!-- PARTNER PORTAL 5-ACTION BOTTOM NAV -->
            @php
                $isHome = request()->routeIs('partner.dashboard*');
                $isLeads = request()->routeIs('partner.leads*') || request()->is('partner/leads*');
                $isApps = request()->routeIs('partner.applications*') || request()->is('partner/applications*');
                $isEarnings = request()->routeIs('partner.commissions*') || request()->routeIs('partner.payouts*') || request()->is('partner/commissions*') || request()->is('partner/payouts*');
            @endphp
            <!-- 1. Home -->
            <a href="{{ route('partner.dashboard') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isHome ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isHome)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="home" class="w-5 h-5 {{ $isHome ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Home</span>
            </a>

            <!-- 2. Leads -->
            <a href="{{ route('partner.leads') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isLeads ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isLeads)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="user-plus" class="w-5 h-5 {{ $isLeads ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Leads</span>
            </a>

            <!-- 3. Applications -->
            <a href="{{ route('partner.applications') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isApps ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isApps)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="file-text" class="w-5 h-5 {{ $isApps ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Apps</span>
            </a>

            <!-- 4. Earnings -->
            <a href="{{ route('partner.commissions') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isEarnings ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isEarnings)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="wallet" class="w-5 h-5 {{ $isEarnings ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Earnings</span>
            </a>

            <!-- 5. More (Drawer Trigger) -->
            <button type="button" 
                    @click="sidebarOpen = true" 
                    class="h-full w-full flex flex-col items-center justify-center gap-1 text-slate-500 hover:text-slate-900 transition-all group focus:outline-none"
                    :class="sidebarOpen ? 'text-[#F4511E]' : ''">
                <i data-lucide="grid" class="w-5 h-5 stroke-2 transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">More</span>
            </button>
            @endif

        @elseif($authUser?->isCustomer())
            <!-- CUSTOMER PORTAL 4-ACTION BOTTOM NAV -->
            @php
                $isHome = request()->routeIs('customer.dashboard*');
                $isApply = request()->routeIs('customer.apply*') || request()->is('customer/apply*');
                $isLoans = request()->routeIs('customer.applications*') || request()->is('customer/applications*');
                $isProfile = request()->routeIs('customer.profile*') || request()->is('customer/profile*') || request()->routeIs('customer.security*');
            @endphp
            <!-- 1. Home -->
            <a href="{{ route('customer.dashboard') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isHome ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isHome)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="home" class="w-5 h-5 {{ $isHome ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[64px]">Home</span>
            </a>

            <!-- 2. Apply -->
            <a href="{{ route('customer.apply') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isApply ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isApply)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="plus-circle" class="w-5 h-5 {{ $isApply ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[64px]">Apply</span>
            </a>

            <!-- 3. My Loans -->
            <a href="{{ route('customer.applications.index') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isLoans ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isLoans)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="file-text" class="w-5 h-5 {{ $isLoans ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[64px]">My Loans</span>
            </a>

            <!-- 4. Profile -->
            <a href="{{ route('customer.profile') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isProfile ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isProfile)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="user" class="w-5 h-5 {{ $isProfile ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[64px]">Profile</span>
            </a>

        @elseif($authUser?->isEmployee())
            <!-- EMPLOYEE PORTAL 5-ACTION BOTTOM NAV -->
            @php
                $isHome = request()->routeIs('employee.dashboard*');
                $isLeads = request()->routeIs('employee.leads*') || request()->is('employee/leads*');
                $isTasks = request()->routeIs('employee.tasks*') || request()->is('employee/tasks*');
                $isAttendance = request()->routeIs('employee.attendance*') || request()->is('employee/attendance*');
            @endphp
            <!-- 1. Home -->
            <a href="{{ route('employee.dashboard') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isHome ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isHome)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="home" class="w-5 h-5 {{ $isHome ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Home</span>
            </a>

            <!-- 2. Leads -->
            <a href="{{ route('employee.leads') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isLeads ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isLeads)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="user-plus" class="w-5 h-5 {{ $isLeads ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Leads</span>
            </a>

            <!-- 3. Tasks -->
            <a href="{{ route('employee.tasks') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isTasks ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isTasks)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="check-square" class="w-5 h-5 {{ $isTasks ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Tasks</span>
            </a>

            <!-- 4. Attendance -->
            <a href="{{ route('employee.attendance') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isAttendance ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isAttendance)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="calendar-check" class="w-5 h-5 {{ $isAttendance ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Attendance</span>
            </a>

            <!-- 5. More (Drawer Trigger) -->
            <button type="button" 
                    @click="sidebarOpen = true" 
                    class="h-full w-full flex flex-col items-center justify-center gap-1 text-slate-500 hover:text-slate-900 transition-all group focus:outline-none"
                    :class="sidebarOpen ? 'text-[#F4511E]' : ''">
                <i data-lucide="menu" class="w-5 h-5 stroke-2 transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">More</span>
            </button>

        @else
            <!-- ADMIN / SUPER ADMIN PORTAL 5-ACTION BOTTOM NAV -->
            @php
                $isHome = request()->routeIs('admin.dashboard*');
                $isLeads = request()->routeIs('admin.leads*') || request()->is('admin/leads*');
                $isApps = request()->routeIs('admin.applications*') || request()->routeIs('admin.loans.applications*') || request()->is('admin/applications*') || request()->is('admin/loans/applications*');
                $isReports = request()->routeIs('admin.reports*') || request()->is('admin/reports*');
            @endphp
            <!-- 1. Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isHome ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isHome)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="layout-dashboard" class="w-5 h-5 {{ $isHome ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Dashboard</span>
            </a>

            <!-- 2. Leads -->
            <a href="{{ route('admin.leads') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isLeads ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isLeads)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="user-plus" class="w-5 h-5 {{ $isLeads ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Leads</span>
            </a>

            <!-- 3. Applications -->
            <a href="{{ route('admin.applications') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isApps ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isApps)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="file-text" class="w-5 h-5 {{ $isApps ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Apps</span>
            </a>

            <!-- 4. Reports -->
            <a href="{{ route('admin.reports.loans') }}" 
               class="h-full w-full flex flex-col items-center justify-center gap-1 transition-all group relative {{ $isReports ? 'text-[#F4511E]' : 'text-slate-500 hover:text-slate-900' }}">
                @if($isReports)
                    <span class="absolute top-0 w-8 h-1 bg-[#F4511E] rounded-b-full"></span>
                @endif
                <i data-lucide="bar-chart-3" class="w-5 h-5 {{ $isReports ? 'stroke-[2.5]' : 'stroke-2' }} transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">Reports</span>
            </a>

            <!-- 5. More (Drawer Trigger) -->
            <button type="button" 
                    @click="sidebarOpen = true" 
                    class="h-full w-full flex flex-col items-center justify-center gap-1 text-slate-500 hover:text-slate-900 transition-all group focus:outline-none"
                    :class="sidebarOpen ? 'text-[#F4511E]' : ''">
                <i data-lucide="menu" class="w-5 h-5 stroke-2 transition-transform group-active:scale-90"></i>
                <span class="text-[10px] font-bold tracking-tight truncate max-w-[58px]">More</span>
            </button>
        @endif
    </div>
</nav>

