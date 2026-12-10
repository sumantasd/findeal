@extends('layouts.portal')

@section('portal_title', 'Pending Tasks Queue - FINDEAL Admin')
@section('page_title', 'Operational Pending Tasks')

@section('portal_content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#F4511E]/10 text-[#F4511E]">Action Required</span>
                <span class="text-xs text-slate-400 font-semibold">• Live Operations Queue</span>
            </div>
            <h1 class="text-xl md:text-2xl font-black text-[#172B45] tracking-tight mt-1">Pending Administrative Tasks</h1>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Aggregated task queue requiring staff assignment, document verification, underwriting review, or payout authorization.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-black flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                <span>{{ number_format($totalTasks) }} Total Pending Tasks</span>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Overview
            </a>
        </div>
    </div>

    <!-- Category Tabs Navigation -->
    <div class="bg-white p-2 rounded-2xl border border-slate-200/80 shadow-sm overflow-x-auto">
        <nav class="flex items-center gap-1.5 min-w-max text-xs font-bold">
            <!-- All Tasks -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'all'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'all' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="layers" class="w-4 h-4"></i>
                <span>All Tasks</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $categoryCounts['all'] ?? 0 }}
                </span>
            </a>

            <!-- Leads -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'leads'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'leads' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Leads Queue</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'leads' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-700' }}">
                    {{ $categoryCounts['leads'] ?? 0 }}
                </span>
            </a>

            <!-- Applications -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'applications'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'applications' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Loan Reviews</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'applications' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $categoryCounts['applications'] ?? 0 }}
                </span>
            </a>

            <!-- Documents -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'documents'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'documents' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Doc Verification</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'documents' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-700' }}">
                    {{ $categoryCounts['documents'] ?? 0 }}
                </span>
            </a>

            <!-- Finance -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'finance'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'finance' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="wallet" class="w-4 h-4"></i>
                <span>Finance & Payouts</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'finance' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $categoryCounts['finance'] ?? 0 }}
                </span>
            </a>

            <!-- DSA -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'dsa'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'dsa' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Partner Onboarding</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'dsa' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $categoryCounts['dsa'] ?? 0 }}
                </span>
            </a>

            <!-- Support -->
            <a href="{{ route('admin.dashboard.tasks', array_merge(request()->except(['category', 'page']), ['category' => 'support'])) }}"
               class="px-4 py-2 rounded-xl transition flex items-center gap-2 {{ $selectedCategory === 'support' ? 'bg-[#06345B] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                <i data-lucide="help-circle" class="w-4 h-4"></i>
                <span>Support Desk</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $selectedCategory === 'support' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">
                    {{ $categoryCounts['support'] ?? 0 }}
                </span>
            </a>
        </nav>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.dashboard.tasks') }}" class="flex flex-col md:flex-row items-center justify-between gap-4">
            <input type="hidden" name="category" value="{{ $selectedCategory }}">

            <!-- Left: Search Box -->
            <div class="relative w-full md:w-80">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Search title, party, reference ID..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-medium text-slate-700 bg-slate-50/50">
            </div>

            <!-- Right: Priority Filter & Buttons -->
            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-end">
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">Priority:</span>
                    <select name="priority" class="px-3 py-1.5 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-[#F4511E] font-semibold text-slate-700 bg-slate-50/50">
                        <option value="all" {{ $selectedPriority === 'all' ? 'selected' : '' }}>All Priorities ({{ $priorityCounts['all'] ?? 0 }})</option>
                        <option value="high" {{ $selectedPriority === 'high' ? 'selected' : '' }}>High Priority ({{ $priorityCounts['high'] ?? 0 }})</option>
                        <option value="medium" {{ $selectedPriority === 'medium' ? 'selected' : '' }}>Medium Priority ({{ $priorityCounts['medium'] ?? 0 }})</option>
                        <option value="low" {{ $selectedPriority === 'low' ? 'selected' : '' }}>Low Priority ({{ $priorityCounts['low'] ?? 0 }})</option>
                    </select>
                </div>

                <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="filter" class="w-3.5 h-3.5"></i> Apply
                </button>

                @if($searchQuery || $selectedPriority !== 'all' || $selectedCategory !== 'all')
                    <a href="{{ route('admin.dashboard.tasks') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tasks List -->
    <div class="space-y-3">
        @forelse($paginator as $task)
        @php
            $priorityBadge = 'bg-slate-100 text-slate-600 border-slate-200';
            $borderAccent = 'border-l-slate-400';
            if (strtolower($task['priority']) === 'high') {
                $priorityBadge = 'bg-rose-50 text-rose-700 border-rose-200';
                $borderAccent = 'border-l-rose-500';
            } elseif (strtolower($task['priority']) === 'medium') {
                $priorityBadge = 'bg-amber-50 text-amber-700 border-amber-200';
                $borderAccent = 'border-l-amber-500';
            } elseif (strtolower($task['priority']) === 'low') {
                $priorityBadge = 'bg-sky-50 text-sky-700 border-sky-200';
                $borderAccent = 'border-l-sky-500';
            }
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200/80 border-l-4 {{ $borderAccent }} shadow-sm p-5 hover:shadow-md transition">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <!-- Task Details Left -->
                <div class="space-y-2 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <!-- Category Badge -->
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-slate-100 text-[#06345B]">
                            {{ $task['category_label'] }}
                        </span>

                        <!-- Priority Badge -->
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $priorityBadge }}">
                            {{ $task['priority'] }} Priority
                        </span>

                        <!-- Status Badge -->
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                            Status: {{ $task['status'] }}
                        </span>

                        <!-- Overdue / Due Date Tag -->
                        @if($task['is_overdue'])
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-50 text-rose-600 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3 h-3"></i> Overdue ({{ $task['due_date'] }})
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold text-slate-500 flex items-center gap-1">
                                <i data-lucide="clock" class="w-3 h-3 text-slate-400"></i> Due in {{ $task['due_date'] }}
                            </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h3 class="text-sm md:text-base font-extrabold text-[#172B45] tracking-tight">
                        {{ $task['title'] }}
                    </h3>

                    <!-- Description -->
                    <p class="text-xs text-slate-600 font-medium leading-relaxed">
                        {{ $task['description'] }}
                    </p>

                    <!-- Metadata Chips -->
                    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 pt-1 font-medium">
                        <span class="flex items-center gap-1.5 font-bold text-[#06345B]">
                            <i data-lucide="hash" class="w-3.5 h-3.5 text-slate-400"></i> {{ $task['related_entity'] }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="user" class="w-3.5 h-3.5 text-slate-400"></i> {{ $task['related_party'] }}
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i data-lucide="briefcase" class="w-3.5 h-3.5 text-slate-400"></i> Desk: <strong class="text-slate-700 font-semibold">{{ $task['assigned_to'] }}</strong>
                        </span>
                        <span class="text-slate-400 text-[11px]">
                            Created: {{ $task['created_at']->format('M d, Y h:i A') }}
                        </span>
                    </div>
                </div>

                <!-- Action Buttons Right -->
                <div class="flex items-center gap-2 self-start lg:self-center shrink-0">
                    <a href="{{ $task['details_url'] }}" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition flex items-center gap-1">
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Inspect
                    </a>
                    <a href="{{ $task['action_url'] }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d84315] text-white text-xs font-black transition flex items-center gap-1.5 shadow-sm">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i> {{ $task['action_label'] }}
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-12 text-center">
            <div class="max-w-xs mx-auto space-y-3">
                <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center">
                    <i data-lucide="check-check" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black text-[#172B45]">All Caught Up!</h3>
                <p class="text-xs text-slate-500">There are no operational pending tasks in this category or matching your search criteria.</p>
                <a href="{{ route('admin.dashboard.tasks') }}" class="inline-block px-4 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold transition">
                    View All Categories
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($paginator->hasPages())
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
        {{ $paginator->links() }}
    </div>
    @endif
</div>
@endsection
