<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('portal_title', 'FINDEAL Admin')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS, Alpine.js Collapse Plugin, Alpine.js Core & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <link rel="icon" href="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_favicon'), 'images/findeal_logo.png') }}" type="image/png">
    
    <style>
        [x-cloak] { display: none !important; }
        
        :root {
            --fd-sidebar-bg: #0B0F19;
            --fd-sidebar-card: #111827;
            --fd-sidebar-border: #1E293B;
            --fd-sidebar-text: #94A3B8;
            --fd-sidebar-hover: #1E293B;
            --fd-orange: #F4511E;
            --fd-orange-hover: #E64A19;
            --fd-navy: #06345B;
            --fd-text-main: #172B45;
            --fd-text-muted: #64748B;
            --fd-border: #E8EDF3;
            --fd-bg: #F5F7FA;
            --fd-card: #FFFFFF;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--fd-bg); 
            color: var(--fd-text-main); 
            -webkit-font-smoothing: antialiased;
        }

        /* Subtle scrollbars */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        #admin-sidebar-container::-webkit-scrollbar {
            width: 4px;
        }
        #admin-sidebar-container::-webkit-scrollbar-track {
            background: transparent;
        }
        #admin-sidebar-container::-webkit-scrollbar-thumb {
            background: #1E293B;
            border-radius: 4px;
        }
        #admin-sidebar-container::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }

        /* Global Enterprise Design System Overrides */
        .bg-findeal-navy { background-color: #06345B; }
        .bg-findeal-blue { background-color: #064A78; }
        .bg-findeal-orange { background-color: #F4511E; }
        .text-findeal-navy { color: #06345B; }
        .text-findeal-blue { color: #064A78; }
        .text-findeal-orange { color: #F4511E; }

        /* Unified Card Styles */
        .admin-card {
            background-color: #FFFFFF;
            border: 1px solid #E8EDF3;
            border-radius: 1.25rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03);
            transition: all 0.2s ease;
        }

        /* Unified Table System */
        table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        thead tr {
            background-color: #F8FAFC !important;
            border-bottom: 1px solid #E8EDF3 !important;
        }
        thead th {
            color: #64748B !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 12px 16px !important;
        }
        tbody tr {
            border-bottom: 1px solid #F1F5F9 !important;
            transition: background-color 0.15s ease !important;
        }
        tbody tr:hover {
            background-color: #F8FAFC !important;
        }
        tbody td {
            padding: 13px 16px !important;
            font-size: 12px !important;
            color: #172B45 !important;
            vertical-align: middle !important;
        }

        /* Unified Form Inputs */
        input[type="text"], input[type="email"], input[type="password"], 
        input[type="number"], input[type="date"], input[type="url"],
        input[type="tel"], input[type="search"], input[type="time"],
        select, textarea {
            border: 1px solid #CBD5E1 !important;
            border-radius: 0.75rem !important;
            font-size: 13px !important;
            line-height: 1.4 !important;
            color: #0F172A !important;
            background-color: #F8FAFC !important;
            padding: 0.55rem 0.85rem !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease !important;
        }
        input[class*="pl-"], select[class*="pl-"], textarea[class*="pl-"] {
            padding-left: 2.5rem !important;
        }
        input::placeholder, textarea::placeholder {
            color: #94A3B8 !important;
            opacity: 1 !important;
        }
        input:disabled, select:disabled, textarea:disabled,
        input[readonly], textarea[readonly] {
            background-color: #F1F5F9 !important;
            color: #64748B !important;
            border-color: #E2E8F0 !important;
            cursor: not-allowed !important;
        }
        @media (max-width: 767px) {
            input[type="text"], input[type="email"], input[type="password"], 
            input[type="number"], input[type="date"], input[type="url"],
            input[type="tel"], input[type="search"], input[type="time"],
            select, textarea {
                font-size: 16px !important; /* Prevents auto-zoom in mobile Safari */
            }
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus, 
        input[type="number"]:focus, input[type="date"]:focus, input[type="url"]:focus,
        input[type="tel"]:focus, input[type="search"]:focus, input[type="time"]:focus,
        select:focus, textarea:focus {
            outline: none !important;
            background-color: #FFFFFF !important;
            border-color: #F4511E !important;
            box-shadow: 0 0 0 3px rgba(244, 81, 30, 0.14) !important;
        }

        /* Unified Action Buttons */
        .btn-primary {
            background-color: #F4511E !important;
            color: #FFFFFF !important;
            border-radius: 0.75rem !important;
            font-weight: 700 !important;
            font-size: 12px !important;
            padding: 8px 16px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
            transition: all 0.15s ease !important;
        }
        .btn-primary:hover {
            background-color: #E64A19 !important;
            box-shadow: 0 2px 8px rgba(244, 81, 30, 0.3) !important;
        }

        /* Laravel Pagination Styling */
        nav[role="navigation"] span[aria-current="page"] > span {
            background-color: #F4511E !important;
            border-color: #F4511E !important;
            color: #FFFFFF !important;
            font-weight: 800 !important;
            border-radius: 0.5rem !important;
        }
        nav[role="navigation"] a {
            border-radius: 0.5rem !important;
            font-weight: 600 !important;
            color: #64748B !important;
            border-color: #E2E8F0 !important;
        }
        nav[role="navigation"] a:hover {
            color: #F4511E !important;
            border-color: #F4511E !important;
            background-color: #FFF7ED !important;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-[#F5F7FA] text-[#172B45] antialiased min-h-screen flex flex-col" 
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('findeal_sidebar_collapsed') === 'true', 
          profileDropdownOpen: false,
          searchQuery: '',
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('findeal_sidebar_collapsed', this.sidebarCollapsed);
              setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 60);
          }
      }"
      x-init="$watch('sidebarOpen', val => document.body.classList.toggle('overflow-hidden', val))">

    @php
        $authUser = Auth::user();
        $roleName = $authUser ? str_replace('_', ' ', $authUser->role) : 'User';
        $roleBadge = strtoupper($roleName);
        $portalName = match($authUser?->role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Executive Admin',
            'employee' => 'Staff Operations',
            'partner' => 'FINDEAL Partner',
            'customer' => 'Customer Portal',
            default => 'FINDEAL Admin',
        };
        $navNotificationRoute = $authUser?->isPartner() ? route('partner.notifications') : ($authUser?->isCustomer() ? (Route::has('customer.notifications') ? route('customer.notifications') : route('customer.support')) : route('admin.support.notifications'));
        $homeDashboardRoute = $authUser?->isPartner() ? route('partner.dashboard') : ($authUser?->isCustomer() ? route('customer.dashboard') : ($authUser?->isEmployee() ? route('employee.dashboard') : route('admin.dashboard')));
        $helpDeskRoute = $authUser?->isPartner() ? route('partner.support') : ($authUser?->isCustomer() ? route('customer.support') : route('admin.support.tickets'));
    @endphp

    <!-- ======================================================== -->
    <!-- 1. FIXED DESKTOP SIDEBAR (Premium Deep Black #0B0F19)     -->
    <!-- ======================================================== -->
    <aside id="admin-sidebar-aside" 
           class="fixed top-0 bottom-0 left-0 bg-[#0B0F19] text-slate-300 z-40 hidden md:flex flex-col justify-between border-r border-[#1E293B] shadow-2xl transition-all duration-300 ease-in-out select-none"
           :class="sidebarCollapsed ? 'w-20' : 'w-64'">
        
        <!-- Top Brand Header Area in Sidebar -->
        <div class="h-16 sm:h-[68px] border-b border-[#1E293B] px-4 flex items-center shrink-0 transition-all duration-300"
             :class="sidebarCollapsed ? 'justify-center' : 'justify-between'">
            
            <!-- Brand Logo in Expanded Mode -->
            <div x-show="!sidebarCollapsed" class="overflow-hidden">
                @include('partials.brand-header', ['theme' => 'dark'])
            </div>

            <!-- Compact Icon in Collapsed Mode -->
            <a href="{{ $homeDashboardRoute }}" 
               x-show="sidebarCollapsed" 
               class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#F4511E] to-[#E64A19] flex items-center justify-center text-white font-black shadow-[0_2px_8px_rgba(244,81,30,0.35)] shrink-0 hover:scale-105 transition-transform"
               title="{{ $portalName }} Dashboard">
                <i data-lucide="trending-up" class="w-5 h-5 text-white stroke-[2.5]"></i>
            </a>

            <!-- Collapse Toggle Icon Button in Sidebar Header -->
            <button @click="toggleCollapse()" 
                    x-show="!sidebarCollapsed"
                    class="p-1.5 rounded-lg text-slate-500 hover:text-white hover:bg-[#1E293B] transition focus:outline-none" 
                    title="Collapse sidebar">
                <i data-lucide="panel-left-close" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Independent Scrollable Navigation Container -->
        <div id="admin-sidebar-container" 
             class="flex-1 overflow-y-auto py-3.5 px-3 space-y-1 select-none"
             style="scrollbar-width: thin; scrollbar-color: #1E293B transparent;">
            @include('partials.sidebar')
        </div>

        <!-- Desktop Sidebar Bottom Version & User Summary -->
        <div class="p-3 border-t border-[#1E293B] shrink-0 bg-[#0B0F19]/90">
            <!-- Expanded Bottom Info -->
            <div x-show="!sidebarCollapsed" class="space-y-2.5">
                @unless($authUser?->isCustomer())
                    <div class="flex items-center justify-between text-[10px] text-slate-500 font-extrabold uppercase tracking-wider px-1">
                        <span>FINDEAL Core v2.6</span>
                        <span class="flex items-center gap-1.5 text-emerald-400 font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Live
                        </span>
                    </div>
                @endunless

                <!-- User Card in Sidebar -->
                <div class="flex items-center justify-between p-2 rounded-xl bg-[#111827] border border-[#1E293B]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="relative shrink-0">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#06345B] to-[#1E293B] border border-white/10 text-white font-black flex items-center justify-center text-xs">
                                {{ strtoupper(substr($authUser->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-[#111827]"></span>
                        </div>
                        <div class="min-w-0 text-left">
                            <p class="text-xs font-bold text-white truncate max-w-[100px]">{{ $authUser->name ?? 'Admin' }}</p>
                            <p class="text-[9.5px] text-[#F4511E] font-extrabold uppercase tracking-wider truncate">
                                {{ $authUser?->isPartner() && $authUser->partner ? $authUser->partner->partner_code : ($authUser?->isSuperAdmin() ? 'Super Admin' : $roleBadge) }}
                            </p>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-[#1E293B] transition" title="Sign Out">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Collapsed Bottom Button -->
            <div x-show="sidebarCollapsed" class="flex flex-col items-center justify-center py-1 gap-2">
                <button @click="toggleCollapse()" 
                        class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-[#1E293B] transition"
                        title="Expand sidebar">
                    <i data-lucide="panel-left-open" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 2. MOBILE DRAWER OVERLAY & ASIDE NAVIGATION               -->
    <!-- ======================================================== -->
    <div x-show="sidebarOpen" 
         x-transition.opacity 
         class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs z-50 md:hidden" 
         @click="sidebarOpen = false"></div>

    <aside x-show="sidebarOpen" 
           x-transition:enter="transition ease-out duration-300 transform" 
           x-transition:enter-start="-translate-x-full" 
           x-transition:enter-end="translate-x-0" 
           x-transition:leave="transition ease-in duration-200 transform" 
           x-transition:leave-start="translate-x-0" 
           x-transition:leave-end="-translate-x-full" 
           class="fixed inset-y-0 left-0 w-72 bg-[#0B0F19] text-slate-300 flex flex-col justify-between z-50 md:hidden shadow-2xl border-r border-[#1E293B]">
        <div>
            <!-- Mobile Brand Header -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-[#1E293B]">
                @include('partials.brand-header', ['theme' => 'dark'])
                <button @click="sidebarOpen = false" 
                        class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 text-slate-400 hover:text-white rounded-xl hover:bg-[#1E293B] transition focus:outline-none"
                        aria-label="Close navigation drawer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Mobile Navigation Container -->
            <div class="px-3 py-3 overflow-y-auto max-h-[calc(100vh-160px)] no-scrollbar"
                 style="padding-bottom: env(safe-area-inset-bottom, 16px);">
                @include('partials.sidebar')
            </div>
        </div>

        <!-- Mobile Sign Out Footer (Safe Area Inset Aware) -->
        <div class="p-4 border-t border-[#1E293B] bg-[#0B0F19]"
             style="padding-bottom: max(1rem, env(safe-area-inset-bottom, 16px));">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 font-bold text-xs uppercase tracking-wider transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 3. MAIN WRAPPER (Top Header + Body Area)                 -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-h-screen transition-all duration-300 ease-in-out"
         :class="sidebarCollapsed ? 'md:ml-20' : 'md:ml-64'">

        <!-- Top Header Navigation Bar (Premium White #FFFFFF) -->
        <header class="bg-white border-b border-[#E8EDF3] h-16 sm:h-[68px] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 shadow-2xs">
            
            <!-- Left Section: Mobile Logo, Hamburger Toggle & Global Search Field -->
            <div class="flex items-center gap-3 sm:gap-4">
                
                <!-- Mobile Brand Mark (Visible only on small screens) -->
                <div class="md:hidden flex items-center mr-1">
                    <a href="{{ $homeDashboardRoute }}" class="flex items-center shrink-0" title="{{ $portalName }} Dashboard">
                        <img src="{{ \App\Services\Media\PublicMediaService::resolve(\App\Models\Setting::get('site_logo'), 'images/findeal-official-logo.jpg') }}"
                             alt="{{ \App\Models\Setting::get('logo_alt_text', 'FINDEAL Financial Services Private Limited') }}"
                             class="h-8 sm:h-9 w-auto max-w-[140px] object-contain">
                    </a>
                </div>

                <!-- Hamburger Sidebar Toggle Button (44px touch target) -->
                <button @click="window.innerWidth >= 768 ? toggleCollapse() : (sidebarOpen = true)" 
                        class="min-w-[44px] min-h-[44px] flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-[#172B45] hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition focus:outline-none" 
                        aria-label="Toggle Sidebar Navigation"
                        :title="sidebarCollapsed ? 'Expand Sidebar' : 'Collapse Sidebar'">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                <!-- Global Search Field with Ctrl + K Shortcut -->
                <div class="relative hidden sm:block w-72 md:w-80 lg:w-96">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5"></i>
                    <input type="text" 
                           id="findeal-global-search"
                           placeholder="Search anything (Customers, Applications, Leads...)" 
                           class="w-full pl-9 pr-16 py-2 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-semibold text-[#172B45] placeholder-slate-400 focus:outline-none focus:border-[#F4511E] focus:bg-white focus:ring-2 focus:ring-[#F4511E]/10 transition shadow-2xs">
                    <span class="absolute right-2.5 top-2 px-1.5 py-0.5 rounded text-[10px] font-bold text-slate-400 bg-white border border-[#E2E8F0] pointer-events-none select-none shadow-2xs">
                        Ctrl + K
                    </span>
                </div>
            </div>

            <!-- Right Section: System Status, Notifications, Help, Fullscreen & Profile -->
            <div class="flex items-center gap-2 sm:gap-3">
                
                @unless($authUser?->isCustomer())
                    <!-- System Operational Status Pill -->
                    <div class="hidden xl:flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-bold shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>System Online</span>
                    </div>
                @endunless

                <!-- Notification Bell with Orange Badge (12) (44px touch target) -->
                <a href="{{ $navNotificationRoute }}" 
                   class="relative min-w-[44px] min-h-[44px] flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-[#172B45] hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition" 
                   title="Notifications">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-1 right-1 px-1.5 py-0.2 rounded-full bg-[#F4511E] text-white text-[9px] font-black leading-tight shadow-xs">
                        12
                    </span>
                </a>

                <!-- Help / Support Icon -->
                <a href="{{ $helpDeskRoute }}" 
                   class="p-2 rounded-xl text-slate-500 hover:text-[#172B45] hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition hidden sm:flex" 
                   title="Helpdesk & Support">
                    <i data-lucide="help-circle" class="w-5 h-5"></i>
                </a>

                <!-- Fullscreen Toggle Icon -->
                <button onclick="document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen()" 
                        class="p-2 rounded-xl text-slate-500 hover:text-[#172B45] hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition hidden sm:flex" 
                        title="Toggle Fullscreen">
                    <i data-lucide="maximize-2" class="w-5 h-5"></i>
                </button>

                <div class="h-6 w-px bg-[#E8EDF3] mx-1 hidden sm:block"></div>

                <!-- User Account Profile Dropdown -->
                <div class="relative" @click.away="profileDropdownOpen = false">
                    <button @click="profileDropdownOpen = !profileDropdownOpen" 
                            class="flex items-center gap-2.5 p-1.5 rounded-xl hover:bg-[#F8FAFC] border border-transparent hover:border-[#E2E8F0] transition focus:outline-none">
                        
                        <!-- Avatar with Online Dot -->
                        <div class="relative">
                            @if(!empty($authUser->avatar))
                                <img src="{{ asset('storage/' . $authUser->avatar) }}" alt="{{ $authUser->name }}" class="w-9 h-9 rounded-xl object-cover shadow-xs border border-white ring-1 ring-slate-200/80">
                            @else
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#06345B] to-[#0B0F19] text-white font-black flex items-center justify-center text-xs shadow-xs border border-white ring-1 ring-slate-200/80">
                                    {{ strtoupper(substr($authUser->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                            <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                        </div>

                        <!-- User Name & Role -->
                        <div class="hidden md:block text-left leading-tight">
                            <span class="block font-bold text-xs text-[#172B45] truncate max-w-[140px]">{{ $authUser->name ?? 'Administrator' }}</span>
                            <span class="block text-[10px] text-[#F4511E] font-extrabold uppercase tracking-wider mt-0.5">
                                {{ $authUser?->isSuperAdmin() ? 'Super Admin' : ($authUser?->employee?->designation ?: $roleBadge) }}
                            </span>
                        </div>

                        <i data-lucide="chevron-down" 
                           class="w-3.5 h-3.5 text-slate-400 hidden md:block transition-transform duration-200" 
                           :class="profileDropdownOpen ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Profile Dropdown Menu -->
                    <div x-show="profileDropdownOpen" 
                         x-transition:enter="transition ease-out duration-100" 
                         x-transition:enter-start="transform opacity-0 scale-95" 
                         x-transition:enter-end="transform opacity-100 scale-100" 
                         x-transition:leave="transition ease-in duration-75" 
                         x-transition:leave-start="transform opacity-100 scale-100" 
                         x-transition:leave-end="transform opacity-0 scale-95" 
                         class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-[#E8EDF3] py-2 z-50">
                        
                        <div class="px-4 py-3 border-b border-[#E8EDF3] flex items-center gap-3 bg-[#F8FAFC]">
                            @if(!empty($authUser->avatar))
                                <img src="{{ asset('storage/' . $authUser->avatar) }}" alt="{{ $authUser->name }}" class="w-9 h-9 rounded-xl object-cover shadow-xs shrink-0">
                            @else
                                <div class="w-9 h-9 rounded-xl bg-[#06345B] text-white font-black flex items-center justify-center text-xs shadow-xs shrink-0">
                                    {{ strtoupper(substr($authUser->name ?? 'A', 0, 1)) }}
                                </div>
                            @endif
                            <div class="overflow-hidden">
                                <p class="text-xs font-bold text-[#172B45] truncate">{{ $authUser->name ?? 'Administrator' }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $authUser->email ?? '' }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-[#06345B] text-white text-[9px] font-black uppercase tracking-wider">
                                    {{ $roleBadge }}
                                    @if($authUser?->isPartner() && $authUser->partner)
                                        &bull; {{ $authUser->partner->partner_code }}
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="py-1 text-xs font-semibold">
                            @if($authUser?->isPartner())
                                <a href="{{ route('partner.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i> My Partner Profile
                                </a>
                                @if($authUser->partner?->isOperationalApproved())
                                <a href="{{ route('partner.kyc') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i> KYC Verification
                                </a>
                                <a href="{{ route('partner.commissions') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="wallet" class="w-4 h-4 text-slate-400"></i> Commission Ledger
                                </a>
                                @endif
                                <a href="{{ route('partner.support') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="headphones" class="w-4 h-4 text-slate-400"></i> Helpdesk &amp; Support
                                </a>
                            @elseif($authUser?->isCustomer())
                                <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i> My Customer Profile
                                </a>
                                <a href="{{ route('customer.documents') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="folder-lock" class="w-4 h-4 text-slate-400"></i> KYC Verification
                                </a>
                                <a href="{{ route('customer.applications.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="file-text" class="w-4 h-4 text-slate-400"></i> My Applications
                                </a>
                                <a href="{{ route('customer.security') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i> Security Settings
                                </a>
                                <a href="{{ route('customer.support') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="headphones" class="w-4 h-4 text-slate-400"></i> Helpdesk &amp; Support
                                </a>
                            @else
                                <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i> My Profile
                                </a>
                                <a href="{{ route('admin.settings.security') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i> Security Settings
                                </a>
                                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition">
                                    <i data-lucide="external-link" class="w-4 h-4 text-slate-400"></i> View Public Website
                                </a>
                            @endif
                        </div>

                        <div class="border-t border-[#E8EDF3] pt-1 mt-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                    <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <!-- Main Content Area with Mobile Safe Padding for Bottom Navigation Bar -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto pb-24 md:pb-8"
              style="padding-bottom: max(5.5rem, calc(4.5rem + env(safe-area-inset-bottom, 0px)));">
            
            <!-- Global Flash Messages -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm focus:outline-none">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 text-sm focus:outline-none">✕</button>
                </div>
            @endif

            @yield('portal_content')
            @yield('content')
        </main>

        <!-- App-Like Mobile Bottom Navigation Bar (Hidden on Desktop >= 768px) -->
        @include('partials.mobile-bottom-nav')
    </div>

    <!-- Scripts: Lucide Icons, Keyboard Shortcut & Sidebar Scroll Persistence -->
    <script>
        (function() {
            const STORAGE_KEY = 'findeal_sidebar_scroll_top';
            
            function getContainer() {
                return document.getElementById('admin-sidebar-container');
            }

            function saveScroll() {
                const el = getContainer();
                if (el) {
                    sessionStorage.setItem(STORAGE_KEY, el.scrollTop);
                }
            }

            function restoreScroll() {
                const el = getContainer();
                const saved = sessionStorage.getItem(STORAGE_KEY);
                if (el && saved !== null) {
                    const pos = parseInt(saved, 10);
                    if (!isNaN(pos)) {
                        el.scrollTop = pos;
                        requestAnimationFrame(() => { el.scrollTop = pos; });
                        setTimeout(() => { el.scrollTop = pos; }, 50);
                        setTimeout(() => { el.scrollTop = pos; }, 150);
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                const el = getContainer();
                if (el) {
                    let scrollTimer;
                    el.addEventListener('scroll', function() {
                        clearTimeout(scrollTimer);
                        scrollTimer = setTimeout(saveScroll, 50);
                    }, { passive: true });

                    el.addEventListener('click', function(e) {
                        if (e.target.closest('a')) {
                            saveScroll();
                        }
                    });
                }

                restoreScroll();

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });

            window.addEventListener('beforeunload', saveScroll);

            // Ctrl + K Focus Global Search Shortcut
            window.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
                    e.preventDefault();
                    const searchInput = document.getElementById('findeal-global-search');
                    if (searchInput) {
                        searchInput.focus();
                        searchInput.select();
                    }
                }
            });
        })();

        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
    @yield('scripts')
</body>
</html>
