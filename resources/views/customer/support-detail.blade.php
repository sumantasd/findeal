@extends('layouts.portal')

@section('portal_title', 'Ticket #' . $ticket->ticket_no . ' — FINDEAL')
@section('page_title', 'Support Ticket Thread')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Breadcrumb & Ticket Header Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-4">
        <div class="flex items-center gap-2 text-xs text-slate-400">
            <a href="{{ route('customer.dashboard') }}" class="hover:text-[#06345B] font-medium">Dashboard</a>
            <span>/</span>
            <a href="{{ route('customer.support') }}" class="hover:text-[#06345B] font-medium">Support Tickets</a>
            <span>/</span>
            <span class="text-[#064A78] font-bold">#{{ $ticket->ticket_no }}</span>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="font-black text-sm text-[#064A78]">#{{ $ticket->ticket_no }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-black uppercase border
                        {{ $ticket->status === 'Open' ? 'bg-blue-50 text-blue-800 border-blue-200' : ($ticket->status === 'In Progress' ? 'bg-amber-50 text-amber-800 border-amber-200' : ($ticket->status === 'Resolved' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200')) }}">
                        {{ $ticket->status }}
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10.5px] font-bold uppercase">
                        Priority: {{ $ticket->priority }}
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-[#172B45] mt-1">{{ $ticket->subject }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Category: <strong class="text-slate-700">{{ $ticket->category }}</strong>
                    @if($ticket->application)
                        &bull; Related Application: <a href="{{ route('customer.applications.show', $ticket->application_id) }}" class="text-[#064A78] font-bold underline">#{{ $ticket->application->application_no }}</a>
                    @endif
                    &bull; Created: {{ $ticket->created_at->format('d M, Y h:i A') }}
                </p>
            </div>

            @if($ticket->status !== 'Closed')
                <!-- Close Ticket Button -->
                <form action="{{ route('customer.support.close', $ticket->id) }}" method="POST" onsubmit="return confirm('Mark this support ticket as resolved and closed?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5">
                        <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Close Ticket
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Conversation Messages Thread -->
    <div class="space-y-4">
        @foreach($ticket->publicMessages as $msg)
            @php
                $isCustomer = $msg->user_id === Auth::id();
            @endphp
            <div class="p-5 sm:p-6 rounded-3xl border transition
                 {{ $isCustomer ? 'bg-white border-slate-200 ml-4 sm:ml-12 shadow-2xs' : 'bg-blue-50/50 border-blue-200 mr-4 sm:mr-12' }}">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-black
                             {{ $isCustomer ? 'bg-[#06345B] text-white' : 'bg-emerald-600 text-white' }}">
                            {{ strtoupper(substr($msg->user?->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <span class="font-extrabold text-xs text-[#172B45]">{{ $msg->user?->name ?? 'User' }}</span>
                            <span class="text-[10px] text-slate-400 block">
                                {{ $isCustomer ? 'You (Applicant)' : ($msg->user?->isEmployee() ? 'Loan Operations Officer' : 'Support Team') }}
                            </span>
                        </div>
                    </div>
                    <span class="text-[11px] text-slate-400 font-semibold">{{ $msg->created_at->format('d M, Y h:i A') }}</span>
                </div>

                <div class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed whitespace-pre-wrap pl-10">
                    {{ $msg->message }}
                </div>

                @if($msg->attachment_path)
                    <div class="mt-3 pt-3 border-t border-slate-100 pl-10">
                        <span class="text-[11px] font-bold text-slate-500 uppercase flex items-center gap-1.5">
                            <i data-lucide="paperclip" class="w-3.5 h-3.5"></i> Attachment: {{ basename($msg->attachment_path) }}
                        </span>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Reply Form Card -->
    @if($ticket->status !== 'Closed')
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-4">
            <h3 class="text-sm font-black text-[#172B45] uppercase tracking-wider">Send a Reply</h3>
            
            <form action="{{ route('customer.support.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <textarea name="message" rows="4" required placeholder="Type your reply message here..."
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-semibold text-[#172B45] focus:outline-none focus:border-[#06345B]"></textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Attach File (Optional)</label>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.zip" class="text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#06345B] file:text-white">
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i> Send Reply
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="p-4 rounded-2xl bg-slate-100 text-center text-xs text-slate-600 font-medium">
            This ticket is closed. If you require further assistance on this topic, you can open a new ticket or send a reply to automatically reopen it.
        </div>
    @endif

</div>
@endsection

