@extends('layouts.portal')

@section('portal_title', 'Application Verification Queue - FINDEAL Admin')
@section('page_title', 'Loan Application Verification Queue')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Under Review Applications</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Loan applications currently pending credit assessment and document verification.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">App Ref</th>
                        <th class="p-4">Applicant</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4 text-right">Update Workflow Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($unverifiedApps as $app)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $app->application_number ?? 'APP-'.$app->id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $app->customer->user->name ?? 'Applicant' }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $app->product->name ?? 'Loan' }}</td>
                        <td class="p-4 font-black text-[#F4511E]">₹{{ number_format($app->amount) }}</td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.loans.applications.status', $app->id) }}" method="POST" class="inline-flex gap-2">
                                @csrf
                                <select name="status" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-bold bg-white">
                                    <option value="Verified">Verify & Approve Docs</option>
                                    <option value="Sanctioned">Sanction Loan</option>
                                    <option value="Disbursed">Mark Disbursed</option>
                                    <option value="Rejected">Reject Application</option>
                                </select>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#06345B] text-white font-bold">Update</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400 font-semibold">No applications pending verification.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
