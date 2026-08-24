@php
    $siteName = \App\Models\SiteSetting::get('site_name', 'AK Engineer & Services');
    $phone = \App\Models\SiteSetting::get('phone', '+91-98XXXXXXXX');
    $email = \App\Models\SiteSetting::get('email', 'info@akengineerservices.com');
    $address = \App\Models\SiteSetting::get('address', 'Jaipur, Rajasthan, India');
    $hours = \App\Models\SiteSetting::get('business_hours', 'Mon - Sat: 9:00 AM - 7:00 PM');
@endphp
<footer class="circuit-bg text-white/80 mt-24">
    <div class="max-w-7xl mx-auto px-5 py-16 grid gap-10 md:grid-cols-4">

        <div class="md:col-span-2 pr-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3 mb-4">
                <span class="w-10 h-10 rounded-lg bg-volt flex items-center justify-center text-white font-bold"><i class="bi bi-lightning-charge-fill"></i></span>
                <span class="text-white font-display text-lg font-bold">{{ $siteName }}</span>
            </a>
            <p class="text-sm leading-relaxed text-white/60 max-w-sm">
                {{ \App\Models\SiteSetting::get('about_text') }}
            </p>
            <div class="flex gap-3 mt-5">
                @foreach(['facebook_url'=>'facebook','instagram_url'=>'instagram','linkedin_url'=>'linkedin','youtube_url'=>'youtube'] as $key => $icon)
                    @if(\App\Models\SiteSetting::get($key))
                        <a href="{{ \App\Models\SiteSetting::get($key) }}" target="_blank" class="w-9 h-9 rounded-full border border-white/15 flex items-center justify-center hover:bg-volt hover:border-volt transition-colors">
                            <i class="bi bi-{{ $icon }}"></i>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div>
            <h4 class="font-display text-white font-semibold mb-4 text-sm tracking-wide uppercase">Quick Links</h4>
            <ul class="space-y-2.5 text-sm text-white/60">
                <li><a href="{{ route('about') }}" class="hover:text-volt">About Us</a></li>
                <li><a href="{{ route('services') }}" class="hover:text-volt">Our Services</a></li>
                <li><a href="{{ route('founder.profile') }}" class="hover:text-volt">Founder Profile</a></li>
                <li><a href="{{ route('projects') }}" class="hover:text-volt">Projects</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-volt">Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-display text-white font-semibold mb-4 text-sm tracking-wide uppercase">Contact</h4>
            <ul class="space-y-3 text-sm text-white/60">
                <li class="flex gap-2"><i class="bi bi-telephone-fill mt-0.5 text-volt"></i> {{ $phone }}</li>
                <li class="flex gap-2"><i class="bi bi-envelope-fill mt-0.5 text-volt"></i> {{ $email }}</li>
                <li class="flex gap-2"><i class="bi bi-geo-alt-fill mt-0.5 text-volt"></i> {{ $address }}</li>
                <li class="flex gap-2"><i class="bi bi-clock-fill mt-0.5 text-volt"></i> {{ $hours }}</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-5">
        <div class="max-w-7xl mx-auto px-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/45">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
            <p class="font-mono">Founded by Mr. Dharmendra Kumar Gautam &mdash; B.Tech, MBA</p>
        </div>
    </div>
</footer>
