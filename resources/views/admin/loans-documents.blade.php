@extends('layouts.portal')

@section('portal_title', 'Loan Application Documents - FINDEAL Admin')
@section('page_title', 'Loan Application Document Audit')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Loan Application Documents</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Audit customer income proofs, identity documents, property documents, and bank statements.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Application ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Document Type</th>
                        <th class="p-4">File Path</th>
                        <th class="p-4">Verification Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($documents as $doc)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">APP-{{ $doc->application_id }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $doc->application->customer->user->name ?? 'Applicant' }}</td>
                        <td class="p-4 font-bold text-[#F4511E]">{{ $doc->document_type }}</td>
                        <td class="p-4 font-mono text-slate-600 truncate max-w-xs">{{ $doc->file_path }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase {{ $doc->is_verified ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $doc->is_verified ? 'Verified' : 'Pending Review' }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.loans.documents.verify', $doc->id) }}" method="POST" class="inline-block">
                                @csrf
                                <input type="hidden" name="approve" value="1">
                                <button type="submit" class="px-3 py-1 rounded-lg bg-[#06345B] text-white font-bold text-[11px]">Mark Verified</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No application documents uploaded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($documents->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $documents->links() }}</div>
        @endif
    </div>
</div>
@endsection
