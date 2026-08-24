@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
<section class="circuit-bg py-16">
    <div class="max-w-7xl mx-auto px-5">
        <span class="font-mono text-xs uppercase tracking-widest text-spark">Get In Touch</span>
        <h1 class="font-display text-4xl font-bold text-white mt-3">Contact Us</h1>
        <p class="text-white/60 mt-3 max-w-xl">Kisi bhi electrical requirement ke liye aaj hi humse sampark karein.</p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-5 py-20 grid lg:grid-cols-12 gap-12">
    <div class="lg:col-span-7 reveal">
        <div class="notch-card p-8">
            <h2 class="font-display text-xl font-bold text-navy mb-6">Send Us a Message</h2>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm mb-5">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="text-sm font-medium text-ink/70">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Message</label>
                    <textarea name="message" rows="5" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn-volt w-full justify-center"><i class="bi bi-send-fill"></i> Send Message</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6 reveal">
        <div class="notch-card p-7 bg-navy">
            <h3 class="font-display text-white font-bold mb-5">Contact Information</h3>
            <ul class="space-y-4 text-sm text-white/70">
                <li class="flex gap-3"><i class="bi bi-telephone-fill text-volt mt-0.5"></i> {{ \App\Models\SiteSetting::get('phone') }}</li>
                <li class="flex gap-3"><i class="bi bi-whatsapp text-volt mt-0.5"></i> {{ \App\Models\SiteSetting::get('whatsapp') }}</li>
                <li class="flex gap-3"><i class="bi bi-envelope-fill text-volt mt-0.5"></i> {{ \App\Models\SiteSetting::get('email') }}</li>
                <li class="flex gap-3"><i class="bi bi-geo-alt-fill text-volt mt-0.5"></i> {{ \App\Models\SiteSetting::get('address') }}</li>
                <li class="flex gap-3"><i class="bi bi-clock-fill text-volt mt-0.5"></i> {{ \App\Models\SiteSetting::get('business_hours') }}</li>
            </ul>
        </div>

        @if(\App\Models\SiteSetting::get('map_embed_url'))
            <div class="notch-card overflow-hidden">
                <iframe src="{{ \App\Models\SiteSetting::get('map_embed_url') }}" class="w-full h-64 border-0" loading="lazy"></iframe>
            </div>
        @endif
    </div>
</section>
@endsection
