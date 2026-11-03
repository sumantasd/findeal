@php
    $navService = app(\App\Services\Navigation\NavigationService::class);
    $navigationItems = $navService->getNavigationForUser(Auth::user());

    // Server-side active module & child detection
    $activeModuleId = '';
    $activeChildRoute = '';

    foreach ($navigationItems as $item) {
        $patterns = explode('|', $item['active'] ?? '');
        foreach ($patterns as $pattern) {
            $pattern = trim($pattern);
            if (!empty($pattern)) {
                // Check both route name and URL path patterns
                if (request()->routeIs($pattern) || request()->is(str_replace('.', '/', $pattern)) || request()->is(trim(str_replace('*', '', $pattern), '.') . '/*')) {
                    $activeModuleId = $item['id'];
                    break 2;
                }
            }
        }
        if (!empty($item['children'])) {
            foreach ($item['children'] as $child) {
                if (!empty($child['route']) && Route::has($child['route'])) {
                    if (request()->routeIs($child['route']) || request()->routeIs($child['route'] . '.*')) {
                        $activeModuleId = $item['id'];
                        $activeChildRoute = $child['route'];
                        break 2;
                    }
                }
            }
        }
    }

    if (empty($activeModuleId) && !empty($navigationItems)) {
        if (request()->routeIs('*.dashboard*') || request()->routeIs('admin.dashboard')) {
            $activeModuleId = 'dashboard';
        }
    }
@endphp

