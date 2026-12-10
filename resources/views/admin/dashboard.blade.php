@extends('layouts.portal')

@section('portal_title', 'Dashboard Overview - FINDEAL Admin')
@section('portal_badge', 'ADMIN PORTAL')
@section('page_title', 'Dashboard Overview')

@section('portal_content')
<div class="space-y-6" x-data="{ dateFilterOpen: false, customModal: false }">

    <!-- 1. Page Title & Functional Date Filter Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Dashboard</h1>
            <p class="text-xs sm:text-sm text-[#64748B] font-medium mt-0.5">
                Overview for <span class="font-bold text-[#F4511E]">{{ $periodLabel }}</span>. Real-time aggregated financial & operational metrics.
            </p>
        </div>

        <!-- Date Range Filter Dropdown -->
        <div class="relative flex items-center gap-2">
            <div class="relative" @click.away="dateFilterOpen = false">
                <button @click="dateFilterOpen = !dateFilterOpen" 
                        class="px-4 py-2 rounded-xl bg-white border border-[#E8EDF3] text-slate-700 text-xs font-bold shadow-xs hover:border-[#F4511E] transition flex items-center gap-2 focus:outline-none">
                    <i data-lucide="calendar" class="w-4 h-4 text-[#F4511E]"></i>
                    <span>{{ $periodLabel }}</span>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform" :class="dateFilterOpen ? 'rotate-180' : ''"></i>
                </button>

                <!-- Filter Dropdown Menu -->
                <div x-show="dateFilterOpen" 
                     x-transition:enter="transition ease-out duration-100" 
                     x-transition:enter-start="transform opacity-0 scale-95" 
                     x-transition:enter-end="transform opacity-100 scale-100" 
                     x-transition:leave="transition ease-in duration-75" 
                     x-transition:leave-start="transform opacity-100 scale-100" 
                     x-transition:leave-end="transform opacity-0 scale-95" 
                     class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-[#E8EDF3] py-2 z-50 text-xs font-semibold">
                    
                    <a href="{{ route('admin.dashboard', ['period' => 'today']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === 'today' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>Today</span>
                        @if($period === 'today') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => 'yesterday']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === 'yesterday' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>Yesterday</span>
                        @if($period === 'yesterday') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => '7days']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === '7days' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>Last 7 Days</span>
                        @if($period === '7days') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => '30days']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === '30days' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>Last 30 Days</span>
                        @if($period === '30days') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => 'this_month']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === 'this_month' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>This Month</span>
                        @if($period === 'this_month') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => 'last_month']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === 'last_month' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>Last Month</span>
                        @if($period === 'last_month') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>
                    <a href="{{ route('admin.dashboard', ['period' => 'this_year']) }}" 
                       class="flex items-center justify-between px-4 py-2 hover:bg-[#F8FAFC] transition {{ $period === 'this_year' ? 'text-[#F4511E] font-bold bg-[#FFF7ED]' : 'text-slate-700' }}">
                        <span>This Year</span>
                        @if($period === 'this_year') <i data-lucide="check" class="w-3.5 h-3.5"></i> @endif
                    </a>

                    <div class="border-t border-[#E8EDF3] my-1"></div>

                    <button @click="dateFilterOpen = false; customModal = true" 
                            class="w-full text-left px-4 py-2 text-slate-700 hover:bg-[#F8FAFC] hover:text-[#F4511E] transition flex items-center justify-between">
                        <span>Custom Date Range...</span>
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-slate-400"></i>
                    </button>
                </div>
            </div>

            @if($period !== '30days')
                <a href="{{ route('admin.dashboard') }}" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 transition" title="Reset to Last 30 Days">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            @endif
        </div>
    </div>

    <!-- Custom Date Range Modal -->
    <div x-show="customModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-2xl max-w-sm w-full p-6 space-y-4" @click.away="customModal = false">
            <div class="flex items-center justify-between border-b border-[#E8EDF3] pb-3">
                <h3 class="font-bold text-[#172B45] text-sm">Select Custom Range</h3>
                <button @click="customModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="space-y-3">
                <input type="hidden" name="period" value="custom">
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" required class="w-full text-xs p-2.5 rounded-xl border border-[#E2E8F0]">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-[#64748B] mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" required class="w-full text-xs p-2.5 rounded-xl border border-[#E2E8F0]">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <button type="button" @click="customModal = false" class="flex-1 py-2 rounded-xl border border-[#E2E8F0] text-xs font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E64A19] text-white text-xs font-bold shadow-xs">Apply Range</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Row of 5 Metric KPI Cards (Clickable to Filtered Views) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- Metric 1: Total Customers -->
        <a href="{{ route('admin.leads.customers') }}" 
           class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 space-y-3 block group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-bold text-[#64748B] group-hover:text-[#172B45] transition-colors">Total Customers</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-[#2563EB] transition-colors"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    {{ number_format($customersInPeriod) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold mt-1 {{ $customersGrowth['is_positive'] ? 'text-emerald-600' : 'text-rose-600' }}">
                    <span>{!! $customersGrowth['is_positive'] ? '&uarr;' : '&darr;' !!} {{ $customersGrowth['signed'] }}</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
                <div class="text-[10px] text-slate-400 font-semibold mt-1">
                    {{ number_format($totalCustomers) }} all-time registered
                </div>
            </div>
        </a>

        <!-- Metric 2: Loan Applications -->
        <a href="{{ route('admin.applications') }}" 
           class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 space-y-3 block group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FFF7ED] text-[#EA580C] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <i data-lucide="file-text" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-bold text-[#64748B] group-hover:text-[#172B45] transition-colors">Applications</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-[#EA580C] transition-colors"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    {{ number_format($appsInPeriod) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold mt-1 {{ $appsGrowth['is_positive'] ? 'text-emerald-600' : 'text-rose-600' }}">
                    <span>{!! $appsGrowth['is_positive'] ? '&uarr;' : '&darr;' !!} {{ $appsGrowth['signed'] }}</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
                <div class="text-[10px] text-slate-400 font-semibold mt-1">
                    {{ number_format($totalApplications) }} all-time applications
                </div>
            </div>
        </a>

        <!-- Metric 3: Approved Loans -->
        <a href="{{ route('admin.applications', ['status' => 'approved']) }}" 
           class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 space-y-3 block group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#F0FDF4] text-[#16A34A] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-bold text-[#64748B] group-hover:text-[#172B45] transition-colors">Approved Loans</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-[#16A34A] transition-colors"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    {{ number_format($approvedApps) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold mt-1 {{ $approvedGrowth['is_positive'] ? 'text-emerald-600' : 'text-rose-600' }}">
                    <span>{!! $approvedGrowth['is_positive'] ? '&uarr;' : '&darr;' !!} {{ $approvedGrowth['signed'] }}</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
                <div class="text-[10px] text-slate-400 font-semibold mt-1">
                    Sanctioned & funded files
                </div>
            </div>
        </a>

        <!-- Metric 4: Disbursed Amount -->
        <a href="{{ route('admin.finance.disbursements') }}" 
           class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 space-y-3 block group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FAF5FF] text-[#9333EA] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <i data-lucide="indian-rupee" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-bold text-[#64748B] group-hover:text-[#172B45] transition-colors">Disbursed Volume</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-[#9333EA] transition-colors"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    ₹{{ $disbursedInPeriod >= 10000000 ? number_format($disbursedInPeriod / 10000000, 2) . ' Cr' : number_format($disbursedInPeriod / 100000, 2) . ' L' }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold mt-1 {{ $disbursedGrowth['is_positive'] ? 'text-emerald-600' : 'text-rose-600' }}">
                    <span>{!! $disbursedGrowth['is_positive'] ? '&uarr;' : '&darr;' !!} {{ $disbursedGrowth['signed'] }}</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
                <div class="text-[10px] text-slate-400 font-semibold mt-1">
                    ₹{{ number_format($totalDisbursed / 10000000, 2) }} Cr all-time volume
                </div>
            </div>
        </a>

        <!-- Metric 5: Commission (MTD) -->
        <a href="{{ route('admin.commissions') }}" 
           class="bg-white p-5 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 space-y-3 block group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#FFF1F2] text-[#E11D48] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <i data-lucide="coins" class="w-5 h-5"></i>
                    </div>
                    <span class="text-xs font-bold text-[#64748B] group-hover:text-[#172B45] transition-colors">Commission</span>
                </div>
                <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-300 group-hover:text-[#E11D48] transition-colors"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    ₹{{ $commissionInPeriod >= 100000 ? number_format($commissionInPeriod / 100000, 2) . ' L' : number_format($commissionInPeriod, 2) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold mt-1 {{ $commissionGrowth['is_positive'] ? 'text-emerald-600' : 'text-rose-600' }}">
                    <span>{!! $commissionGrowth['is_positive'] ? '&uarr;' : '&darr;' !!} {{ $commissionGrowth['signed'] }}</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
                <div class="text-[10px] text-slate-400 font-semibold mt-1">
                    ₹{{ number_format($totalCommission / 100000, 2) }} L all-time revenue
                </div>
            </div>
        </a>

    </div>

    <!-- 3. Middle Section: Real Trend Chart, Donut Breakdown & Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Loan Applications Trend (Real Monthly Database Values) -->
        <div class="lg:col-span-5 bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#172B45]">Loan Applications Trend</h2>
                        <p class="text-[11px] text-slate-400 font-medium">Actual monthly volume & disbursement for {{ date('Y') }}</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <span class="flex items-center gap-1.5 text-[#64748B]">
                            <span class="w-2.5 h-2.5 rounded bg-[#38BDF8]"></span> Applications
                        </span>
                        <span class="flex items-center gap-1.5 text-[#64748B]">
                            <span class="w-2 h-2 rounded-full border-2 border-[#F97316] bg-white"></span> Disbursed (₹ Cr)
                        </span>
                    </div>
                </div>

                <!-- Dynamic SVG Chart Scaled to Real Database Data -->
                <div class="w-full overflow-x-auto">
                    <svg viewBox="0 0 460 220" class="w-full h-auto select-none" preserveAspectRatio="xMidYMid meet">
                        <!-- Horizontal Grid Lines -->
                        <line x1="30" y1="20" x2="430" y2="20" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="55" x2="430" y2="55" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="90" x2="430" y2="90" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="125" x2="430" y2="125" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="160" x2="430" y2="160" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="195" x2="430" y2="195" stroke="#E2E8F0" stroke-width="1" />

                        <!-- Left Axis (Applications Max) -->
                        <text x="25" y="24" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">{{ $maxApps }}</text>
                        <text x="25" y="110" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">{{ round($maxApps / 2) }}</text>
                        <text x="25" y="198" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">0</text>

                        <!-- Right Axis (Disbursed Cr Max) -->
                        <text x="435" y="24" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">{{ $maxDisbCr }}</text>
                        <text x="435" y="110" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">{{ round($maxDisbCr / 2, 1) }}</text>
                        <text x="435" y="198" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">0</text>

                        <!-- Real Monthly Application Bars -->
                        @foreach($monthlyData as $idx => $mRow)
                            @php
                                $barX = 42 + ($idx * 32);
                                $fillColor = $mRow['applications'] > 0 ? '#38BDF8' : '#F1F5F9';
                            @endphp
                            <rect x="{{ $barX }}" y="{{ $mRow['bar_y'] }}" width="16" height="{{ $mRow['bar_height'] }}" rx="3" fill="{{ $fillColor }}">
                                <title>{{ $mRow['month_name'] }}: {{ $mRow['applications'] }} applications, ₹{{ $mRow['disbursed_cr'] }} Cr disbursed</title>
                            </rect>
                        @endforeach

                        <!-- Connecting Real Trend Line -->
                        @if($polylineString)
                            <polyline fill="none" stroke="#F97316" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                      points="{{ $polylineString }}" />
                        @endif

                        <!-- Trend Line Circles -->
                        @foreach($svgCircles as $pt)
                            <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2">
                                <title>₹{{ $pt['cr'] }} Cr disbursed</title>
                            </circle>
                        @endforeach

                        <!-- Month Labels -->
                        @foreach($monthlyData as $idx => $mRow)
                            @php $lblX = 50 + ($idx * 32); @endphp
                            <text x="{{ $lblX }}" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">{{ $mRow['month_name'] }}</text>
                        @endforeach
                    </svg>
                </div>
            </div>
        </div>

        <!-- Real Application Status Donut Breakdown -->
        <div class="lg:col-span-3 bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#172B45] mb-4">Application Status</h2>
                
                <div class="flex flex-col items-center justify-center gap-4 py-1">
                    <!-- SVG Donut Chart with Dynamic Offsets -->
                    <div class="relative w-36 h-36 shrink-0">
                        <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
                            <!-- Background Ring -->
                            <circle cx="50" cy="50" r="38" fill="none" stroke="#F8FAFC" stroke-width="13" />
                            
                            <!-- Dynamic Slices for Real Statuses -->
                            @foreach($statusDonut as $st)
                                @if($st['count'] > 0)
                                    <circle cx="50" cy="50" r="38" fill="none" stroke="{{ $st['color'] }}" stroke-width="13"
                                            stroke-dasharray="{{ $st['stroke_dash'] }}" 
                                            stroke-dashoffset="{{ $st['stroke_offset'] }}">
                                        <title>{{ $st['name'] }}: {{ $st['count'] }} ({{ $st['percentage'] }}%)</title>
                                    </circle>
                                @endif
                            @endforeach
                        </svg>

                        <!-- Center Count Label -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-lg font-black text-[#172B45] leading-none">{{ number_format($totalAppsForDonut) }}</span>
                            <span class="text-[10px] text-slate-400 font-bold mt-0.5">Applications</span>
                        </div>
                    </div>

                    <!-- Legend Breakdown with Real Numbers -->
                    <div class="space-y-1.5 text-xs font-semibold w-full">
                        @foreach($statusDonut as $st)
                            <div class="flex items-center justify-between py-0.5">
                                <span class="flex items-center gap-1.5 text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $st['color'] }};"></span>
                                    <span>{{ $st['name'] }}</span>
                                </span>
                                <span class="font-bold text-slate-900">
                                    {{ $st['percentage'] }}% 
                                    <span class="text-slate-400 font-normal">({{ number_format($st['count']) }})</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities Feed (Bound to Real ActivityLog) -->
        <div class="lg:col-span-4 bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-[#172B45]">Recent Activities</h2>
                    <a href="{{ route('admin.dashboard.activities') }}" class="text-xs font-bold text-[#F4511E] hover:text-[#E64A19] transition flex items-center gap-1">
                        <span>View All</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentActivities as $act)
                        <div class="flex items-start gap-3 text-xs">
                            <div class="w-7 h-7 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-[#172B45] truncate">{{ $act->action ?: 'Activity' }}</p>
                                <p class="text-[#64748B] text-[11px] truncate">{{ $act->user->name ?? 'System' }} &bull; {{ $act->description }}</p>
                            </div>
                            <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $act->created_at ? $act->created_at->diffForHumans(null, true) : 'just now' }}</span>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400">
                            <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                            <p class="text-xs font-medium">No recent activity logs recorded.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- 4. Bottom Section: Recent Loan Applications Table & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Recent Loan Applications Table (100% Real Database Records) -->
        <div class="lg:col-span-8 bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-[#172B45]">Recent Loan Applications</h2>
                    <p class="text-[11px] text-[#64748B] font-medium">Latest incoming files across personal, business and property categories</p>
                </div>
                <a href="{{ route('admin.applications') }}" class="text-xs font-bold text-[#F4511E] hover:text-[#E64A19] transition flex items-center gap-1">
                    <span>View All</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-bold border-b border-[#E8EDF3]">
                            <th class="pb-3 font-bold">App ID</th>
                            <th class="pb-3 font-bold">Customer</th>
                            <th class="pb-3 font-bold">Loan Product</th>
                            <th class="pb-3 font-bold">Partner / Sourced By</th>
                            <th class="pb-3 font-bold">Amount</th>
                            <th class="pb-3 font-bold">Status</th>
                            <th class="pb-3 font-bold">Applied On</th>
                            <th class="pb-3 font-bold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/80 font-medium">
                        @forelse($recentApplications as $app)
                            @php
                                $statusPill = match(strtolower($app->status ?? '')) {
                                    'approved', 'sanctioned', 'disbursed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'under review', 'in process', 'submitted' => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'document', 'verified', 'draft' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'rejected', 'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-slate-50 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 font-bold text-[#06345B] font-mono">#{{ $app->application_no }}</td>
                                <td class="py-3 font-bold text-[#172B45]">{{ $app->customer->user->name ?? 'Customer' }}</td>
                                <td class="py-3 text-[#64748B]">{{ $app->product->name ?? 'Loan Product' }}</td>
                                <td class="py-3 text-slate-500">
                                    {{ $app->partner->user->name ?? ($app->partner->company_name ?? 'Direct Online') }}
                                </td>
                                <td class="py-3 font-black text-[#172B45]">₹{{ number_format($app->requested_amount) }}</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $statusPill }}">
                                        {{ $app->status }}
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500 font-mono">{{ $app->created_at ? $app->created_at->format('d M Y') : '—' }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.applications', ['search' => $app->application_no]) }}" 
                                       class="p-1 text-slate-400 hover:text-[#F4511E] transition" title="View Application Details">
                                        <i data-lucide="eye" class="w-4 h-4 inline"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-slate-400">
                                    <i data-lucide="file-question" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    <p class="text-xs font-semibold">No loan applications found for the selected timeframe.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions Grid (6 Pastel Action Tiles) -->
        <div class="lg:col-span-4 bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-[#E8EDF3] shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#172B45] mb-4">Quick Actions</h2>
                
                <div class="grid grid-cols-3 gap-3">
                    <!-- Action 1: New Customer -->
                    <a href="{{ route('admin.users') }}" class="p-3 rounded-2xl bg-[#EFF6FF] hover:bg-[#DBEAFE] border border-blue-100 transition flex flex-col items-center justify-center text-center group shadow-2xs hover:shadow-xs">
                        <div class="w-8 h-8 rounded-xl text-[#2563EB] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">New Customer</span>
                    </a>

                    <!-- Action 2: New Application -->
                    <a href="{{ route('admin.applications') }}" class="p-3 rounded-2xl bg-[#FFF7ED] hover:bg-[#FFEDD5] border border-orange-100 transition flex flex-col items-center justify-center text-center group shadow-2xs hover:shadow-xs">
                        <div class="w-8 h-8 rounded-xl text-[#EA580C] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="file-plus" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Applications</span>
                    </a>

                    <!-- Action 3: Add Lead -->
                    <a href="{{ route('admin.leads') }}" class="p-3 rounded-2xl bg-[#F0FDF4] hover:bg-[#DCFCE7] border border-emerald-100 transition flex flex-col items-center justify-center text-center group shadow-2xs hover:shadow-xs">
                        <div class="w-8 h-8 rounded-xl text-[#16A34A] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="crosshair" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Leads Queue</span>
                    </a>

                    <!-- Action 4: Create Scheme -->
                    <a href="{{ route('admin.lenders.schemes') }}" class="p-3 rounded-2xl bg-[#FAF5FF] hover:bg-[#F3E8FF] border border-purple-100 transition flex flex-col items-center justify-center text-center group shadow-2xs hover:shadow-xs">
                        <div class="w-8 h-8 rounded-xl text-[#9333EA] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Rate Schemes</span>
                    </a>

                    <!-- Action 5: Process Payout -->
                    <a href="{{ route('admin.finance.payouts') }}" class="p-3 rounded-2xl bg-[#FFF1F2] hover:bg-[#FFE4E6] border border-rose-100 transition flex flex-col items-center justify-center text-center group shadow-2xs hover:shadow-xs">
                        <div class="w-8 h-8 rounded-xl text-[#E11D48] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="indian-rupee" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Process Payout</span>
                    </a>

                    <!-- Action 6: Send Notification -->
                    <a href="{{ route('admin.support.notifications') }}" class="p-3 rounded-2xl bg-[#F0F9FF] hover:bg-[#E0F2FE] border border-sky-100 transition flex flex-col items-center justify-center text-center group shadow-2xs hover:shadow-xs">
                        <div class="w-8 h-8 rounded-xl text-[#0284C7] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Send Alert</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
