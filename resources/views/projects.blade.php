@extends('layouts.app')
@section('title', 'Our Projects')

@section('content')
<section class="circuit-bg py-16">
    <div class="max-w-7xl mx-auto px-5">
        <span class="font-mono text-xs uppercase tracking-widest text-spark">Our Work</span>
        <h1 class="font-display text-4xl font-bold text-white mt-3">Completed Projects</h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-5 py-20">
    @if($projects->isEmpty())
        <p class="text-center text-ink/50">Projects jald hi add kiye jayenge.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($projects as $i => $project)
                <div class="notch-card overflow-hidden reveal" style="transition-delay: {{ $i * 60 }}ms">
                    <img src="{{ asset('storage/'.$project->image) }}" class="w-full h-52 object-cover" alt="{{ $project->title }}">
                    <div class="p-6">
                        <h3 class="font-display font-semibold text-navy">{{ $project->title }}</h3>
                        @if($project->client_name)
                            <p class="text-xs text-ink/45 mt-1">Client: {{ $project->client_name }}</p>
                        @endif
                        @if($project->description)
                            <p class="text-sm text-ink/60 mt-3 leading-relaxed">{{ $project->description }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
