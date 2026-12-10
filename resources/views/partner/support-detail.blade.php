@extends('layouts.portal')

@section('portal_title', 'Ticket #' . $ticket->ticket_no . ' - FINDEAL')
@section('portal_badge', 'FINDEAL PARTNER PORTAL')

@section('portal_content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('partner.support') }}" class="text-xs font-bold text-[#064A78] hover:underline flex items-center gap-1 mb-1">
                ← Back to Support Tickets
            </a>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                Ticket #{{ $ticket->ticket_no }}
                <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider
                    @if($ticket->status === 'open') bg-sky-100 text-sky-800
                    @elseif($ticket->status === 'closed') bg-slate-100 text-slate-800
                    @else bg-amber-100 text-amber-800 @endif">
                    {{ $ticket->status }}
                </span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Subject: <strong class="text-slate-800">{{ $ticket->subject }}</strong> &bull; Category: {{ $ticket->category }}</p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
    @endif

    <!-- Messages Thread -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs space-y-4">
        <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2">Conversation Thread</h3>

        <div class="space-y-4">
            @foreach($ticket->messages as $msg)
                <div class="p-4 rounded-2xl border text-xs {{ $msg->user_id === Auth::id() ? 'bg-sky-50/60 border-sky-100 ml-8' : 'bg-slate-50 border-slate-200 mr-8' }}">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-extrabold text-slate-900">{{ $msg->user->name ?? 'User' }}</span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $msg->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <p class="text-slate-800 whitespace-pre-line">{{ $msg->message }}</p>
                    @if($msg->attachment_path)
                        <div class="mt-2 pt-2 border-t border-slate-200/60">
                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="text-[11px] font-bold text-[#064A78] hover:underline inline-flex items-center gap-1">
                                <i data-lucide="paperclip" class="w-3.5 h-3.5"></i> View / Download Attachment
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Reply Form -->
        <form action="{{ route('partner.support.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-slate-100 space-y-3 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Add Reply</label>
                <textarea name="message" rows="3" required placeholder="Type your message..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#064A78]"></textarea>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <input type="file" name="attachment" class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white font-extrabold uppercase tracking-wider transition shadow-sm">
                    Send Reply
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
