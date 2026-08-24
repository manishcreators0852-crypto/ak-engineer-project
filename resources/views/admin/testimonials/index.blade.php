@extends('layouts.admin')
@section('title', 'Testimonials')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink/50">Client reviews manage karein jo homepage par dikhte hain.</p>
    <a href="{{ route('admin.testimonials.create') }}" class="bg-volt hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg inline-flex items-center gap-2"><i class="bi bi-plus-lg"></i> Add Testimonial</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($testimonials as $t)
        <div class="bg-white rounded-2xl border border-mist-2 p-6">
            <div class="text-spark text-sm mb-2">@for($s=0;$s<$t->rating;$s++)<i class="bi bi-star-fill"></i>@endfor</div>
            <p class="text-sm text-ink/60 line-clamp-3">&ldquo;{{ $t->message }}&rdquo;</p>
            <p class="font-semibold text-navy text-sm mt-4">{{ $t->client_name }}</p>
            <p class="text-xs text-ink/40">{{ $t->client_designation }}</p>
            <div class="flex items-center justify-between mt-4">
                @if($t->is_active)
                    <span class="bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Active</span>
                @else
                    <span class="bg-gray-100 text-gray-500 text-xs font-semibold px-2.5 py-1 rounded-full">Hidden</span>
                @endif
                <div class="flex gap-3">
                    <a href="{{ route('admin.testimonials.edit', $t) }}" class="text-circuit"><i class="bi bi-pencil-fill"></i></a>
                    <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete karein?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500"><i class="bi bi-trash-fill"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-ink/40 col-span-full text-center py-10">Koi testimonial nahi mila.</p>
    @endforelse
</div>

<div class="mt-6">{{ $testimonials->links() }}</div>
@endsection
