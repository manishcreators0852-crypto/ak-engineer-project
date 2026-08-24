@extends('layouts.app')

@section('title', \App\Models\SiteSetting::get('site_name'))
@section('subtitle', \App\Models\SiteSetting::get('tagline'))

@section('content')

{{-- ================= HERO ================= --}}
<section class="circuit-bg relative">
    <svg class="circuit-trace-svg hidden md:block" viewBox="0 0 1200 600" preserveAspectRatio="none">
        <path d="M0 480 L220 480 L260 440 L520 440 L560 400 L900 400 L940 360 L1200 360" />
        <path d="M0 120 L180 120 L220 160 L460 160 L500 200 L780 200 L820 240 L1200 240" />
        <circle cx="220" cy="480" r="4" />
        <circle cx="560" cy="400" r="4" />
        <circle cx="820" cy="240" r="4" />
    </svg>

    <div class="max-w-7xl mx-auto px-5 pt-20 pb-24 md:pt-28 md:pb-32 relative grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-7">
            <span class="inline-flex items-center gap-2 font-mono text-xs tracking-widest uppercase text-spark bg-white/5 border border-white/10 rounded-full px-4 py-1.5">
                <i class="bi bi-lightning-charge-fill"></i> {{ \App\Models\SiteSetting::get('years_experience','25+') }} Years of Trust
            </span>

            <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.4rem] leading-[1.08] font-bold text-white mt-6">
                {{ \App\Models\SiteSetting::get('hero_heading', 'Reliable Electrical Engineering Solutions') }}
            </h1>

            <p class="text-white/65 text-lg mt-6 max-w-xl leading-relaxed">
                {{ \App\Models\SiteSetting::get('hero_subheading') }}
            </p>

            <div class="flex flex-wrap gap-4 mt-9">
                <a href="{{ route('contact') }}" class="btn-volt"><i class="bi bi-telephone-fill"></i> Free Consultation</a>
                <a href="{{ route('services') }}" class="btn-ghost"><i class="bi bi-grid-fill"></i> View Services</a>
            </div>

            <div class="grid grid-cols-3 gap-6 mt-14 max-w-lg">
                <div>
                    <p class="stat-num text-3xl text-white">{{ \App\Models\SiteSetting::get('years_experience','25+') }}</p>
                    <p class="text-white/50 text-xs mt-1">Years Experience</p>
                </div>
                <div>
                    <p class="stat-num text-3xl text-white">{{ \App\Models\SiteSetting::get('projects_completed','500+') }}</p>
                    <p class="text-white/50 text-xs mt-1">Projects Done</p>
                </div>
                <div>
                    <p class="stat-num text-3xl text-white">{{ \App\Models\SiteSetting::get('happy_clients','300+') }}</p>
                    <p class="text-white/50 text-xs mt-1">Happy Clients</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 relative">
            <div class="notch-card p-2 rotate-1 hover:rotate-0 transition-transform">
                @php $heroImg = \App\Models\SiteSetting::get('hero_image'); @endphp
                @if($heroImg)
                    <img src="{{ asset('storage/'.$heroImg) }}" class="rounded-xl w-full h-[420px] object-cover" alt="Electrical Engineering Work">
                @else
                    <div class="rounded-xl w-full h-[420px] bg-gradient-to-br from-circuit to-navy flex items-center justify-center">
                        <i class="bi bi-lightning-charge-fill text-8xl text-volt/70"></i>
                    </div>
                @endif
            </div>
            <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl px-5 py-4 hidden sm:flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-orange-50 flex items-center justify-center text-volt text-xl"><i class="bi bi-patch-check-fill"></i></div>
                <div>
                    <p class="font-display font-bold text-sm text-ink">Certified Engineer</p>
                    <p class="text-xs text-ink/50">B.Tech &middot; MBA</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= SERVICES ================= --}}
<section class="max-w-7xl mx-auto px-5 py-24">
    <div class="max-w-2xl mx-auto text-center reveal">
        <span class="font-mono text-xs uppercase tracking-widest text-volt">What We Do</span>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-navy mt-3">Our Electrical Services</h2>
        <p class="text-ink/60 mt-4">Installation se maintenance tak &mdash; har electrical requirement ke liye ek complete solution.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7 mt-14">
        @foreach($services as $i => $service)
            <div class="notch-card p-7 reveal" style="transition-delay: {{ $i * 80 }}ms">
                <div class="w-13 h-13 w-[52px] h-[52px] rounded-xl bg-navy flex items-center justify-center text-volt text-2xl mb-5">
                    <i class="bi {{ $service->icon ?: 'bi-lightning-charge-fill' }}"></i>
                </div>
                <h3 class="font-display font-semibold text-lg text-navy">{{ $service->title }}</h3>
                <p class="text-sm text-ink/60 mt-2.5 leading-relaxed">{{ $service->short_description }}</p>
                <a href="{{ route('services.show', $service->slug) }}" class="inline-flex items-center gap-1.5 text-volt text-sm font-semibold mt-4 hover:gap-2.5 transition-all">
                    Learn more <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-12">
        <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-navy font-semibold border-b-2 border-volt pb-1 hover:gap-3 transition-all">
            View All Services <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

