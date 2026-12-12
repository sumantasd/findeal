@php
    $cmsBannerUrl = !empty($sections['banner_image'] ?? null)
        ? \App\Services\Media\PublicMediaService::resolve($sections['banner_image'])
        : null;
    $cmsBodyText = $sections['body_text'] ?? ($sections['body'] ?? null);
@endphp

@if($cmsBannerUrl || !empty($cmsBodyText))
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-6 space-y-6">
    @if($cmsBannerUrl)
        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm bg-white">
            <img src="{{ $cmsBannerUrl }}" alt="{{ $sections['main_heading'] ?? ($cmsPage?->title ?? 'FINDEAL') }}" class="w-full max-h-96 object-cover">
        </div>
    @endif

    @if(!empty($cmsBodyText))
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8 text-slate-700 text-sm sm:text-base leading-relaxed space-y-4">
            {!! nl2br(e($cmsBodyText)) !!}
        </div>
    @endif
</div>
@endif
