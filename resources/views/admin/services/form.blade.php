@extends('layouts.admin')
@section('title', $service->exists ? 'Edit Service' : 'Add Service')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.services.index') }}" class="text-sm text-ink/50 hover:text-volt"><i class="bi bi-arrow-left"></i> Back to Services</a>

    <div class="bg-white rounded-2xl border border-mist-2 p-7 mt-4">
        <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($service->exists) @method('PUT') @endif

            <div>
                <label class="text-sm font-medium text-ink/70">Service Title</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm font-medium text-ink/70">Icon (Bootstrap Icon class)</label>
                    <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" placeholder="bi-lightning-charge-fill" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-volt">
                    <p class="text-xs text-ink/40 mt-1">Icons dekhne ke liye <a href="https://icons.getbootstrap.com" target="_blank" class="text-volt">icons.getbootstrap.com</a> visit karein.</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Short Description</label>
                <textarea name="short_description" rows="2" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('short_description', $service->short_description) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Full Description (detail page par dikhega)</label>
                <textarea name="description" rows="5" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('description', $service->description) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Image (optional)</label>
                <input type="file" name="image" accept="image/*" class="mt-1.5 w-full text-sm">
                @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}" class="h-24 rounded-lg mt-3 object-cover">
                @endif
            </div>

            <label class="flex items-center gap-2 text-sm text-ink/70">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }} class="rounded">
                Website par active/visible rakhein
            </label>

            <div class="flex gap-3 pt-3">
                <button type="submit" class="bg-volt hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg">{{ $service->exists ? 'Update Service' : 'Add Service' }}</button>
                <a href="{{ route('admin.services.index') }}" class="text-ink/50 font-medium px-4 py-2.5">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