{{-- ================= FOUNDER HIGHLIGHT ================= --}}
<section class="bg-white py-24 border-y border-mist-2">
    <div class="max-w-7xl mx-auto px-5 grid lg:grid-cols-12 gap-14 items-center">
        <div class="lg:col-span-5 reveal">
            <a href="{{ route('founder.profile') }}" class="block notch-card p-3 max-w-sm mx-auto group">
                <div class="rounded-xl overflow-hidden bg-gradient-to-br from-navy to-circuit h-[380px] flex items-center justify-center relative">
                    @if($founder->photo)
                        <img src="{{ asset('storage/'.$founder->photo) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $founder->name }}">
                    @else
                        <i class="bi bi-person-badge text-8xl text-white/30"></i>
                    @endif
                    <span class="absolute bottom-3 right-3 bg-volt text-white text-xs font-semibold px-3 py-1.5 rounded-full">View Full Profile <i class="bi bi-arrow-up-right"></i></span>
                </div>
            </a>
        </div>
        <div class="lg:col-span-7 reveal">
            <span class="font-mono text-xs uppercase tracking-widest text-volt">Meet The Founder</span>
            <h2 class="font-display text-3xl sm:text-4xl font-bold text-navy mt-3">{{ $founder->name }}</h2>
            <p class="text-circuit font-semibold mt-1">{{ $founder->designation }}</p>

            <div class="flex flex-wrap gap-3 mt-5">
                <span class="bg-mist rounded-full px-4 py-1.5 text-xs font-mono text-ink/70"><i class="bi bi-mortarboard-fill text-volt mr-1"></i>{{ $founder->qualification }}</span>
                <span class="bg-mist rounded-full px-4 py-1.5 text-xs font-mono text-ink/70"><i class="bi bi-award-fill text-volt mr-1"></i>{{ $founder->experience }} Experience</span>
            </div>

            <p class="text-ink/65 leading-relaxed mt-6">{{ $founder->short_bio }}</p>

            <a href="{{ route('founder.profile') }}" class="btn-volt mt-7"><i class="bi bi-person-lines-fill"></i> Read Full Profile</a>
        </div>
    </div>
</section>

{{-- ================= TESTIMONIALS ================= --}}
@if($testimonials->count())
<section class="max-w-7xl mx-auto px-5 py-24">
    <div class="max-w-2xl mx-auto text-center reveal">
        <span class="font-mono text-xs uppercase tracking-widest text-volt">Client Feedback</span>
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-navy mt-3">What Our Clients Say</h2>
    </div>

    <div class="grid md:grid-cols-3 gap-7 mt-14">
        @foreach($testimonials as $i => $t)
            <div class="notch-card p-7 reveal" style="transition-delay: {{ $i * 80 }}ms">
                <div class="text-spark text-sm mb-3">
                    @for($s=0;$s<$t->rating;$s++)<i class="bi bi-star-fill"></i>@endfor
                </div>
                <p class="text-ink/70 text-sm leading-relaxed">&ldquo;{{ $t->message }}&rdquo;</p>
                <div class="flex items-center gap-3 mt-6">
                    <div class="w-10 h-10 rounded-full bg-navy text-white flex items-center justify-center font-semibold text-sm overflow-hidden">
                        @if($t->client_photo)
                            <img src="{{ asset('storage/'.$t->client_photo) }}" class="w-full h-full object-cover" alt="">
                        @else
                            {{ $t->client_name[0] }}
                        @endif
                    </div>
                    <div>
                        <p class="font-semibold text-sm text-navy">{{ $t->client_name }}</p>
                        <p class="text-xs text-ink/50">{{ $t->client_designation }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ================= CTA ================= --}}
<section class="circuit-bg relative">
    <div class="max-w-5xl mx-auto px-5 py-20 text-center relative reveal">
        <h2 class="font-display text-3xl sm:text-4xl font-bold text-white">Aapko Electrical Work Ki Zaroorat Hai?</h2>
        <p class="text-white/60 mt-4 max-w-xl mx-auto">Aaj hi hamse sampark karein aur ek free consultation payein.</p>
        <a href="{{ route('contact') }}" class="btn-volt mt-8"><i class="bi bi-telephone-fill"></i> Contact Us Now</a>
    </div>
</section>

@endsection
