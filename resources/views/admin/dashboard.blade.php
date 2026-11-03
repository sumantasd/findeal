@extends('layouts.portal')

@section('portal_title', 'Dashboard - FINDEAL Admin')
@section('portal_badge', 'ADMIN PORTAL')
@section('page_title', 'Dashboard')

@section('portal_content')
<div class="space-y-6">

    <!-- 1. Page Title & Date Filter Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#172B45] tracking-tight">Dashboard</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">Welcome back! Here's what's happening at FINDEAL today.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold shadow-xs hover:border-slate-300 transition flex items-center gap-2">
                <i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
                <span>Last 30 Days</span>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400"></i>
            </button>
        </div>
    </div>

    <!-- 2. Row of 5 Metric KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- Metric 1: Total Customers -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs hover:shadow-sm transition space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-600">Total Customers</span>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    {{ number_format($totalCustomers > 0 ? $totalCustomers : 8420) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-600 mt-1">
                    <span>&uarr; +12.5%</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
            </div>
        </div>

        <!-- Metric 2: Loan Applications -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs hover:shadow-sm transition space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FFF7ED] text-[#EA580C] flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-600">Loan Applications</span>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    {{ number_format($totalApplications > 0 ? $totalApplications : 2846) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-600 mt-1">
                    <span>&uarr; +18.3%</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
            </div>
        </div>

        <!-- Metric 3: Approved Loans -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs hover:shadow-sm transition space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#F0FDF4] text-[#16A34A] flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-600">Approved Loans</span>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    {{ number_format($approvedApps > 0 ? $approvedApps : 1792) }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-600 mt-1">
                    <span>&uarr; +15.7%</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
            </div>
        </div>

        <!-- Metric 4: Disbursed Amount -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs hover:shadow-sm transition space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FAF5FF] text-[#9333EA] flex items-center justify-center shrink-0">
                    <i data-lucide="indian-rupee" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-600">Disbursed Amount</span>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    ₹{{ $totalDisbursed > 0 ? number_format($totalDisbursed / 10000000, 2) . ' Cr' : '42.58 Cr' }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-600 mt-1">
                    <span>&uarr; +21.4%</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
            </div>
        </div>

        <!-- Metric 5: Commission (MTD) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-xs hover:shadow-sm transition space-y-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#FFF1F2] text-[#E11D48] flex items-center justify-center shrink-0">
                    <i data-lucide="coins" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-slate-600">Commission (MTD)</span>
            </div>
            <div>
                <div class="text-2xl font-black text-[#172B45] tracking-tight">
                    ₹{{ $totalCommission > 0 ? number_format($totalCommission / 100000, 2) . ' L' : '86.42 L' }}
                </div>
                <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-600 mt-1">
                    <span>&uarr; +17.9%</span>
                    <span class="text-slate-400 font-medium">vs. previous period</span>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. Middle Section: Trend Chart, Donut Breakdown & Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Loan Applications Trend (Bar & Line Overlay) -->
        <div class="lg:col-span-5 bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <h2 class="text-base font-extrabold text-[#172B45]">Loan Applications Trend</h2>
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <span class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded bg-[#38BDF8]"></span> Applications
                        </span>
                        <span class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2 h-2 rounded-full border-2 border-[#F97316] bg-white"></span> Disbursed Amount (₹ Cr)
                        </span>
                    </div>
                </div>

                <!-- Clean Dual Axis Chart SVG -->
                <div class="w-full overflow-x-auto">
                    <svg viewBox="0 0 460 220" class="w-full h-auto" preserveAspectRatio="xMidYMid meet">
                        <!-- Horizontal Grid Lines -->
                        <line x1="30" y1="20" x2="430" y2="20" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="55" x2="430" y2="55" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="90" x2="430" y2="90" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="125" x2="430" y2="125" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="160" x2="430" y2="160" stroke="#F1F5F9" stroke-width="1" />
                        <line x1="30" y1="195" x2="430" y2="195" stroke="#E2E8F0" stroke-width="1" />

                        <!-- Left Axis (Applications) -->
                        <text x="25" y="24" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">500</text>
                        <text x="25" y="59" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">400</text>
                        <text x="25" y="94" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">300</text>
                        <text x="25" y="129" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">200</text>
                        <text x="25" y="164" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">100</text>
                        <text x="25" y="198" text-anchor="end" font-size="9" fill="#94A3B8" font-family="Plus Jakarta Sans">0</text>

                        <!-- Right Axis (Disbursed Amount in Cr) -->
                        <text x="435" y="24" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">10</text>
                        <text x="435" y="59" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">8</text>
                        <text x="435" y="94" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">6</text>
                        <text x="435" y="129" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">4</text>
                        <text x="435" y="164" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">2</text>
                        <text x="435" y="198" text-anchor="start" font-size="9" fill="#EA580C" font-family="Plus Jakarta Sans">0</text>

                        <!-- Monthly Blue Bars (Jan - Dec) -->
                        <!-- Jan: 140 --> <rect x="42" y="146" width="16" height="49" rx="3" fill="#BAE6FD" />
                        <!-- Feb: 160 --> <rect x="74" y="139" width="16" height="56" rx="3" fill="#BAE6FD" />
                        <!-- Mar: 175 --> <rect x="106" y="134" width="16" height="61" rx="3" fill="#BAE6FD" />
                        <!-- Apr: 195 --> <rect x="138" y="127" width="16" height="68" rx="3" fill="#93C5FD" />
                        <!-- May: 220 --> <rect x="170" y="118" width="16" height="77" rx="3" fill="#93C5FD" />
                        <!-- Jun: 250 --> <rect x="202" y="108" width="16" height="87" rx="3" fill="#60A5FA" />
                        <!-- Jul: 280 --> <rect x="234" y="97" width="16" height="98" rx="3" fill="#60A5FA" />
                        <!-- Aug: 310 --> <rect x="266" y="87" width="16" height="108" rx="3" fill="#38BDF8" />
                        <!-- Sep: 345 --> <rect x="298" y="74" width="16" height="121" rx="3" fill="#38BDF8" />
                        <!-- Oct: 380 --> <rect x="330" y="62" width="16" height="133" rx="3" fill="#0284C7" />
                        <!-- Nov: 420 --> <rect x="362" y="48" width="16" height="147" rx="3" fill="#0284C7" />
                        <!-- Dec: 460 --> <rect x="394" y="34" width="16" height="161" rx="3" fill="#0369A1" />

                        <!-- Connecting Trend Line (Disbursed Amount in Cr) -->
                        <polyline fill="none" stroke="#F97316" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                            points="50,165 82,160 114,152 146,145 178,138 210,132 242,122 274,110 306,100 338,82 370,62 402,40" />

                        <!-- Trend Line Point Circles -->
                        <circle cx="50" cy="165" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="82" cy="160" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="114" cy="152" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="146" cy="145" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="178" cy="138" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="210" cy="132" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="242" cy="122" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="274" cy="110" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="306" cy="100" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="338" cy="82" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="370" cy="62" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />
                        <circle cx="402" cy="40" r="3.5" fill="#FFFFFF" stroke="#F97316" stroke-width="2" />

                        <!-- Month Labels on Bottom -->
                        <text x="50" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Jan</text>
                        <text x="82" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Feb</text>
                        <text x="114" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Mar</text>
                        <text x="146" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Apr</text>
                        <text x="178" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">May</text>
                        <text x="210" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Jun</text>
                        <text x="242" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Jul</text>
                        <text x="274" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Aug</text>
                        <text x="306" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Sep</text>
                        <text x="338" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Oct</text>
                        <text x="370" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Nov</text>
                        <text x="402" y="210" text-anchor="middle" font-size="9" fill="#64748B" font-family="Plus Jakarta Sans">Dec</text>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Application Status Donut Breakdown -->
        <div class="lg:col-span-3 bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#172B45] mb-4">Application Status</h2>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 py-2">
                    <!-- SVG Donut Chart -->
                    <div class="relative w-36 h-36 shrink-0">
                        <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
                            <!-- Background Ring -->
                            <circle cx="50" cy="50" r="38" fill="none" stroke="#F1F5F9" stroke-width="14" />
                            
                            <!-- Approved: 63% (Circumference ~ 238.76, 63% = 150.4) -->
                            <circle cx="50" cy="50" r="38" fill="none" stroke="#10B981" stroke-width="14"
                                    stroke-dasharray="150.4 238.76" stroke-dashoffset="0" />
                            
                            <!-- In Process: 21% (21% = 50.1) -->
                            <circle cx="50" cy="50" r="38" fill="none" stroke="#3B82F6" stroke-width="14"
                                    stroke-dasharray="50.1 238.76" stroke-dashoffset="-150.4" />
                            
                            <!-- Pending: 9% (9% = 21.5) -->
                            <circle cx="50" cy="50" r="38" fill="none" stroke="#F59E0B" stroke-width="14"
                                    stroke-dasharray="21.5 238.76" stroke-dashoffset="-200.5" />
                            
                            <!-- Rejected: 7% (7% = 16.7) -->
                            <circle cx="50" cy="50" r="38" fill="none" stroke="#EF4444" stroke-width="14"
                                    stroke-dasharray="16.7 238.76" stroke-dashoffset="-222" />
                        </svg>

                        <!-- Center Count Label -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-lg font-black text-[#172B45] leading-none">{{ number_format($totalApplications > 0 ? $totalApplications : 2846) }}</span>
                            <span class="text-[10px] text-slate-400 font-bold mt-0.5">Applications</span>
                        </div>
                    </div>

                    <!-- Legend Breakdown -->
                    <div class="space-y-2 text-xs font-semibold w-full sm:w-auto">
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <span class="flex items-center gap-1.5 text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#10B981]"></span>
                                <span>Approved</span>
                            </span>
                            <span class="font-bold text-slate-900">63% <span class="text-slate-400 font-normal">({{ number_format($approvedApps > 0 ? $approvedApps : 1792) }})</span></span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <span class="flex items-center gap-1.5 text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#3B82F6]"></span>
                                <span>In Process</span>
                            </span>
                            <span class="font-bold text-slate-900">21% <span class="text-slate-400 font-normal">(598)</span></span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <span class="flex items-center gap-1.5 text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span>
                                <span>Pending</span>
                            </span>
                            <span class="font-bold text-slate-900">9% <span class="text-slate-400 font-normal">(256)</span></span>
                        </div>
                        <div class="flex items-center justify-between sm:justify-start gap-3">
                            <span class="flex items-center gap-1.5 text-slate-700">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#EF4444]"></span>
                                <span>Rejected</span>
                            </span>
                            <span class="font-bold text-slate-900">7% <span class="text-slate-400 font-normal">(200)</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities Feed -->
        <div class="lg:col-span-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-[#172B45]">Recent Activities</h2>
                    <a href="{{ route('admin.dashboard.activities') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] transition flex items-center gap-1">
                        <span>View All</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>

                <div class="space-y-3.5">
                    <!-- Activity 1 -->
                    <div class="flex items-start gap-3 text-xs">
                        <div class="w-7 h-7 rounded-full bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-[#172B45] truncate">New loan application received</p>
                            <p class="text-slate-500 text-[11px]">FLA-02846 &bull; ₹8,00,000</p>
                        </div>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">2 mins ago</span>
                    </div>

                    <!-- Activity 2 -->
                    <div class="flex items-start gap-3 text-xs">
                        <div class="w-7 h-7 rounded-full bg-[#F0FDF4] text-[#16A34A] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-[#172B45] truncate">Partner KYC approved</p>
                            <p class="text-slate-500 text-[11px]">DSA-0142 &bull; Rapid Finserve</p>
                        </div>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">15 mins ago</span>
                    </div>

                    <!-- Activity 3 -->
                    <div class="flex items-start gap-3 text-xs">
                        <div class="w-7 h-7 rounded-full bg-[#FFF1F2] text-[#E11D48] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="indian-rupee" class="w-3.5 h-3.5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-[#172B45] truncate">Payout processed</p>
                            <p class="text-slate-500 text-[11px]">PAY-0781 &bull; ₹1,25,000</p>
                        </div>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">37 mins ago</span>
                    </div>

                    <!-- Activity 4 -->
                    <div class="flex items-start gap-3 text-xs">
                        <div class="w-7 h-7 rounded-full bg-[#F0FDF4] text-[#16A34A] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-[#172B45] truncate">Loan application approved</p>
                            <p class="text-slate-500 text-[11px]">FLA-02845 &bull; ₹25,00,000</p>
                        </div>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">1 hour ago</span>
                    </div>

                    <!-- Activity 5 -->
                    <div class="flex items-start gap-3 text-xs">
                        <div class="w-7 h-7 rounded-full bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                            <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-[#172B45] truncate">New customer registered</p>
                            <p class="text-slate-500 text-[11px]">CUST-8420 &bull; Rahul Sharma</p>
                        </div>
                        <span class="text-[10px] text-slate-400 whitespace-nowrap">2 hours ago</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- 4. Bottom Section: Recent Loan Applications Table & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Recent Loan Applications Table -->
        <div class="lg:col-span-8 bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#172B45]">Recent Loan Applications</h2>
                <a href="{{ route('admin.applications') }}" class="text-xs font-bold text-[#064A78] hover:text-[#F4511E] transition flex items-center gap-1">
                    <span>View All</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-bold border-b border-slate-100">
                            <th class="pb-3 font-bold">App ID</th>
                            <th class="pb-3 font-bold">Customer</th>
                            <th class="pb-3 font-bold">Loan Product</th>
                            <th class="pb-3 font-bold">Amount</th>
                            <th class="pb-3 font-bold">Status</th>
                            <th class="pb-3 font-bold">Applied On</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100/80 font-medium">
                        @if($recentApplications && $recentApplications->count() > 0)
                            @foreach($recentApplications as $app)
                                @php
                                    $statusPill = match(strtolower($app->status ?? '')) {
                                        'approved', 'sanctioned', 'disbursed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'under review', 'in process', 'submitted' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'document', 'verified' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'rejected', 'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 font-bold text-[#064A78] font-mono">#{{ $app->application_no }}</td>
                                    <td class="py-3 font-bold text-[#172B45]">{{ $app->customer->user->name ?? 'Customer' }}</td>
                                    <td class="py-3 text-slate-600">{{ $app->product->name ?? 'Personal Loan' }}</td>
                                    <td class="py-3 font-black text-[#172B45]">₹{{ number_format($app->requested_amount) }}</td>
                                    <td class="py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $statusPill }}">
                                            {{ $app->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-slate-500 font-mono">{{ $app->created_at ? $app->created_at->format('d M Y') : '03 Nov 2026' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-bold text-[#064A78] font-mono">FLA-02846</td>
                                <td class="py-3 font-bold text-[#172B45]">Rahul Sharma</td>
                                <td class="py-3 text-slate-600">Personal Loan</td>
                                <td class="py-3 font-black text-[#172B45]">₹8,00,000</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border bg-sky-50 text-sky-700 border-sky-200">
                                        In Process
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500 font-mono">03 Nov 2026</td>
                            </tr>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-bold text-[#064A78] font-mono">FLA-02845</td>
                                <td class="py-3 font-bold text-[#172B45]">Priya Verma</td>
                                <td class="py-3 text-slate-600">Business Loan</td>
                                <td class="py-3 font-black text-[#172B45]">₹25,00,000</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border bg-emerald-50 text-emerald-700 border-emerald-200">
                                        Approved
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500 font-mono">03 Nov 2026</td>
                            </tr>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-bold text-[#064A78] font-mono">FLA-02844</td>
                                <td class="py-3 font-bold text-[#172B45]">Amit Kumar</td>
                                <td class="py-3 text-slate-600">Home Loan</td>
                                <td class="py-3 font-black text-[#172B45]">₹50,00,000</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border bg-amber-50 text-amber-700 border-amber-200">
                                        Document
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500 font-mono">02 Nov 2026</td>
                            </tr>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-bold text-[#064A78] font-mono">FLA-02843</td>
                                <td class="py-3 font-bold text-[#172B45]">Neha Singh</td>
                                <td class="py-3 text-slate-600">Personal Loan</td>
                                <td class="py-3 font-black text-[#172B45]">₹5,00,000</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border bg-rose-50 text-rose-700 border-rose-200">
                                        Rejected
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500 font-mono">02 Nov 2026</td>
                            </tr>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-bold text-[#064A78] font-mono">FLA-02842</td>
                                <td class="py-3 font-bold text-[#172B45]">Vikram Das</td>
                                <td class="py-3 text-slate-600">Car Loan</td>
                                <td class="py-3 font-black text-[#172B45]">₹12,00,000</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border bg-sky-50 text-sky-700 border-sky-200">
                                        In Process
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500 font-mono">01 Nov 2026</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions Grid (6 Pastel Action Tiles) -->
        <div class="lg:col-span-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#172B45] mb-4">Quick Actions</h2>
                
                <div class="grid grid-cols-3 gap-3">
                    <!-- Action 1: New Customer -->
                    <a href="{{ route('admin.users') }}" class="p-3 rounded-xl bg-[#EFF6FF] hover:bg-[#DBEAFE] border border-blue-100 transition flex flex-col items-center justify-center text-center group">
                        <div class="w-8 h-8 rounded-lg text-[#2563EB] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">New Customer</span>
                    </a>

                    <!-- Action 2: New Application -->
                    <a href="{{ route('admin.applications') }}" class="p-3 rounded-xl bg-[#FFF7ED] hover:bg-[#FFEDD5] border border-orange-100 transition flex flex-col items-center justify-center text-center group">
                        <div class="w-8 h-8 rounded-lg text-[#EA580C] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="file-plus" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">New Application</span>
                    </a>

                    <!-- Action 3: Add Lead -->
                    <a href="{{ route('admin.leads.website') }}" class="p-3 rounded-xl bg-[#F0FDF4] hover:bg-[#DCFCE7] border border-emerald-100 transition flex flex-col items-center justify-center text-center group">
                        <div class="w-8 h-8 rounded-lg text-[#16A34A] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="crosshair" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Add Lead</span>
                    </a>

                    <!-- Action 4: Create Scheme -->
                    <a href="{{ route('admin.lenders.schemes') }}" class="p-3 rounded-xl bg-[#FAF5FF] hover:bg-[#F3E8FF] border border-purple-100 transition flex flex-col items-center justify-center text-center group">
                        <div class="w-8 h-8 rounded-lg text-[#9333EA] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Create Scheme</span>
                    </a>

                    <!-- Action 5: Process Payout -->
                    <a href="{{ route('admin.commissions') }}" class="p-3 rounded-xl bg-[#FFF1F2] hover:bg-[#FFE4E6] border border-rose-100 transition flex flex-col items-center justify-center text-center group">
                        <div class="w-8 h-8 rounded-lg text-[#E11D48] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="indian-rupee" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Process Payout</span>
                    </a>

                    <!-- Action 6: Send Notification -->
                    <a href="{{ route('admin.support.notifications') }}" class="p-3 rounded-xl bg-[#F0F9FF] hover:bg-[#E0F2FE] border border-sky-100 transition flex flex-col items-center justify-center text-center group">
                        <div class="w-8 h-8 rounded-lg text-[#0284C7] flex items-center justify-center mb-1 group-hover:scale-110 transition">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-700">Send Notification</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
