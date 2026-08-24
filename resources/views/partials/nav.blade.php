@php
    $founderNav = \App\Models\FounderProfile::instance();
    $siteName = \App\Models\SiteSetting::get('site_name', 'AK Engineer & Services');
@endphp
<header class="bg-navy sticky top-0 z-50 shadow-lg shadow-navydeep/20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="flex items-center justify-between h-20">

            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <span class="w-11 h-11 rounded-lg bg-volt flex items-center justify-center text-white text-xl font-display font-bold shadow-lg shadow-volt/30 group-hover:rotate-6 transition-transform">
                    <i class="bi bi-lightning-charge-fill"></i>
                </span>
                <span class="text-white font-display leading-tight">
                    <span class="block text-lg font-bold tracking-tight">{{ $siteName }}</span>
                    <span class="block text-[11px] font-mono text-spark tracking-widest uppercase">Electrical Engineering</span>
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-8 font-medium text-sm text-white/85">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active text-white' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active text-white' : '' }}">About</a>
                <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services*') ? 'active text-white' : '' }}">Services</a>
                <a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects') ? 'active text-white' : '' }}">Projects</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active text-white' : '' }}">Contact</a>

                <a href="{{ route('founder.profile') }}" class="flex items-center gap-2 pl-4 ml-2 border-l border-white/15 group">
                    <span class="w-9 h-9 rounded-full bg-circuit ring-2 ring-transparent group-hover:ring-volt overflow-hidden flex items-center justify-center text-white text-sm font-bold transition-all">
                        @if($founderNav->photo)
                            <img src="{{ asset('storage/'.$founderNav->photo) }}" class="w-full h-full object-cover" alt="{{ $founderNav->name }}">
                        @else
                            {{ collect(explode(' ', $founderNav->name))->map(fn($w)=>$w[0] ?? '')->join('') }}
                        @endif
                    </span>
                    <span class="text-xs text-white/70 group-hover:text-white">Founder</span>
                </a>
            </nav>

            <a href="{{ route('contact') }}" class="hidden lg:inline-flex btn-volt text-sm">
                <i class="bi bi-telephone-fill"></i> Get Free Quote
            </a>

            <button id="menuBtn" class="lg:hidden text-white text-2xl">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div id="mobileMenu" class="hidden lg:hidden pb-5 border-t border-white/10 pt-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-2 py-2.5 rounded-lg text-white/90 hover:bg-white/5">Home</a>
            <a href="{{ route('about') }}" class="block px-2 py-2.5 rounded-lg text-white/90 hover:bg-white/5">About</a>
            <a href="{{ route('services') }}" class="block px-2 py-2.5 rounded-lg text-white/90 hover:bg-white/5">Services</a>
            <a href="{{ route('projects') }}" class="block px-2 py-2.5 rounded-lg text-white/90 hover:bg-white/5">Projects</a>
            <a href="{{ route('founder.profile') }}" class="flex items-center gap-2 px-2 py-2.5 rounded-lg text-white/90 hover:bg-white/5">
                <span class="w-6 h-6 rounded-full bg-circuit overflow-hidden flex items-center justify-center text-[10px]">
                    @if($founderNav->photo)
                        <img src="{{ asset('storage/'.$founderNav->photo) }}" class="w-full h-full object-cover" alt="">
                    @endif
                </span>
                Founder Profile
            </a>
            <a href="{{ route('contact') }}" class="block px-2 py-2.5 rounded-lg text-white/90 hover:bg-white/5">Contact</a>
            <a href="{{ route('contact') }}" class="btn-volt w-full justify-center mt-2">
                <i class="bi bi-telephone-fill"></i> Get Free Quote
            </a>
        </div>
    </div>
</header>
