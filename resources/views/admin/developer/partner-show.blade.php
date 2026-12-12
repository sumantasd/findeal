@extends('layouts.portal')

@section('portal_title', 'Partner Details - Developer Control Center')
@section('page_title', 'Developer Partner Details')

@section('portal_content')
<div class="max-w-4xl space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-[#06345B]">Partner #{{ $partner->id }} &bull; {{ $partner->partner_code ?: 'No Code' }}</h2>
                <p class="text-xs text-slate-500">{{ $partner->user?->name ?? 'Unknown' }} &bull; Status: <strong>{{ $partner->status }}</strong> / <strong>{{ $partner->franchise_status }}</strong> {{ $partner->trashed() ? '(In Trash)' : '' }}</p>
            </div>
            <a href="{{ $partner->trashed() ? route('admin.developer.trash', ['tab' => 'partners']) : route('admin.developer.partners') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-[#06345B]">&larr; Back</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-[#F4F7FB] p-4 rounded-xl">
            <div><strong>Company:</strong> {{ $partner->company_name }}</div>
            <div><strong>Mobile:</strong> {{ $partner->user?->phone ?? '—' }}</div>
            <div><strong>Franchise App:</strong> {{ $partner->franchiseApplication?->application_no ?? '—' }}</div>
            <div><strong>KYC Status:</strong> {{ $partner->kyc?->verification_status ?? '—' }}</div>
        </div>

        @if(!$partner->trashed())
            <form method="POST" action="{{ route('admin.developer.partners.trash', $partner->id) }}" class="space-y-3 pt-3 border-t border-slate-100">
                @csrf
                <label class="block text-xs font-bold text-slate-700">Reason for Moving to Trash (Optional)</label>
                <input type="text" name="reason" placeholder="e.g. Inactive test partner" class="w-full rounded-xl border-slate-300 text-xs">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold cursor-pointer">Move Partner to Trash</button>
            </form>
        @endif
    </div>
</div>
@endsection
