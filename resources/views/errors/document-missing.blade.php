<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Not Found - FINDEAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center p-6 text-[#172B45] font-sans antialiased">
    <div class="bg-white max-w-md w-full p-8 rounded-3xl border border-slate-200 shadow-sm text-center">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
        <h2 class="text-lg font-black text-[#172B45] mb-2">Document File Not Located</h2>
        <p class="text-xs text-slate-500 font-medium leading-relaxed mb-6">
            {{ $message ?? 'The requested document file could not be located in secure storage. It may have been archived or awaits re-upload.' }}
        </p>
        <button onclick="window.history.back()" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition w-full">
            Return to Desk
        </button>
    </div>
</body>
</html>

