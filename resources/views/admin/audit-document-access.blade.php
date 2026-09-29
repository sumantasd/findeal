@extends('layouts.portal')

@section('portal_title', 'Document Access Audit Log - FINDEAL Admin')
@section('page_title', 'Document Access & Download Security Log')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Document Access Audit Trail</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Records views and secure downloads of customer identification and financial documents.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Accessor</th>
                        <th class="p-4">Document Event</th>
                        <th class="p-4">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($accessLogs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 text-slate-500 font-mono text-[11px]">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4 font-bold text-[#064A78]">{{ $log->user->name ?? 'User' }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-bold">{{ $log->action }}</span></td>
                        <td class="p-4 text-slate-700">{{ $log->description }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400 font-semibold">No document access logs recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
