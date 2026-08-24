@extends('layouts.admin')
@section('title', 'Enquiries')

@section('content')
<div class="bg-white rounded-2xl border border-mist-2 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-mist text-ink/50 text-xs uppercase">
            <tr>
                <th class="text-left px-6 py-3">Name</th>
                <th class="text-left px-6 py-3">Subject</th>
                <th class="text-left px-6 py-3">Received</th>
                <th class="text-right px-6 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-mist-2">
            @forelse($messages as $msg)
                <tr class="hover:bg-mist/40 {{ !$msg->is_read ? 'bg-orange-50/40' : '' }}">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-navy">{{ $msg->name }} @if(!$msg->is_read)<span class="ml-2 bg-volt text-white text-[10px] px-2 py-0.5 rounded-full">NEW</span>@endif</p>
                        <p class="text-xs text-ink/40">{{ $msg->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-ink/60">{{ $msg->subject ?: '—' }}</td>
                    <td class="px-6 py-4 text-ink/50">{{ $msg->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="text-circuit hover:text-navy mr-3"><i class="bi bi-eye-fill"></i></a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="inline" onsubmit="return confirm('Delete karein?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-10 text-ink/40">Abhi koi enquiry nahi hai.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $messages->links() }}</div>
@endsection
