@extends('layouts.portal')

@section('portal_title', 'Partner Management - Developer Control Center')
@section('page_title', 'Developer Partner Management')

@section('portal_content')
<div class="space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search partner code, company, name, mobile..." class="flex-1 rounded-xl border-slate-300 text-xs">
        <button type="submit" class="px-5 py-2 rounded-xl bg-[#06345B] text-white text-xs font-bold cursor-pointer">Search</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                <tr>
                    <th class="p-3.5">ID / Code</th>
                    <th class="p-3.5">Partner / Business</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5">Classification</th>
                    <th class="p-3.5 text-right">Developer Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($partners as $p)
                    <tr>
                        <td class="p-3.5 font-mono font-bold">#{{ $p->id }} &bull; {{ $p->partner_code ?: 'No Code' }}</td>
                        <td class="p-3.5">
                            <div class="font-bold text-[#172B45]">{{ $p->user?->name ?? 'Unknown' }} ({{ $p->company_name }})</div>
                            <div class="text-slate-500 font-mono text-[11px]">{{ $p->user?->phone }}</div>
                        </td>
                        <td class="p-3.5 font-bold uppercase text-[11px]">{{ $p->status }} / {{ $p->franchise_status }}</td>
                        <td class="p-3.5">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $p->is_demo === true ? 'bg-rose-100 text-rose-700' : ($p->is_demo === false ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $p->is_demo === true ? 'Demo' : ($p->is_demo === false ? 'Real' : 'Unclassified') }}
                            </span>
                        </td>
                        <td class="p-3.5 text-right">
                            <div class="inline-flex gap-2">
                                <a href="{{ route('admin.developer.partners.show', $p->id) }}" class="px-2.5 py-1 rounded-lg border border-slate-200 font-bold text-[#06345B]">View Details</a>
                                <form method="POST" action="{{ route('admin.developer.partners.trash', $p->id) }}" onsubmit="return confirm('Move Partner #{{ $p->id }} to Trash? Original Partner Code and status will be preserved.');">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#F4511E] text-white font-bold cursor-pointer">Move to Trash</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">No active partners found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-100">{{ $partners->links() }}</div>
    </div>
</div>
@endsection
