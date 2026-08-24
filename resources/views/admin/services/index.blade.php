@extends('layouts.admin')
@section('title', 'Services')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink/50">Website par dikhne wali saari services yahan manage karein.</p>
    <a href="{{ route('admin.services.create') }}" class="bg-volt hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg inline-flex items-center gap-2"><i class="bi bi-plus-lg"></i> Add Service</a>
</div>

<div class="bg-white rounded-2xl border border-mist-2 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-mist text-ink/50 text-xs uppercase">
            <tr>
                <th class="text-left px-6 py-3">Service</th>
                <th class="text-left px-6 py-3">Order</th>
                <th class="text-left px-6 py-3">Status</th>
                <th class="text-right px-6 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-mist-2">
            @forelse($services as $service)
                <tr class="hover:bg-mist/40">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-lg bg-navy text-volt flex items-center justify-center"><i class="bi {{ $service->icon ?: 'bi-lightning-charge-fill' }}"></i></span>
                            <div>
                                <p class="font-semibold text-navy">{{ $service->title }}</p>
                                <p class="text-xs text-ink/40 line-clamp-1">{{ $service->short_description }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 font-mono">{{ $service->sort_order }}</td>
                    <td class="px-6 py-4">
                        @if($service->is_active)
                            <span class="bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Active</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 text-xs font-semibold px-2.5 py-1 rounded-full">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-circuit hover:text-navy mr-3"><i class="bi bi-pencil-fill"></i></a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('Kya aap sach me delete karna chahte hain?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-10 text-ink/40">Koi service nahi mili.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $services->links() }}</div>
@endsection
