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

    $rawAdminLogo = \App\Models\Setting::get('admin_logo') ?: \App\Models\Setting::get('site_logo');
    $resolvedAdminLogo = \App\Services\Media\PublicMediaService::resolve($rawAdminLogo, 'images/findeal-official-logo.jpg');
    $theme = $theme ?? 'dark'; // 'dark' for dark sidebar, 'light' for white top header
@endphp

<a href="{{ $homeUrl }}" class="flex items-center gap-2.5 group focus:outline-none select-none">
    @if($resolvedAdminLogo)
        <div class="{{ $theme === 'dark' ? 'bg-white px-2.5 py-1 rounded-xl shadow-sm border border-slate-200/50' : '' }} flex items-center transition-transform group-hover:scale-[1.02]">
            <img src="{{ $resolvedAdminLogo }}" alt="FINDEAL Financial Services Private Limited" class="h-7 sm:h-8 w-auto object-contain">
        </div>
    @else
        <!-- Brand Mark Icon with Orange Gradient & Subtle Shadow -->
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#F4511E] to-[#E64A19] flex items-center justify-center text-white font-black shadow-[0_2px_8px_rgba(244,81,30,0.35)] shrink-0 group-hover:scale-105 transition-transform duration-200">
            <i data-lucide="trending-up" class="w-5 h-5 text-white stroke-[2.5]"></i>
        </div>
        <!-- Wordmark & Subtitle -->
        <div class="leading-none">
            <div class="flex items-baseline">
                <span class="text-xl font-black tracking-tight {{ $theme === 'dark' ? 'text-white' : 'text-[#06345B]' }}">FIN</span>
                <span class="text-xl font-black tracking-tight text-[#F4511E]">DEAL</span>
            </div>
            <span class="block text-[8px] font-bold {{ $theme === 'dark' ? 'text-slate-400' : 'text-slate-500' }} tracking-tight mt-0.5">
                Financial Services Private Limited
            </span>
        </div>
    @endif
</a>
