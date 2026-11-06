<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Unavailable - FINDEAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center p-6 text-[#172B45] font-sans antialiased">
    <div class="bg-white max-w-md w-full p-8 rounded-3xl border border-slate-200 shadow-sm text-center">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <h2 class="text-lg font-black text-[#172B45] mb-2">Preview Not Available</h2>
        <p class="text-xs text-slate-500 font-medium leading-relaxed mb-6">
            {{ $message ?? 'Preview is not available for this file format. Please download the document to view it.' }}
        </p>
        @if(isset($downloadUrl))
            <a href="{{ $downloadUrl }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold transition shadow-xs w-full">
                <svg class="w-4 h-4 text-[#F4511E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download Document
            </a>
        @endif
    </div>
</body>
</html>

