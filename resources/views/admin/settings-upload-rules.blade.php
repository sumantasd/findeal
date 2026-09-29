@extends('layouts.portal')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#172B45]">Upload & Storage Rules</h1>
            <p class="text-slate-500 text-sm mt-1">Configure permitted file types, file size limits, and document validation security</p>
        </div>
        <span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold border border-purple-200">Strict Validation On</span>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-medium border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 space-y-6">
        @csrf
        
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">File Limits</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Max Upload File Size (MB)</label>
                    <input type="number" name="max_upload_size_mb" value="{{ \App\Models\Setting::get('max_upload_size_mb', 10) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Max Documents per Application</label>
                    <input type="number" name="max_docs_per_app" value="{{ \App\Models\Setting::get('max_docs_per_app', 15) }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-lg font-bold text-[#172B45] border-b pb-2">Allowed Extensions & Formats</h3>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Allowed Document Extensions (Comma-separated)</label>
                <input type="text" name="allowed_file_extensions" value="{{ \App\Models\Setting::get('allowed_file_extensions', 'pdf, jpg, jpeg, png, doc, docx') }}" class="w-full px-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B]">
                <p class="text-xs text-slate-400 mt-1">Executable files (.exe, .bat, .php, .js) are strictly blocked by server middleware.</p>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#F4511E] hover:bg-[#d84315] text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Save Upload Rules
            </button>
        </div>
    </form>
</div>
@endsection
