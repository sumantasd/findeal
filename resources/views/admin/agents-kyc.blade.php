@extends('layouts.portal')

@section('portal_title', 'Agent KYC Verification - FINDEAL Admin')
@section('page_title', 'Agent KYC Document Verification')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Agent KYC Audit & Approval</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Verify identity documents, PAN, Aadhaar, and bank account information.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Agent Name</th>
                        <th class="p-4">PAN Number</th>
                        <th class="p-4">Aadhaar Number</th>
                        <th class="p-4">Bank Details</th>
                        <th class="p-4">KYC Status</th>
                        <th class="p-4 text-right">Verification Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($kycRecords as $kyc)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-bold text-[#064A78]">{{ $kyc->partner->user->name ?? 'Agent' }}</td>
                        <td class="p-4 font-mono font-bold">{{ $kyc->pan_number ?? 'N/A' }}</td>
                        <td class="p-4 font-mono text-slate-600">{{ $kyc->aadhaar_number ? '•••• •••• ' . substr($kyc->aadhaar_number, -4) : 'N/A' }}</td>
                        <td class="p-4">
                            <span class="block font-bold text-slate-700">{{ $kyc->bank_account_number ?? 'N/A' }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $kyc->ifsc_code ?? '' }}</span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $kyc->status === 'Verified' ? 'bg-emerald-50 text-emerald-700' : ($kyc->status === 'Pending' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                {{ $kyc->status }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            @if($kyc->status !== 'Verified')
                            <form action="{{ route('admin.agents.kyc.approve', $kyc->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">Approve KYC</button>
                            </form>
                            @else
                            <span class="text-xs font-bold text-emerald-600 flex items-center justify-end gap-1"><i data-lucide="check-circle" class="w-4 h-4"></i> Verified</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No KYC records uploaded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kycRecords->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $kycRecords->links() }}</div>
        @endif
    </div>
</div>
@endsection
