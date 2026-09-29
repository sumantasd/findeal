@extends('layouts.portal')

@section('portal_title', 'Support Tickets - FINDEAL Admin')
@section('page_title', 'Customer & Partner Support Tickets')

@section('portal_content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
        <h2 class="text-xl font-black text-[#172B45]">Support Tickets Desk</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Manage support inquiries submitted by customers, agents, and applicants.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F7FB] text-[#06345B] font-extrabold uppercase text-[10px] tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="p-4">Ticket Ref</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Subject</th>
                        <th class="p-4">Priority</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-[#172B45]">
                    @forelse($tickets as $t)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-mono font-bold text-[#064A78]">{{ $t->ticket_code }}</td>
                        <td class="p-4 font-bold text-[#172B45]">{{ $t->user->name ?? 'User' }}</td>
                        <td class="p-4 font-semibold text-slate-700">{{ $t->subject }}</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-amber-50 text-amber-700">{{ $t->priority }}</span></td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase bg-blue-50 text-blue-700">{{ $t->status }}</span></td>
                        <td class="p-4 text-right">
                            <button onclick="document.getElementById('replyModal-{{ $t->id }}').classList.remove('hidden')" class="px-3 py-1 rounded-lg bg-[#06345B] text-white font-bold text-[11px]">Reply</button>
                            
                            <div id="replyModal-{{ $t->id }}" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center hidden z-50 p-4 text-left">
                                <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
                                    <h3 class="font-black text-lg text-[#172B45]">Respond to {{ $t->ticket_code }}</h3>
                                    <form action="{{ route('admin.support.tickets.reply', $t->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label class="block text-slate-700 uppercase mb-1">Reply Message</label>
                                            <textarea name="message" required rows="4" placeholder="Type official response..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300"></textarea>
                                        </div>
                                        <div class="flex justify-end gap-3 pt-2">
                                            <button type="button" onclick="document.getElementById('replyModal-{{ $t->id }}').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                                            <button type="submit" class="px-5 py-2 rounded-xl bg-[#F4511E] text-white font-bold">Send Reply</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-slate-400 font-semibold">No support tickets submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $tickets->links() }}</div>
        @endif
    </div>
</div>
@endsection
