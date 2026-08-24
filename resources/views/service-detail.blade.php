@extends('layouts.app')
@section('title', $service->title)

@section('content')
<section class="circuit-bg py-16">
    <div class="max-w-5xl mx-auto px-5">
        <a href="{{ route('services') }}" class="text-white/50 text-sm hover:text-volt"><i class="bi bi-arrow-left"></i> Back to Services</a>
        <div class="flex items-center gap-4 mt-5">
            <span class="w-14 h-14 rounded-xl bg-volt flex items-center justify-center text-white text-2xl shrink-0">
                <i class="bi {{ $service->icon ?: 'bi-lightning-charge-fill' }}"></i>
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-white">{{ $service->title }}</h1>
        </div>
    </div>
</section>

<section class="max-w-5xl mx-auto px-5 py-16 grid lg:grid-cols-3 gap-12">
    <div class="lg:col-span-2">
        @if($service->image)
            <img src="{{ asset('storage/'.$service->image) }}" class="rounded-xl w-full h-72 object-cover mb-8" alt="{{ $service->title }}">
        @endif
        <p class="text-ink/60 text-lg leading-relaxed">{{ $service->short_description }}</p>
        @if($service->description)
            <div class="prose prose-sm max-w-none text-ink/70 leading-relaxed mt-6 whitespace-pre-line">{{ $service->description }}</div>
        @endif
    </div>

    <div class="notch-card p-7 bg-navy h-fit sticky top-24">
        <h3 class="font-display text-white font-bold text-lg mb-3">Is Service Ke Liye Enquiry Karein</h3>
        <p class="text-white/55 text-sm mb-5">Free consultation ke liye humse sampark karein.</p>
        <a href="{{ route('contact') }}" class="btn-volt w-full justify-center"><i class="bi bi-telephone-fill"></i> Contact Now</a>
    </div>
</section>
@endsection
