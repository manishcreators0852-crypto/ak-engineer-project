@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.testimonials.index') }}" class="text-sm text-ink/50 hover:text-volt"><i class="bi bi-arrow-left"></i> Back to Testimonials</a>

    <div class="bg-white rounded-2xl border border-mist-2 p-7 mt-4">
        <form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($testimonial->exists) @method('PUT') @endif

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm font-medium text-ink/70">Client Name</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Designation</label>
                    <input type="text" name="client_designation" value="{{ old('client_designation', $testimonial->client_designation) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Message</label>
                <textarea name="message" rows="4" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('message', $testimonial->message) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Rating</label>
                <select name="rating" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    @for($i=5;$i>=1;$i--)
                        <option value="{{ $i }}" {{ old('rating', $testimonial->rating ?? 5) == $i ? 'selected' : '' }}>{{ $i }} Star</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Client Photo (optional)</label>
                <input type="file" name="client_photo" accept="image/*" class="mt-1.5 w-full text-sm">
                @if($testimonial->client_photo)
                    <img src="{{ asset('storage/'.$testimonial->client_photo) }}" class="h-16 w-16 rounded-full mt-3 object-cover">
                @endif
            </div>

            <label class="flex items-center gap-2 text-sm text-ink/70">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }} class="rounded">
                Website par active/visible rakhein
            </label>

            <div class="flex gap-3 pt-3">
                <button type="submit" class="bg-volt hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg">{{ $testimonial->exists ? 'Update' : 'Add Testimonial' }}</button>
                <a href="{{ route('admin.testimonials.index') }}" class="text-ink/50 font-medium px-4 py-2.5">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
