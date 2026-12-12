@extends('layouts.portal')

@section('portal_title', 'Customer Details - Developer Control Center')
@section('page_title', 'Developer Customer Details')

@section('portal_content')
<div class="max-w-4xl space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-black text-[#06345B]">Customer #{{ $customer->id }} &bull; {{ $customer->user?->name ?? 'Unknown' }}</h2>
                <p class="text-xs text-slate-500">Status: <strong>{{ $customer->status }}</strong> {{ $customer->trashed() ? '(In Trash)' : '' }}</p>
            </div>
            <a href="{{ $customer->trashed() ? route('admin.developer.trash', ['tab' => 'customers']) : route('admin.developer.customers') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold text-[#06345B]">&larr; Back</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-[#F4F7FB] p-4 rounded-xl">
            <div><strong>Mobile:</strong> {{ $customer->user?->phone ?? '—' }}</div>
            <div><strong>Email:</strong> {{ $customer->user?->email ?? '—' }}</div>
            <div><strong>Loan Applications:</strong> {{ $customer->applications->count() }}</div>
            <div><strong>Uploaded Documents:</strong> {{ $customer->documents->count() }}</div>
        </div>

        @if(!$customer->trashed())
            <form method="POST" action="{{ route('admin.developer.customers.trash', $customer->id) }}" class="space-y-3 pt-3 border-t border-slate-100">
                @csrf
                <label class="block text-xs font-bold text-slate-700">Reason for Moving to Trash (Optional)</label>
                <input type="text" name="reason" placeholder="e.g. Duplicate test account" class="w-full rounded-xl border-slate-300 text-xs">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white text-xs font-extrabold cursor-pointer">Move Customer to Trash</button>
            </form>
        @endif
    </div>
</div>
@endsection
