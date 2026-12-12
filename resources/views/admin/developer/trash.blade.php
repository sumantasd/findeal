@extends('layouts.portal')

@section('portal_title', 'Trash / Recycle Bin - Developer Control Center')
@section('page_title', 'Trash / Recycle Bin')

@section('portal_content')
<div class="space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">{{ session('error') }}</div>
    @endif

    <div class="flex gap-2">
        <a href="{{ route('admin.developer.trash', ['tab' => 'customers']) }}"
           class="px-4 py-2 rounded-xl text-xs font-extrabold {{ $tab === 'customers' ? 'bg-[#06345B] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
            Deleted Customers ({{ $deletedCustomers->count() }})
        </a>
        <a href="{{ route('admin.developer.trash', ['tab' => 'partners']) }}"
           class="px-4 py-2 rounded-xl text-xs font-extrabold {{ $tab === 'partners' ? 'bg-[#06345B] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
            Deleted Partners ({{ $deletedPartners->count() }})
        </a>
    </div>

    @if($tab === 'customers')
        <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Original ID / Name</th>
                        <th class="p-3.5">Masked Mobile / Email</th>
                        <th class="p-3.5">Deleted At &amp; Reason</th>
                        <th class="p-3.5">Related Loans</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($deletedCustomers as $c)
                        @php
                            $phone = (string) ($c->user?->phone ?? '');
                            $maskedPhone = strlen($phone) >= 4 ? str_repeat('X', max(0, strlen($phone) - 4)) . substr($phone, -4) : '—';
                        @endphp
                        <tr>
                            <td class="p-3.5">
                                <div class="font-bold text-[#172B45]">#{{ $c->id }} &bull; {{ $c->user?->name ?? 'Unknown' }}</div>
                                <div class="text-[11px] text-slate-400">Customer</div>
                            </td>
                            <td class="p-3.5 font-mono text-[11px]">
                                <div>{{ $maskedPhone }}</div>
                                <div class="text-slate-500">{{ $c->user?->email ?? '—' }}</div>
                            </td>
                            <td class="p-3.5">
                                <div class="font-mono text-[11px]">{{ $c->trashed_at?->format('Y-m-d H:i') }}</div>
                                <div class="text-slate-500">{{ $c->trash_reason ?: 'No reason specified' }}</div>
                            </td>
                            <td class="p-3.5 font-bold">{{ $c->applications_count }}</td>
                            <td class="p-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.developer.customers.show', $c->id) }}" class="px-2.5 py-1 rounded-lg border border-slate-200 font-bold text-[#06345B]">View</a>
                                    <form method="POST" action="{{ route('admin.developer.trash.customers.restore', $c->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold cursor-pointer">Restore</button>
                                    </form>
                                    <a href="{{ route('admin.developer.trash.permanent-delete', ['customer', $c->id]) }}" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white font-bold">Permanent Delete</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-8 text-center text-slate-400">No deleted customers in Trash.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-slate-600 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3.5">Original ID / Partner Code</th>
                        <th class="p-3.5">Partner / Mobile</th>
                        <th class="p-3.5">Original Status</th>
                        <th class="p-3.5">Deleted At &amp; Reason</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($deletedPartners as $p)
                        @php
                            $phone = (string) ($p->user?->phone ?? '');
                            $maskedPhone = strlen($phone) >= 4 ? str_repeat('X', max(0, strlen($phone) - 4)) . substr($phone, -4) : '—';
                        @endphp
                        <tr>
                            <td class="p-3.5">
                                <div class="font-bold text-[#172B45]">#{{ $p->id }} &bull; {{ $p->partner_code ?: 'No Code' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $p->company_name }}</div>
                            </td>
                            <td class="p-3.5">
                                <div class="font-bold">{{ $p->user?->name ?? 'Unknown' }}</div>
                                <div class="font-mono text-[11px] text-slate-500">{{ $maskedPhone }}</div>
                            </td>
                            <td class="p-3.5">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold uppercase text-[10px]">{{ $p->previous_status ?: $p->status }}</span>
                            </td>
                            <td class="p-3.5">
                                <div class="font-mono text-[11px]">{{ $p->trashed_at?->format('Y-m-d H:i') }}</div>
                                <div class="text-slate-500">{{ $p->trash_reason ?: 'No reason specified' }}</div>
                            </td>
                            <td class="p-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.developer.partners.show', $p->id) }}" class="px-2.5 py-1 rounded-lg border border-slate-200 font-bold text-[#06345B]">View</a>
                                    <form method="POST" action="{{ route('admin.developer.trash.partners.restore', $p->id) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white font-bold cursor-pointer">Restore</button>
                                    </form>
                                    <a href="{{ route('admin.developer.trash.permanent-delete', ['partner', $p->id]) }}" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white font-bold">Permanent Delete</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-8 text-center text-slate-400">No deleted partners in Trash.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
