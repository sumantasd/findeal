<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('portal_title', 'FINDEAL Admin Panel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="icon" href="{{ \App\Models\Setting::get('site_favicon', asset('favicon.ico')) }}" type="image/x-icon">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F4F7FB; color: #172B45; }
        .bg-findeal-navy { background-color: #06345B; }
        .bg-findeal-blue { background-color: #064A78; }
        .bg-findeal-orange { background-color: #F4511E; }
        .text-findeal-navy { color: #06345B; }
        .text-findeal-blue { color: #064A78; }
        .text-findeal-orange { color: #F4511E; }
        .gradient-brand { background: linear-gradient(135deg, #06345B 0%, #064A78 100%); }
        .gradient-orange { background: linear-gradient(135deg, #F4511E 0%, #E64A19 100%); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#F4F7FB] text-[#172B45] antialiased flex min-h-screen" x-data="{ sidebarOpen: false, profileDropdownOpen: false }">

    @php
        $adminLogo = \App\Models\Setting::get('admin_logo') ?: \App\Models\Setting::get('site_logo');
        $logoAlt = \App\Models\Setting::get('logo_alt_text', 'FINDEAL Admin');
    @endphp

    <!-- Mobile Sidebar Drawer Overlay -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 md:hidden" @click="sidebarOpen = false"></div>

    <!-- Mobile Sidebar Drawer -->
    <aside x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 w-72 bg-[#06345B] text-slate-300 flex flex-col justify-between z-50 md:hidden shadow-2xl border-r border-[#064A78]">
        <div>
            <!-- Brand Header -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-[#064A78]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    @if($adminLogo)
                        <img src="{{ $adminLogo }}" alt="{{ $logoAlt }}" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-9 h-9 rounded-xl bg-[#F4511E] flex items-center justify-center text-white font-black shadow-md">
                            <i data-lucide="trending-up" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-lg font-black text-white tracking-tight">FIN<span class="text-[#F4511E]">DEAL</span></span>
                            <span class="block text-[9px] uppercase font-extrabold tracking-widest text-slate-300 -mt-1">
                                @yield('portal_badge', 'ADMIN PANEL')
                            </span>
                        </div>
                    @endif
                </a>
                <button @click="sidebarOpen = false" class="p-1 text-slate-400 hover:text-white rounded-lg">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Mobile Menu Items -->
            <nav class="px-3 py-4 space-y-1 font-semibold text-sm overflow-y-auto max-h-[calc(100vh-140px)]">
                @include('partials.admin-sidebar')
            </nav>
        </div>

        <div class="p-4 border-t border-[#064A78]">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 font-bold text-xs uppercase tracking-wider transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Desktop Desktop Sidebar Navigation -->
    <aside class="w-64 bg-[#06345B] text-slate-300 flex-shrink-0 flex flex-col justify-between hidden md:flex min-h-screen shadow-xl border-r border-[#064A78]/50">
        <div>
            <!-- Brand Header -->
            <div class="h-20 flex items-center px-6 border-b border-[#064A78]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    @if($adminLogo)
                        <img src="{{ $adminLogo }}" alt="{{ $logoAlt }}" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-[#F4511E] flex items-center justify-center text-white font-black shadow-md">
                            <i data-lucide="trending-up" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xl font-black text-white tracking-tight">FIN<span class="text-[#F4511E]">DEAL</span></span>
                            <span class="block text-[10px] uppercase font-extrabold tracking-widest text-slate-300 -mt-1">
                                @yield('portal_badge', 'ADMIN PANEL')
                            </span>
                        </div>
                    @endif
                </a>
            </div>

            <!-- Authenticated User Profile Card -->
            <div class="p-4 m-4 bg-[#064A78]/40 rounded-2xl border border-[#064A78] flex items-center gap-3 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-[#F4511E] text-white font-black flex items-center justify-center text-sm shadow-sm shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <span class="block font-bold text-white text-sm truncate">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    <span class="block text-[10px] text-[#F4511E] uppercase font-black tracking-wider">
                        {{ str_replace('_', ' ', Auth::user()->role ?? 'admin') }}
                    </span>
                </div>
            </div>

            <!-- Sidebar Menu Items -->
            <nav class="px-3 py-2 space-y-1 font-semibold text-sm overflow-y-auto max-h-[calc(100vh-210px)] no-scrollbar">
                @include('partials.admin-sidebar')
            </nav>
        </div>

        <!-- Logout Form Footer -->
        <div class="p-4 border-t border-[#064A78]">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-[#064A78] text-slate-300 hover:text-white font-extrabold transition text-xs uppercase tracking-wider">
                    <i data-lucide="log-out" class="w-4 h-4 text-[#F4511E]"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Right Content Region -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Sticky Top Navigation Bar -->
        <header class="bg-white border-b border-slate-200 h-20 px-6 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="md:hidden p-2 rounded-xl text-[#06345B] hover:bg-slate-100 transition">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                <div>
                    <h1 class="text-xl font-black text-[#172B45]">@yield('page_title', 'Dashboard')</h1>
                    <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-400 mt-0.5">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#06345B]">Admin</a>
                        <span>/</span>
                        <span class="text-[#064A78]">@yield('page_title', 'Dashboard')</span>
                    </div>
                </div>
            </div>

            <!-- Header Right Action Group -->
            <div class="flex items-center gap-3 sm:gap-5">
                
                <!-- Quick Search -->
                <div class="relative hidden lg:block w-64">
                    <input type="text" placeholder="Search applications, leads..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-medium text-[#172B45]">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>

                <!-- Notifications Bell -->
                <a href="{{ route('admin.support.notifications') }}" class="relative p-2.5 rounded-xl text-slate-500 hover:text-[#06345B] hover:bg-slate-100 transition" title="System Notifications">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-[#F4511E]"></span>
                </a>

                <!-- Public Site Link -->
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#064A78] text-xs font-bold transition">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Public Site
                </a>

                <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>

                <!-- Administrator Profile Dropdown -->
                <div class="relative" @click.away="profileDropdownOpen = false">
                    <button @click="profileDropdownOpen = !profileDropdownOpen" class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-100 transition">
                        <div class="w-9 h-9 rounded-xl bg-[#06345B] text-white font-bold flex items-center justify-center text-sm shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="hidden xl:block text-left">
                            <span class="block font-bold text-xs text-[#172B45] leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</span>
                            <span class="block text-[10px] text-slate-400 font-semibold uppercase">{{ Auth::user()->role ?? 'admin' }}</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="profileDropdownOpen" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-bold text-[#172B45] truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                        <a href="{{ route('admin.settings.security') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#064A78]"></i> Security Settings
                        </a>
                        <a href="{{ route('admin.cms.settings') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                            <i data-lucide="settings" class="w-4 h-4 text-[#064A78]"></i> Global Website Settings
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages & Page Content -->
        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-bold flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm font-bold flex items-center justify-between">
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

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
