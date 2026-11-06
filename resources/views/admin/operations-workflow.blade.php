@extends('layouts.portal')

@section('portal_title', 'Workflow Automation - FINDEAL Admin')
@section('page_title', 'System Automation & Pipeline Workflows')

@section('portal_content')
<div class="space-y-6">

    <!-- Header Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 font-semibold mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#F4511E] transition">Dashboard</a>
                <span>/</span>
                <span>Operations & Tasks</span>
                <span>/</span>
                <span class="text-[#172B45]">Workflow Automation</span>
            </div>
            <h1 class="text-xl font-black text-[#172B45] tracking-tight">Business Process Automation Engine</h1>
            <p class="text-xs text-slate-500 font-medium">Event-driven loan lifecycle triggers, automatic queue routing, maker-checker financial handoffs, and notification dispatchers.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-black border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Automation Daemon Active
            </span>
        </div>
    </div>

    <!-- Loan Lifecycle Pipeline Volume Monitors -->
    <div class="bg-white p-5 rounded-3xl border border-[#E8EDF3] shadow-xs">
        <h3 class="text-xs font-black text-[#172B45] uppercase tracking-wider mb-3 flex items-center gap-2">
            <i data-lucide="git-branch" class="w-4 h-4 text-[#F4511E]"></i> Automated Pipeline Stage Volume Monitors
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
            @foreach($stages as $stage => $count)
                <div class="p-3 rounded-2xl border border-[#E8EDF3] bg-[#F8FAFC] text-center">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">{{ $stage }}</span>
                    <span class="text-xl font-black text-[#172B45] mt-0.5 block">{{ $count }}</span>
                    <span class="text-[9px] text-slate-400 font-semibold mt-1 block">Active Files</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 8 Standard Business Workflows Grid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-black text-[#172B45] flex items-center gap-2">
                <i data-lucide="cpu" class="w-4 h-4 text-[#06345B]"></i> Standard Core Business Automations
            </h3>
            <span class="text-xs font-bold text-slate-400">8 Active Automation Nodes</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($workflows as $wf)
                <div class="bg-white p-5 rounded-3xl border border-[#E8EDF3] shadow-xs hover:shadow-md transition flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-[#064A78] bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">
                                    {{ $wf['module'] }}
                                </span>
                                <h4 class="font-extrabold text-[#172B45] text-sm mt-1.5">{{ $wf['name'] }}</h4>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider
                                {{ $wf['priority'] === 'Critical' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $wf['priority'] }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">{{ $wf['description'] }}</p>

                        <div class="bg-[#F8FAFC] p-3 rounded-2xl border border-[#E8EDF3] space-y-1.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] text-slate-400 font-semibold">Trigger Event:</span>
                                <span class="font-mono font-bold text-[#172B45] text-[11px]">{{ $wf['trigger'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] text-slate-400 font-semibold">Automated Action:</span>
                                <span class="font-bold text-[#06345B] text-[11px]">{{ $wf['target_action'] }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-1 border-t border-slate-200">
                                <span class="text-[11px] text-slate-400 font-semibold">Processed Count:</span>
                                <span class="font-black text-emerald-600">{{ $wf['execution_count'] }} Times Executed</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-[#E8EDF3]">
                        <span class="text-[10px] text-slate-400 font-mono">
                            Last Run: {{ $wf['last_executed'] ? \Carbon\Carbon::parse($wf['last_executed'])->diffForHumans() : 'Standby' }}
                        </span>

                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.operations.workflow.test', $wf['id']) }}" method="POST">
                                @csrf
                                <button type="submit" title="Run Workflow Test" class="px-3 py-1.5 bg-slate-100 hover:bg-[#06345B] hover:text-white text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1">
                                    <i data-lucide="play" class="w-3 h-3"></i> Test Trigger
                                </button>
                            </form>

                            <form action="{{ route('admin.operations.workflow.toggle', $wf['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-black rounded-xl border border-emerald-200 transition">
                                    Active
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Execution Audit History -->
    <div class="bg-white rounded-3xl border border-[#E8EDF3] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#E8EDF3] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-[#172B45]">Recent Automated Workflow Logs</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Real-time audit log of system triggers, lead assignments, and status pipeline advancements</p>
            </div>
            <a href="{{ route('admin.users.activity') }}" class="text-xs font-bold text-[#F4511E] hover:underline flex items-center gap-1">
                Full Audit Trail <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="divide-y divide-[#E8EDF3] text-xs">
            @forelse($recentLogs as $log)
                <div class="p-4 hover:bg-slate-50/70 transition flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-100 text-[#06345B] flex items-center justify-center shrink-0">
                            <i data-lucide="activity" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-[#172B45] block">{{ $log->action }}</span>
                            <span class="text-slate-500 text-[11px]">{{ $log->description }}</span>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-mono text-[10px] text-slate-400 block">{{ $log->created_at->format('d M Y, h:i A') }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[9px] uppercase">Success</span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-400">
                    <p class="font-bold">No recent automation logs</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
