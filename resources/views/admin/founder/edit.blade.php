@extends('layouts.admin')
@section('title', 'Founder Profile')

@section('content')
<div class="max-w-3xl">
    <p class="text-sm text-ink/50 mb-6">Yahan se Founder apni profile details, photo aur bio kabhi bhi update kar sakte hain — yeh site ke "Founder Profile" page par turant dikh jayega.</p>

    <div class="bg-white rounded-2xl border border-mist-2 p-7">
        <form action="{{ route('admin.founder.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-full bg-navy overflow-hidden flex items-center justify-center shrink-0">
                    @if($founder->photo)
                        <img src="{{ asset('storage/'.$founder->photo) }}" class="w-full h-full object-cover">
                    @else
                        <i class="bi bi-person-fill text-3xl text-white/40"></i>
                    @endif
                </div>
                <div class="flex-1">
                    <label class="text-sm font-medium text-ink/70">Profile Photo</label>
                    <input type="file" name="photo" accept="image/*" class="mt-1.5 w-full text-sm">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm font-medium text-ink/70">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $founder->name) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Designation</label>
                    <input type="text" name="designation" value="{{ old('designation', $founder->designation) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Qualification</label>
                    <input type="text" name="qualification" value="{{ old('qualification', $founder->qualification) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Experience</label>
                    <input type="text" name="experience" value="{{ old('experience', $founder->experience) }}" required class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Email</label>
                    <input type="email" name="email" value="{{ old('email', $founder->email) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
                <div>
                    <label class="text-sm font-medium text-ink/70">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $founder->phone) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                </div>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">LinkedIn URL</label>
                <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $founder->linkedin_url) }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Short Bio (homepage par dikhega)</label>
                <textarea name="short_bio" rows="3" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('short_bio', $founder->short_bio) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Full Biography (Profile page par dikhega)</label>
                <textarea name="full_bio" rows="6" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('full_bio', $founder->full_bio) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Expertise Areas (ek line me ek item)</label>
                <textarea name="expertise_areas" rows="4" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('expertise_areas', implode("\n", $founder->expertise_areas ?? [])) }}</textarea>
            </div>

            <div>
                <label class="text-sm font-medium text-ink/70">Achievements (ek line me ek item)</label>
                <textarea name="achievements" rows="4" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('achievements', implode("\n", $founder->achievements ?? [])) }}</textarea>
            </div>

            <button type="submit" class="bg-volt hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg">Save Founder Profile</button>
        </form>
    </div>
</div>
@endsection