<div x-data="{ 
    searchQuery: '',
    // State persistence via localStorage
    openMenus: (() => {
        try {
            const saved = JSON.parse(localStorage.getItem('findeal_sidebar_open_menus') || '{}');
            if ('{{ $activeModuleId }}') {
                saved['{{ $activeModuleId }}'] = true;
            }
            return saved;
        } catch(e) {
            return { '{{ $activeModuleId }}': true };
        }
    })(),
    toggleMenu(id) {
        if (typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed) {
            if (typeof toggleCollapse === 'function') toggleCollapse();
            this.openMenus[id] = true;
        } else {
            this.openMenus[id] = !this.openMenus[id];
        }
        try {
            localStorage.setItem('findeal_sidebar_open_menus', JSON.stringify(this.openMenus));
        } catch(e) {}
    },
    isOpen(id) {
        return !!this.openMenus[id] || (this.searchQuery !== '');
    },
    matchesSearch(label, children) {
        if (!this.searchQuery) return true;
        const q = this.searchQuery.toLowerCase();
        if (label.toLowerCase().includes(q)) return true;
        if (children && children.some(c => c.label.toLowerCase().includes(q))) return true;
        return false;
    }
}" class="space-y-1 text-xs select-none">

    <!-- Quick Filter Menu Input -->
    <div class="px-1 pb-2" x-show="typeof sidebarCollapsed === 'undefined' || !sidebarCollapsed">
        <div class="relative">
            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5"></i>
            <input type="text" 
                   x-model="searchQuery" 
                   placeholder="Quick filter menu..." 
                   class="w-full pl-7 pr-3 py-1.5 rounded-lg bg-[#064A78]/30 border border-[#064A78]/60 text-[11px] font-semibold text-white placeholder-slate-400 focus:outline-none focus:border-[#F4511E] transition">
            <button x-show="searchQuery" @click="searchQuery = ''" class="absolute right-2 top-1.5 text-slate-400 hover:text-white text-xs">✕</button>
        </div>
    </div>

    @foreach ($navigationItems as $index => $item)
        @php
            $hasChildren = !empty($item['children']);
            $isParentActive = false;

            // Check if current route matches this item or any of its active patterns
            $patterns = explode('|', $item['active'] ?? '');
            foreach ($patterns as $pattern) {
                $pattern = trim($pattern);
                if (!empty($pattern)) {
                    if (request()->routeIs($pattern) || request()->is(str_replace('.', '/', $pattern)) || request()->is(trim(str_replace('*', '', $pattern), '.') . '/*')) {
                        $isParentActive = true;
                        break;
                    }
                }
            }

            if (!$isParentActive && $hasChildren) {
                foreach ($item['children'] as $child) {
                    if (!empty($child['route']) && Route::has($child['route'])) {
                        if (request()->routeIs($child['route']) || request()->routeIs($child['route'] . '.*')) {
                            $isParentActive = true;
                            break;
                        }
                    }
                }
            }

            // Exact match for dashboard top-level item
            $isDashboardItem = ($item['id'] === 'dashboard');
            $isDashboardExactActive = $isDashboardItem && (request()->routeIs('admin.dashboard') || request()->routeIs('employee.dashboard') || request()->routeIs('partner.dashboard') || request()->routeIs('customer.dashboard'));
        @endphp

        <div x-show="matchesSearch('{{ $item['label'] }}', {{ json_encode($item['children'] ?? []) }})" class="rounded-xl overflow-hidden transition-all duration-150">
            @if ($hasChildren)
                <!-- Dropdown Parent Item -->
                <button @click="toggleMenu('{{ $item['id'] }}')" 
                        :title="typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed ? '{{ $item['label'] }}' : ''"
                        :class="typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed ? 'justify-center px-2 py-2.5' : 'justify-between px-3.5 py-2.5'"
                        class="w-full flex items-center rounded-xl transition-all duration-150 text-slate-200 group {{ $isDashboardExactActive ? 'bg-[#F4511E] text-white font-bold shadow-md' : ($isParentActive ? 'bg-[#064A78] text-white font-bold shadow-xs' : 'hover:bg-[#064A78]/50 hover:text-white font-semibold') }}">
                    
                    <div class="flex items-center gap-3 min-w-0" :class="typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed ? 'justify-center' : ''">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 transition-colors {{ $isDashboardExactActive ? 'text-white' : ($isParentActive ? 'text-[#F4511E]' : 'text-slate-400 group-hover:text-white') }}"></i>
                        <span x-show="typeof sidebarCollapsed === 'undefined' || !sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                    </div>

                    <div x-show="typeof sidebarCollapsed === 'undefined' || !sidebarCollapsed" class="flex items-center gap-2 shrink-0">
                        @if (!empty($item['badge']))
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $item['badge'] === 'ROOT' ? 'bg-[#064A78] border border-white/20 text-white' : 'bg-[#F4511E] text-white' }} shadow-xs">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                        <i data-lucide="chevron-down" 
                           class="w-3.5 h-3.5 text-slate-400 group-hover:text-white transition-transform duration-200" 
                           :class="isOpen('{{ $item['id'] }}') ? 'rotate-180' : ''"></i>
                    </div>
                </button>

                <!-- Submenu Drawer -->
                <div x-show="isOpen('{{ $item['id'] }}') && (typeof sidebarCollapsed === 'undefined' || !sidebarCollapsed)" 
                     x-collapse 
                     class="pl-4 pr-1 py-1 space-y-0.5 bg-[#06345B]/80 border-l border-[#064A78]/60 ml-3.5 mt-0.5 mb-1 rounded-r-xl">
                    @foreach ($item['children'] as $child)
                        @php
                            $isChildActive = !empty($child['route']) && Route::has($child['route']) && (request()->routeIs($child['route']) || request()->routeIs($child['route'] . '.*'));
                        @endphp
                        <a href="{{ Route::has($child['route']) ? route($child['route']) : '#' }}" 
                           class="flex items-center justify-between py-1.5 px-3 rounded-lg transition-all duration-150 text-[11px] {{ $isChildActive ? 'bg-[#F4511E] text-white font-extrabold shadow-xs sidebar-active-item' : 'text-slate-300 hover:text-white hover:bg-[#064A78]/40 font-medium' }}">
                            <span class="truncate">{{ $child['label'] }}</span>
                            @if (!empty($child['badge']))
                                <span class="px-1.5 py-0.2 rounded-full text-[9px] font-bold bg-[#F4511E] text-white">
                                    {{ $child['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <!-- Single Direct Link -->
                @php
                    $isDirectActive = $isParentActive || ($item['route'] && Route::has($item['route']) && (request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*')));
                    $isDashboardDirect = ($item['id'] === 'dashboard' && $isDirectActive);
                @endphp
                <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}" 
                   :title="typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed ? '{{ $item['label'] }}' : ''"
                   :class="typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed ? 'justify-center px-2 py-2.5' : 'justify-between px-3.5 py-2.5'"
                   class="flex items-center rounded-xl transition-all duration-150 text-slate-200 group {{ $isDashboardDirect ? 'bg-[#F4511E] text-white font-bold shadow-md sidebar-active-item' : ($isDirectActive ? 'bg-[#064A78] text-white font-bold shadow-xs sidebar-active-item' : 'hover:bg-[#064A78]/50 hover:text-white font-semibold') }}">
                    
                    <div class="flex items-center gap-3 min-w-0" :class="typeof sidebarCollapsed !== 'undefined' && sidebarCollapsed ? 'justify-center' : ''">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 transition-colors {{ $isDashboardDirect ? 'text-white' : ($isDirectActive ? 'text-[#F4511E]' : 'text-slate-400 group-hover:text-white') }}"></i>
                        <span x-show="typeof sidebarCollapsed === 'undefined' || !sidebarCollapsed" class="truncate">{{ $item['label'] }}</span>
                    </div>

                    <div x-show="typeof sidebarCollapsed === 'undefined' || !sidebarCollapsed">
                        @if (!empty($item['badge']))
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $item['badge'] === 'ROOT' ? 'bg-[#064A78] border border-white/20 text-white' : 'bg-[#F4511E] text-white' }} shadow-xs">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </div>
                </a>
            @endif
        </div>
    @endforeach

</div>
