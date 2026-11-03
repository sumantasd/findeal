@php
    $user = Auth::user();

    // Determine dashboard URL based on user role
    $homeUrl = route('admin.dashboard');
    if ($user?->isPartner()) {
        $homeUrl = route('partner.dashboard');
    } elseif ($user?->isCustomer()) {
        $homeUrl = route('customer.dashboard');
    } elseif ($user?->isEmployee()) {
        $homeUrl = route('employee.dashboard');
    }

    $adminLogo = \App\Models\Setting::get('admin_logo') ?: \App\Models\Setting::get('site_logo');
@endphp

<a href="{{ $homeUrl }}" class="flex items-center gap-2.5 group focus:outline-none select-none">
    @if($adminLogo && file_exists(public_path($adminLogo)))
        <img src="{{ asset($adminLogo) }}" alt="FINDEAL" class="h-9 w-auto object-contain">
    @else
        <!-- Brand Mark Icon -->
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#F4511E] to-[#E64A19] flex items-center justify-center text-white font-black shadow-sm shrink-0 group-hover:scale-105 transition-transform">
            <i data-lucide="trending-up" class="w-5 h-5 text-white stroke-[2.5]"></i>
        </div>
        <!-- Wordmark & Subtitle -->
        <div class="leading-none">
            <div class="flex items-baseline">
                <span class="text-xl font-black tracking-tight text-[#06345B]">FIN</span>
                <span class="text-xl font-black tracking-tight text-[#F4511E]">DEAL</span>
            </div>
            <span class="block text-[8px] font-bold text-slate-500 tracking-tight mt-0.5">
                Financial Services Private Limited
            </span>
        </div>
    @endif
</a>
