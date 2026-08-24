@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    @foreach([
        ['label'=>'Services', 'value'=>$servicesCount, 'icon'=>'bi-lightning-charge-fill', 'link'=>route('admin.services.index')],
        ['label'=>'Projects', 'value'=>$projectsCount, 'icon'=>'bi-images', 'link'=>route('admin.projects.index')],
        ['label'=>'Testimonials', 'value'=>$testimonialsCount, 'icon'=>'bi-chat-quote-fill', 'link'=>route('admin.testimonials.index')],
        ['label'=>'Unread Enquiries', 'value'=>$unreadMessages, 'icon'=>'bi-envelope-fill', 'link'=>route('admin.messages.index')],
    ] as $card)
        <a href="{{ $card['link'] }}" class="bg-white rounded-2xl border border-mist-2 p-6 hover:border-volt hover:shadow-lg transition-all">
            <div class="w-11 h-11 rounded-xl bg-navy text-volt flex items-center justify-center text-xl mb-4"><i class="bi {{ $card['icon'] }}"></i></div>
            <p class="font-mono text-2xl font-bold text-navy">{{ $card['value'] }}</p>
            <p class="text-xs text-ink/50 mt-1">{{ $card['label'] }}</p>
        </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-mist-2 p-6">
    <div class="flex items-center justify-between mb-5">
        <h2 class="font-display font-bold text-navy">Recent Enquiries</h2>
        <a href="{{ route('admin.messages.index') }}" class="text-volt text-sm font-semibold">View All</a>
    </div>

    @if($recentMessages->isEmpty())
        <p class="text-sm text-ink/40 text-center py-8">Abhi koi enquiry nahi aayi hai.</p>
    @else
        <div class="divide-y divide-mist-2">
            @foreach($recentMessages as $msg)
                <a href="{{ route('admin.messages.show', $msg) }}" class="flex items-center justify-between py-4 hover:bg-mist/50 -mx-2 px-2 rounded-lg">
                    <div>
                        <p class="text-sm font-semibold text-navy">{{ $msg->name }} @if(!$msg->is_read)<span class="ml-2 bg-volt text-white text-[10px] px-2 py-0.5 rounded-full">NEW</span>@endif</p>
                        <p class="text-xs text-ink/50 mt-0.5">{{ $msg->subject ?: 'No subject' }} &middot; {{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                    <i class="bi bi-chevron-right text-ink/30"></i>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
