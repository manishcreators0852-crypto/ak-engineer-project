@extends('layouts.app')
@section('title', 'Our Services')

@section('content')
<section class="circuit-bg py-16">
    <div class="max-w-7xl mx-auto px-5">
        <span class="font-mono text-xs uppercase tracking-widest text-spark">What We Offer</span>
        <h1 class="font-display text-4xl font-bold text-white mt-3">Our Services</h1>
        <p class="text-white/60 mt-3 max-w-xl">Residential, commercial aur industrial &mdash; har zaroorat ke liye electrical solutions.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-5 py-20">
    @if($services->isEmpty())
        <p class="text-center text-ink/50">Services jald hi add ki jayengi.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($services as $i => $service)
                <div class="notch-card p-7 reveal" style="transition-delay: {{ $i * 60 }}ms">
                    <div class="w-[52px] h-[52px] rounded-xl bg-navy flex items-center justify-center text-volt text-2xl mb-5">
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
    @endif
</section>
@endsection
