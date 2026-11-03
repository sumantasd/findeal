<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('portal_title', 'FINDEAL Portal')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <link rel="icon" href="{{ \App\Models\Setting::get('site_favicon', asset('favicon.ico')) }}" type="image/x-icon">
    
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F4F7FB; color: #172B45; }
        .bg-findeal-navy { background-color: #06345B; }
        .bg-findeal-blue { background-color: #064A78; }
        .bg-findeal-orange { background-color: #F4511E; }
        .text-findeal-navy { color: #06345B; }
        .text-findeal-blue { color: #064A78; }
        .text-findeal-orange { color: #F4511E; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @yield('styles')
</head>
<body class="bg-[#F4F7FB] text-[#172B45] antialiased min-h-screen flex flex-col" 
      x-data="{ 
          sidebarOpen: false, 
          sidebarCollapsed: localStorage.getItem('findeal_sidebar_collapsed') === 'true', 
          profileDropdownOpen: false,
          searchQuery: '',
          toggleCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('findeal_sidebar_collapsed', this.sidebarCollapsed);
              setTimeout(() => { if (window.lucide) lucide.createIcons(); }, 50);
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
            'partner' => 'DSA Partner',
            'customer' => 'Customer Portal',
            default => 'FINDEAL Portal',
        };
        $navNotificationRoute = $authUser?->isPartner() ? route('partner.notifications') : ($authUser?->isCustomer() ? route('customer.support') : route('admin.support.notifications'));
    @endphp

    <!-- 1. Top Fixed Navigation Bar (Reference UI Header) -->
    <header class="bg-white border-b border-slate-200/80 h-16 sm:h-[68px] px-4 sm:px-6 flex items-center justify-between sticky top-0 z-40 shadow-xs">
        
        <!-- Left Section: Logo, Hamburger Toggle & Global Search -->
        <div class="flex items-center gap-3 sm:gap-5">
            <!-- Brand Logo -->
            <div class="shrink-0 flex items-center">
                @include('partials.brand-header')
            </div>

            <!-- Hamburger Sidebar Toggle Button -->
            <button @click="window.innerWidth >= 768 ? toggleCollapse() : (sidebarOpen = true)" 
                    class="p-2 rounded-xl text-slate-600 hover:text-[#06345B] hover:bg-slate-100 transition focus:outline-none" 
                    aria-label="Toggle Sidebar Navigation"
                    :title="sidebarCollapsed ? 'Expand Sidebar' : 'Collapse Sidebar'">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <!-- Search Bar Pill with Ctrl + K Shortcut -->
            <div class="relative hidden sm:block w-64 md:w-80 lg:w-96">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" 
                       id="findeal-global-search"
                       placeholder="Search anything (Customers, Applications, Leads...)" 
                       class="w-full pl-9 pr-16 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#064A78] focus:bg-white focus:ring-2 focus:ring-[#064A78]/10 transition">
                <span class="absolute right-2.5 top-2 px-1.5 py-0.5 rounded text-[10px] font-bold text-slate-400 bg-slate-100 border border-slate-200 pointer-events-none select-none">
                    Ctrl + K
                </span>
            </div>
        </div>

        <!-- Right Section: Alerts, Support, Fullscreen & User Profile -->
        <div class="flex items-center gap-2 sm:gap-3">
            
            <!-- System Operational Status Pill -->
            <div class="hidden xl:flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>System Online</span>
            </div>

            <!-- Notification Bell with Orange Badge (12) -->
            <a href="{{ $navNotificationRoute }}" class="relative p-2 rounded-xl text-slate-500 hover:text-[#06345B] hover:bg-slate-100 transition" title="Notifications">
                <i data-lucide="bell" class="w-5 h-5"></i>
                <span class="absolute top-1 right-1 px-1.5 py-0.2 rounded-full bg-[#F4511E] text-white text-[9px] font-black leading-tight shadow-xs">
                    12
                </span>
            </a>

            <!-- Help / Support Icon -->
            <a href="{{ route('admin.support.tickets') }}" class="p-2 rounded-xl text-slate-500 hover:text-[#06345B] hover:bg-slate-100 transition hidden sm:flex" title="Help & Support">
                <i data-lucide="help-circle" class="w-5 h-5"></i>
            </a>

            <!-- Fullscreen Toggle Icon -->
            <button onclick="document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen()" 
                    class="p-2 rounded-xl text-slate-500 hover:text-[#06345B] hover:bg-slate-100 transition hidden sm:flex" 
                    title="Toggle Fullscreen">
                <i data-lucide="maximize-2" class="w-5 h-5"></i>
            </button>

            <div class="h-6 w-px bg-slate-200 mx-1 hidden sm:block"></div>

            <!-- User Account Profile Dropdown -->
            <div class="relative" @click.away="profileDropdownOpen = false">
                <button @click="profileDropdownOpen = !profileDropdownOpen" 
                        class="flex items-center gap-2.5 p-1.5 rounded-xl hover:bg-slate-100 transition focus:outline-none">
                    
                    <!-- Avatar with Online Status Dot -->
                    <div class="relative">
                        <div class="w-9 h-9 rounded-full bg-[#064A78] text-white font-black flex items-center justify-center text-sm shadow-xs border border-white">
                            {{ strtoupper(substr($authUser->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                    </div>

                    <!-- User Name & Role -->
                    <div class="hidden md:block text-left leading-tight">
                        <span class="block font-black text-xs text-[#172B45] truncate max-w-[140px]">{{ $authUser->name ?? 'Administrator' }}</span>
                        <span class="block text-[10px] text-[#F4511E] font-bold uppercase tracking-wider mt-0.5">
                            {{ $authUser?->isSuperAdmin() ? 'Super Admin' : ($authUser?->employee?->designation ?: $roleBadge) }}
                        </span>
                    </div>

                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden md:block transition-transform duration-200" :class="profileDropdownOpen ? 'rotate-180' : ''"></i>
                </button>

                <!-- Profile Dropdown Menu -->
                <div x-show="profileDropdownOpen" 
                     x-transition:enter="transition ease-out duration-100" 
                     x-transition:enter-start="transform opacity-0 scale-95" 
                     x-transition:enter-end="transform opacity-100 scale-100" 
                     x-transition:leave="transition ease-in duration-75" 
                     x-transition:leave-start="transform opacity-100 scale-100" 
                     x-transition:leave-end="transform opacity-0 scale-95" 
                     class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                    
                    <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3 bg-slate-50/50">
                        <div class="w-9 h-9 rounded-full bg-[#064A78] text-white font-black flex items-center justify-center text-sm shadow-xs shrink-0">
                            {{ strtoupper(substr($authUser->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-xs font-black text-[#172B45] truncate">{{ $authUser->name ?? 'Administrator' }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ $authUser->email ?? '' }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-[#06345B] text-white text-[9px] font-black uppercase tracking-wider">
                                {{ $roleBadge }}
                            </span>
                        </div>
                    </div>

                    <div class="py-1 text-xs font-semibold">
                        @php
                            $profileRoute = $authUser?->isPartner() ? route('partner.profile') : ($authUser?->isCustomer() ? route('customer.profile') : route('admin.settings.security'));
                        @endphp
                        <a href="{{ $profileRoute }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-[#064A78] transition">
                            <i data-lucide="user" class="w-4 h-4 text-[#064A78]"></i> My Profile
                        </a>
                        <a href="{{ route('admin.settings.security') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-[#064A78] transition">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#064A78]"></i> Security Settings
                        </a>
                        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 hover:bg-slate-50 hover:text-[#064A78] transition">
                            <i data-lucide="external-link" class="w-4 h-4 text-[#064A78]"></i> View Public Website
                        </a>
                    </div>

                    <div class="border-t border-slate-100 pt-1 mt-1">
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

    <!-- Mobile Drawer Overlay Backdrop -->
    <div x-show="sidebarOpen" 
         x-transition.opacity 
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 md:hidden" 
         @click="sidebarOpen = false"></div>

    <!-- Mobile Sidebar Drawer -->
    <aside x-show="sidebarOpen" 
           x-transition:enter="transition ease-out duration-300 transform" 
           x-transition:enter-start="-translate-x-full" 
           x-transition:enter-end="translate-x-0" 
           x-transition:leave="transition ease-in duration-200 transform" 
           x-transition:leave-start="translate-x-0" 
           x-transition:leave-end="-translate-x-full" 
           class="fixed inset-y-0 left-0 w-72 bg-[#06345B] text-slate-300 flex flex-col justify-between z-50 md:hidden shadow-2xl border-r border-[#064A78]">
        <div>
            <!-- Mobile Brand Header -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-[#064A78]">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#F4511E] flex items-center justify-center text-white font-black shadow-sm">
                        <i data-lucide="trending-up" class="w-4 h-4 text-white stroke-[2.5]"></i>
                    </div>
                    <span class="text-lg font-black text-white">FIN<span class="text-[#F4511E]">DEAL</span></span>
                </div>
                <button @click="sidebarOpen = false" class="p-1 text-slate-400 hover:text-white rounded-lg">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Mobile Navigation Container -->
            <div class="px-3 py-3 overflow-y-auto max-h-[calc(100vh-140px)] no-scrollbar">
                @include('partials.sidebar')
            </div>
        </div>

        <!-- Mobile Sign Out Footer -->
        <div class="p-4 border-t border-[#064A78]">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 font-bold text-xs uppercase tracking-wider transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Container: Fixed Desktop Sidebar + Independent Scroll Region -->
    <div class="flex flex-1 min-h-[calc(100vh-68px)]">

        <!-- Fixed Desktop Sidebar (Dark Navy #06345B) -->
        <aside id="admin-sidebar-aside" 
               class="fixed top-16 sm:top-[68px] bottom-0 left-0 bg-[#06345B] text-slate-300 z-30 transition-all duration-300 hidden md:flex flex-col justify-between border-r border-[#064A78]/60 shadow-xl"
               :class="sidebarCollapsed ? 'w-20' : 'w-64'">
            
            <!-- Independent Scrollable Navigation Container -->
            <div id="admin-sidebar-container" 
                 class="flex-1 overflow-y-auto py-3 px-3 space-y-1 no-scrollbar select-none"
                 style="scrollbar-width: thin; scrollbar-color: #064A78 transparent;">
                @include('partials.sidebar')
            </div>

            <!-- Desktop Sidebar Bottom Version Badge -->
            <div class="p-3 border-t border-[#064A78]/80 text-[10px] text-slate-400 font-bold flex items-center justify-between"
                 x-show="!sidebarCollapsed">
                <span>FINDEAL Portal</span>
                <span class="flex items-center gap-1.5 text-emerald-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Live
                </span>
            </div>
        </aside>

        <!-- Main Content Area with Left Margin matching Fixed Sidebar -->
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300"
             :class="sidebarCollapsed ? 'md:ml-20' : 'md:ml-64'">
            
            <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-bold flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-3">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm font-bold flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-3">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">✕</button>
                    </div>
                @endif

                @yield('portal_content')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts: Lucide Icons, Keyboard Shortcut & Sidebar Scroll Persistence -->
    <script>
        // Sidebar Scroll Position Persistence across Navigation & Refresh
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
