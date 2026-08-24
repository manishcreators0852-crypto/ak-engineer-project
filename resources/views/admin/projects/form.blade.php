@extends('layouts.admin')
@section('title', $project->exists ? 'Edit Project' : 'Add Project')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.projects.index') }}" class="text-sm text-ink/50 hover:text-volt"><i class="bi bi-arrow-left"></i> Back to Projects</a>

    <div class="bg-white rounded-2xl border border-mist-2 p-7 mt-4">
        <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($project->exists) @method('PUT') @endif

            <div>
                <label class="text-sm font-medium text-ink/70">Project Title</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm font-medium text-ink/70">Client Name</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Completed On</label>
                    <input type="date" name="completed_on" value="{{ old('completed_on', optional($project->completed_on)->format('Y-m-d')) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Description</label>
                <textarea name="description" rows="4" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Photo {{ $project->exists ? '' : '(required)' }}</label>
                <input type="file" name="image" accept="image/*" {{ $project->exists ? '' : 'required' }} class="mt-1.5 w-full text-sm">
                @if($project->image)
                    <img src="{{ asset('storage/'.$project->image) }}" class="h-24 rounded-lg mt-3 object-cover">
                @endif
            </div>

            <label class="flex items-center gap-2 text-sm text-ink/70">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $project->is_active ?? true) ? 'checked' : '' }} class="rounded">
                Website par active/visible rakhein
            </label>

            <div class="flex gap-3 pt-3">
                <button type="submit" class="bg-volt hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg">{{ $project->exists ? 'Update' : 'Add Project' }}</button>
                <a href="{{ route('admin.projects.index') }}" class="text-ink/50 font-medium px-4 py-2.5">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
