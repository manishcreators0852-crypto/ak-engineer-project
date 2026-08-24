@extends('layouts.admin')
@section('title', 'Projects / Gallery')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink/50">Completed projects ki photos aur details manage karein.</p>
    <a href="{{ route('admin.projects.create') }}" class="bg-volt hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg inline-flex items-center gap-2"><i class="bi bi-plus-lg"></i> Add Project</a>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($projects as $project)
        <div class="bg-white rounded-2xl border border-mist-2 overflow-hidden">
            <img src="{{ asset('storage/'.$project->image) }}" class="w-full h-40 object-cover">
            <div class="p-5">
                <p class="font-semibold text-navy">{{ $project->title }}</p>
                <p class="text-xs text-ink/40 mt-1">{{ $project->client_name }}</p>
                <div class="flex items-center justify-between mt-4">
                    @if($project->is_active)
                        <span class="bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Active</span>
                    @else
                        <span class="bg-gray-100 text-gray-500 text-xs font-semibold px-2.5 py-1 rounded-full">Hidden</span>
                    @endif
                    <div class="flex gap-3">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="text-circuit"><i class="bi bi-pencil-fill"></i></a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete karein?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-ink/40 col-span-full text-center py-10">Koi project nahi mila.</p>
    @endforelse
</div>

<div class="mt-6">{{ $projects->links() }}</div>
@endsection
