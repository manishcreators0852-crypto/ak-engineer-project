@extends('layouts.app')
@section('title', 'About Us')

@section('content')
<section class="circuit-bg py-16">
    <div class="max-w-7xl mx-auto px-5">
        <span class="font-mono text-xs uppercase tracking-widest text-spark">About Us</span>
        <h1 class="font-display text-4xl font-bold text-white mt-3">Who We Are</h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-5 py-20 grid lg:grid-cols-2 gap-14 items-start">
    <div class="reveal">
        <span class="font-mono text-xs uppercase tracking-widest text-volt">Our Story</span>
        <h2 class="font-display text-3xl font-bold text-navy mt-3">{{ \App\Models\SiteSetting::get('site_name') }}</h2>
        <p class="text-ink/65 leading-relaxed mt-5">{{ \App\Models\SiteSetting::get('about_text') }}</p>

        <div class="grid sm:grid-cols-3 gap-5 mt-10">
            <div class="notch-card p-5 text-center">
                <p class="stat-num text-2xl text-navy">{{ \App\Models\SiteSetting::get('years_experience','25+') }}</p>
                <p class="text-xs text-ink/50 mt-1">Years Experience</p>
            </div>
            <div class="notch-card p-5 text-center">
                <p class="stat-num text-2xl text-navy">{{ \App\Models\SiteSetting::get('projects_completed','500+') }}</p>
                <p class="text-xs text-ink/50 mt-1">Projects Done</p>
            </div>
            <div class="notch-card p-5 text-center">
                <p class="stat-num text-2xl text-navy">{{ \App\Models\SiteSetting::get('happy_clients','300+') }}</p>
                <p class="text-xs text-ink/50 mt-1">Happy Clients</p>
            </div>
        </div>
    </div>

    <div class="notch-card p-8 bg-navy reveal">
        <h3 class="font-display text-xl font-bold text-white mb-6">Why Choose Us</h3>
        <ul class="space-y-5">
            @foreach([
                ['icon'=>'bi-award-fill', 'title'=>'Experienced Team', 'desc'=>'25+ saal ka combined electrical engineering experience.'],
                ['icon'=>'bi-shield-check', 'title'=>'Safety First', 'desc'=>'Har project industry safety standards ke sath complete kiya jata hai.'],
                ['icon'=>'bi-clock-fill', 'title'=>'On-Time Delivery', 'desc'=>'Hum aapke project timeline ka poora respect karte hain.'],
                ['icon'=>'bi-tools', 'title'=>'Quality Workmanship', 'desc'=>'Best materials aur latest techniques ka istemal.'],
            ] as $item)
                <li class="flex gap-4">
                    <span class="w-11 h-11 rounded-lg bg-volt/15 text-volt flex items-center justify-center text-lg shrink-0"><i class="bi {{ $item['icon'] }}"></i></span>
                    <div>
                        <p class="text-white font-semibold text-sm">{{ $item['title'] }}</p>
                        <p class="text-white/55 text-sm mt-1">{{ $item['desc'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="bg-white border-t border-mist-2 py-20">
    <div class="max-w-4xl mx-auto px-5 text-center reveal">
        <span class="font-mono text-xs uppercase tracking-widest text-volt">Led By</span>
        <h2 class="font-display text-2xl font-bold text-navy mt-3">{{ $founder->name }}, {{ $founder->designation }}</h2>
        <p class="text-ink/60 mt-4">{{ $founder->short_bio }}</p>
        <a href="{{ route('founder.profile') }}" class="btn-volt mt-6"><i class="bi bi-person-lines-fill"></i> View Founder Profile</a>
    </div>
</section>
@endsection
