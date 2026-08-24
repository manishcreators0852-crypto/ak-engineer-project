@extends('layouts.admin')
@section('title', 'Enquiry Details')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.messages.index') }}" class="text-sm text-ink/50 hover:text-volt"><i class="bi bi-arrow-left"></i> Back to Enquiries</a>

    <div class="bg-white rounded-2xl border border-mist-2 p-7 mt-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="font-display font-bold text-lg text-navy">{{ $message->name }}</h2>
                <p class="text-xs text-ink/40 mt-1">{{ $message->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete karein?')">
                @csrf @method('DELETE')
                <button class="text-red-500 text-sm font-semibold"><i class="bi bi-trash-fill"></i> Delete</button>
            </form>
        </div>

        <dl class="grid sm:grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <dt class="text-ink/40 text-xs uppercase">Email</dt>
                <dd class="mt-1"><a href="mailto:{{ $message->email }}" class="text-circuit">{{ $message->email }}</a></dd>
            </div>
            @if($message->phone)
            <div>
                <dt class="text-ink/40 text-xs uppercase">Phone</dt>
                <dd class="mt-1"><a href="tel:{{ $message->phone }}" class="text-circuit">{{ $message->phone }}</a></dd>
            </div>
            @endif
            @if($message->subject)
            <div class="sm:col-span-2">
                <dt class="text-ink/40 text-xs uppercase">Subject</dt>
                <dd class="mt-1 text-ink">{{ $message->subject }}</dd>
            </div>
            @endif
        </dl>

        <div class="bg-mist rounded-xl p-5 text-sm text-ink/70 leading-relaxed whitespace-pre-line">{{ $message->message }}</div>

        <a href="mailto:{{ $message->email }}" class="bg-volt hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg inline-flex items-center gap-2 mt-6"><i class="bi bi-reply-fill"></i> Reply via Email</a>
    </div>
</div>
@endsection
