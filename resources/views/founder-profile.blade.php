@extends('layouts.app')
@section('title', $founder->name.' — Founder Profile')

@section('content')
<section class="circuit-bg relative py-20">
    <svg class="circuit-trace-svg hidden md:block" viewBox="0 0 1200 400" preserveAspectRatio="none">
        <path d="M0 340 L260 340 L300 300 L640 300 L680 260 L1200 260" />
        <circle cx="300" cy="300" r="4" />
    </svg>
    <div class="max-w-6xl mx-auto px-5 relative grid lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-4 reveal">
            <div class="notch-card p-3 max-w-xs mx-auto">
                <div class="rounded-xl overflow-hidden bg-gradient-to-br from-navy to-circuit h-80 flex items-center justify-center">
                    @if($founder->photo)
                        <img src="{{ asset('storage/'.$founder->photo) }}" class="w-full h-full object-cover" alt="{{ $founder->name }}">
                    @else
                        <i class="bi bi-person-badge text-8xl text-white/30"></i>
                    @endif
                </div>
            </div>
        </div>
        <div class="lg:col-span-8 reveal">
            <span class="font-mono text-xs uppercase tracking-widest text-spark">Founder Profile</span>
            <h1 class="font-display text-4xl font-bold text-white mt-3">{{ $founder->name }}</h1>
            <p class="text-spark font-semibold mt-2">{{ $founder->designation }}</p>
            <div class="flex flex-wrap gap-3 mt-6">
                <span class="bg-white/10 rounded-full px-4 py-1.5 text-xs font-mono text-white/80"><i class="bi bi-mortarboard-fill text-volt mr-1"></i>{{ $founder->qualification }}</span>
                <span class="bg-white/10 rounded-full px-4 py-1.5 text-xs font-mono text-white/80"><i class="bi bi-award-fill text-volt mr-1"></i>{{ $founder->experience }} Experience</span>
                @if($founder->email)
                <a href="mailto:{{ $founder->email }}" class="bg-white/10 rounded-full px-4 py-1.5 text-xs font-mono text-white/80 hover:bg-volt hover:text-white transition-colors"><i class="bi bi-envelope-fill mr-1"></i>{{ $founder->email }}</a>
                @endif
                @if($founder->phone)
                <a href="tel:{{ $founder->phone }}" class="bg-white/10 rounded-full px-4 py-1.5 text-xs font-mono text-white/80 hover:bg-volt hover:text-white transition-colors"><i class="bi bi-telephone-fill mr-1"></i>{{ $founder->phone }}</a>
                @endif
                @if($founder->linkedin_url)
                <a href="{{ $founder->linkedin_url }}" target="_blank" class="bg-white/10 rounded-full px-4 py-1.5 text-xs font-mono text-white/80 hover:bg-volt hover:text-white transition-colors"><i class="bi bi-linkedin mr-1"></i>LinkedIn</a>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-5 py-20 grid lg:grid-cols-3 gap-14">
    <div class="lg:col-span-2 reveal">
        <span class="font-mono text-xs uppercase tracking-widest text-volt">Biography</span>
        <h2 class="font-display text-2xl font-bold text-navy mt-3">About {{ $founder->name }}</h2>
        <div class="text-ink/65 leading-relaxed mt-5 whitespace-pre-line">{{ $founder->full_bio ?: $founder->short_bio }}</div>
    </div>

    <div class="space-y-8 reveal">
        @if(!empty($founder->expertise_areas))
        <div class="notch-card p-6">
            <h3 class="font-display font-semibold text-navy mb-4"><i class="bi bi-lightning-charge-fill text-volt mr-1"></i> Areas of Expertise</h3>
            <ul class="space-y-2.5">
                @foreach($founder->expertise_areas as $area)
                    <li class="flex items-start gap-2 text-sm text-ink/65"><i class="bi bi-check-circle-fill text-volt mt-0.5"></i> {{ $area }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(!empty($founder->achievements))
        <div class="notch-card p-6 bg-navy">
            <h3 class="font-display font-semibold text-white mb-4"><i class="bi bi-award-fill text-spark mr-1"></i> Achievements</h3>
            <ul class="space-y-2.5">
                @foreach($founder->achievements as $a)
                    <li class="flex items-start gap-2 text-sm text-white/70"><i class="bi bi-star-fill text-spark mt-0.5"></i> {{ $a }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</section>
@endsection
