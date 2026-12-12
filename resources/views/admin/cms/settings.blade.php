@extends('layouts.portal')

@section('portal_title', 'Global Settings - FINDEAL Admin')
@section('portal_badge', 'WEBSITE MANAGEMENT')
@section('page_title', 'Central Website Branding & Top Header Settings')

@section('portal_content')
<div class="space-y-8 max-w-5xl mx-auto">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#06345B]">Admin</a>
                <span>/</span>
                <a href="{{ route('admin.cms') }}" class="hover:text-[#06345B]">Website Management</a>
                <span>/</span>
                <span class="text-[#064A78]">Global Settings</span>
            </div>
            <h1 class="text-2xl font-black text-[#172B45]">Central Website & Header Configuration</h1>
            <p class="text-slate-500 text-sm mt-1">Manage global logos, favicons, top-header contact channels, and header utility navigation links.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-[#064A78] font-bold text-xs rounded-xl flex items-center gap-1.5 transition">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> View Public Site
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-bold flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">✕</button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
                <p>&bull; {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.cms.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8" x-data="headerMenuManager()">
        @csrf

        <!-- SECTION 1: BRANDING & LOGOS -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#064A78] flex items-center justify-center font-black">
                        <i data-lucide="image" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#172B45]">1. Branding & Logos</h2>
                        <p class="text-xs text-slate-400">Configure primary website logos, footer overrides, and admin panel branding.</p>
                    </div>
                </div>
            </div>

            <!-- Platform Name & Logo Alt Text -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Platform Name</label>
                    <input type="text" name="site_name" value="{{ $siteName }}" placeholder="FINDEAL" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-semibold text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Logo Alt Text</label>
                    <input type="text" name="logo_alt_text" value="{{ $logoAltText }}" placeholder="FINDEAL - Smart Financial Marketplace" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-semibold text-[#172B45]">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Main Website Logo -->
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="inline-block px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-md bg-[#06345B] text-white mb-2">Primary Logo</span>
                        <h3 class="text-sm font-bold text-[#172B45]">Main Website Logo</h3>
                        <p class="text-xs text-slate-500 mt-1">Used across the main website header and as default fallback.</p>
                    </div>
                    <div class="p-3 bg-white rounded-xl border border-slate-200 flex items-center justify-center min-h-[80px]">
                        @php
                            $effectiveSiteLogo = \App\Services\Media\PublicMediaService::resolve($siteLogo, 'images/findeal-official-logo.jpg');
                        @endphp
                        <img src="{{ $effectiveSiteLogo }}" alt="Main Website Logo" class="max-h-12 w-auto object-contain">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Upload New Logo (PNG, SVG, JPG, WEBP)</label>
                        <input type="file" name="site_logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#064A78] file:text-white hover:file:bg-[#06345B]">
                    </div>
                </div>

                <!-- Optional Footer Logo -->
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="inline-block px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-md {{ $footerLogo ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700' }} mb-2">
                            {{ $footerLogo ? 'Custom Override Active' : 'Optional Override' }}
                        </span>
                        <h3 class="text-sm font-bold text-[#172B45]">Footer Logo</h3>
                        <p class="text-xs text-slate-500 mt-1">Overrides the main logo specifically for dark footer backgrounds.</p>
                    </div>
                    <div class="p-3 bg-slate-900 rounded-xl border border-slate-700 flex flex-col items-center justify-center min-h-[80px]">
                        @if($footerLogo)
                            <img src="{{ \App\Services\Media\PublicMediaService::resolve($footerLogo, 'images/findeal-official-logo.jpg') }}" alt="Footer Logo" class="max-h-12 w-auto object-contain">
                        @else
                            <img src="{{ $effectiveSiteLogo }}" alt="Fallback Footer Logo" class="max-h-10 w-auto object-contain opacity-70">
                            <span class="text-[10px] text-slate-400 italic mt-1">Uses Main Website Logo</span>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-600">Upload Footer Logo</label>
                        <input type="file" name="footer_logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#064A78] file:text-white hover:file:bg-[#06345B]">
                        @if($footerLogo)
                            <label class="flex items-center gap-2 text-xs text-rose-600 font-bold cursor-pointer pt-1">
                                <input type="checkbox" name="remove_footer_logo" value="1" class="rounded text-rose-600"> Remove custom footer logo
                            </label>
                        @endif
                    </div>
                </div>

                <!-- Admin Panel Logo -->
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col justify-between space-y-4">
                    <div>
                        <span class="inline-block px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-md {{ $adminLogo ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700' }} mb-2">
                            {{ $adminLogo ? 'Custom Logo Active' : 'Optional Override' }}
                        </span>
                        <h3 class="text-sm font-bold text-[#172B45]">Admin Panel Logo</h3>
                        <p class="text-xs text-slate-500 mt-1">Custom branding for the Admin & authenticated Portal headers.</p>
                    </div>
                    <div class="p-3 bg-[#06345B] rounded-xl border border-[#064A78] flex flex-col items-center justify-center min-h-[80px]">
                        @if($adminLogo)
                            <img src="{{ \App\Services\Media\PublicMediaService::resolve($adminLogo, 'images/findeal-official-logo.jpg') }}" alt="Admin Panel Logo" class="max-h-12 w-auto object-contain">
                        @else
                            <img src="{{ $effectiveSiteLogo }}" alt="Fallback Admin Logo" class="max-h-10 w-auto object-contain opacity-70">
                            <span class="text-[10px] text-slate-300 italic mt-1">Uses Main Website Logo</span>
                        @endif
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-600">Upload Admin Logo</label>
                        <input type="file" name="admin_logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#064A78] file:text-white hover:file:bg-[#06345B]">
                        @if($adminLogo)
                            <label class="flex items-center gap-2 text-xs text-rose-600 font-bold cursor-pointer pt-1">
                                <input type="checkbox" name="remove_admin_logo" value="1" class="rounded text-rose-600"> Remove custom admin logo
                            </label>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: FAVICON -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F4511E] flex items-center justify-center font-black">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#172B45]">2. Website Favicon</h2>
                    <p class="text-xs text-slate-400">Favicon icon displayed in browser tabs (.ico, .png, .svg, .jpg, or .webp).</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-6 p-4 bg-slate-50 rounded-2xl border border-slate-200">
                <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center shadow-sm shrink-0">
                    @php
                        $effectiveFavicon = \App\Services\Media\PublicMediaService::resolve($siteFavicon, 'images/findeal_logo.png');
                    @endphp
                    <img src="{{ $effectiveFavicon }}" alt="Favicon Preview" class="w-8 h-8 object-contain">
                </div>
                <div class="flex-1 space-y-2 w-full">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Select New Favicon File</label>
                    <input type="file" name="site_favicon" accept=".ico,.png,.svg,.jpg,.jpeg,.webp" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F4511E] file:text-white hover:file:bg-[#d84315]">
                    <p class="text-[11px] text-slate-400">Supported formats: ICO, PNG, SVG, JPG, WEBP (Recommended size: 32x32px or 64x64px, Max 2MB).</p>
                </div>
                @if($siteFavicon && $siteFavicon !== '/favicon.ico')
                    <label class="flex items-center gap-2 text-xs text-rose-600 font-bold cursor-pointer shrink-0">
                        <input type="checkbox" name="remove_favicon" value="1" class="rounded text-rose-600"> Reset to Default Favicon
                    </label>
                @endif
            </div>
        </div>

        <!-- SECTION 3: TOP HEADER CONTACT -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black">
                    <i data-lucide="phone-call" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-[#172B45]">3. Top Header Contact Channels</h2>
                    <p class="text-xs text-slate-400">Configure phone numbers, email, and helpline labels shown in the public top utility header bar.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Primary Phone Number</label>
                    <input type="text" name="header_phone" value="{{ $headerPhone }}" placeholder="+91 96476 80707" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-semibold text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Secondary Phone Number (Optional)</label>
                    <input type="text" name="header_phone_secondary" value="{{ $headerPhoneSecondary }}" placeholder="+91 1800 123 4567" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-semibold text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Official Email Address</label>
                    <input type="email" name="header_email" value="{{ $headerEmail }}" placeholder="support@findeal.in" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-semibold text-[#172B45]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Helpline Label / Note (Optional)</label>
                    <input type="text" name="header_contact_label" value="{{ $headerContactLabel }}" placeholder="Toll-Free Customer Support" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#06345B] font-semibold text-[#172B45]">
                </div>
            </div>
        </div>

        <!-- SECTION 4: TOP HEADER MENU MANAGER -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-100 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#172B45]">4. Top Header Menu Items</h2>
                        <p class="text-xs text-slate-400">Manage utility links displayed on the right side of the top header bar.</p>
                    </div>
                </div>
                <button type="button" @click="addItem()" class="px-4 py-2 bg-[#06345B] hover:bg-[#064A78] text-white text-xs font-bold rounded-xl flex items-center gap-1.5 transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Menu Item
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="flex flex-col md:flex-row items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-200">
                        <div class="w-full md:w-48">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Item Label</label>
                            <input type="text" :name="'menu_labels['+index+']'" x-model="item.label" required placeholder="Label (e.g. About Us)" class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#06345B] font-semibold">
                        </div>
                        <div class="w-full md:flex-1">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Target URL / Route</label>
                            <input type="text" :name="'menu_urls['+index+']'" x-model="item.url" required placeholder="/about-us or https://..." class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#06345B]">
                        </div>
                        <div class="w-full md:w-32">
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Open Behavior</label>
                            <select :name="'menu_targets['+index+']'" x-model="item.target" class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg focus:outline-none focus:border-[#06345B]">
                                <option value="_self">Same Tab (_self)</option>
                                <option value="_blank">New Tab (_blank)</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-4 pt-4 md:pt-0">
                            <label class="flex items-center gap-1.5 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" :name="'menu_actives['+index+']'" value="1" x-model="item.is_active" class="rounded text-[#F4511E]"> Active
                            </label>
                            <button type="button" @click="removeItem(index)" class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Delete Item">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-4">
            <button type="submit" class="px-8 py-3 bg-[#F4511E] hover:bg-[#d84315] text-white font-extrabold text-sm rounded-xl transition shadow-md flex items-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i> Save Global Branding & Header Settings
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function headerMenuManager() {
        return {
            items: @json($topHeaderMenu),
            addItem() {
                this.items.push({
                    label: 'New Link',
                    url: '/',
                    target: '_self',
                    is_active: true,
                    order: this.items.length + 1
                });
                this.$nextTick(() => lucide.createIcons());
            },
            removeItem(index) {
                if (confirm('Are you sure you want to remove this top header menu item?')) {
                    this.items.splice(index, 1);
                }
            }
        }
    }
</script>
@endsection
