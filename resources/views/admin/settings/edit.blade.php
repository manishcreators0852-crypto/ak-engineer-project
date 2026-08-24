@extends('layouts.admin')
@section('title', 'Site Settings')

@section('content')
<div class="max-w-3xl">
    <p class="text-sm text-ink/50 mb-6">Website ki general content, contact details aur branding yahan se manage karein.</p>

    <div class="bg-white rounded-2xl border border-mist-2 p-7">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            <div>
                <h3 class="font-display font-semibold text-navy mb-4 text-sm uppercase tracking-wide">Branding</h3>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="text-sm font-medium text-ink/70">Site Name</label>
                        <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Tagline</label>
                        <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Logo</label>
                        <input type="file" name="logo" accept="image/*" class="mt-1.5 w-full text-sm">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Hero Background Image</label>
                        <input type="file" name="hero_image" accept="image/*" class="mt-1.5 w-full text-sm">
                    </div>
                </div>
            </div>

            <div class="border-t border-mist-2 pt-6">
                <h3 class="font-display font-semibold text-navy mb-4 text-sm uppercase tracking-wide">Homepage Hero</h3>
                <div class="space-y-5">
                    <div>
                        <label class="text-sm font-medium text-ink/70">Hero Heading</label>
                        <input type="text" name="hero_heading" value="{{ old('hero_heading', $settings['hero_heading'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Hero Sub-heading</label>
                        <textarea name="hero_subheading" rows="2" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('hero_subheading', $settings['hero_subheading'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="border-t border-mist-2 pt-6">
                <h3 class="font-display font-semibold text-navy mb-4 text-sm uppercase tracking-wide">About / Stats</h3>
                <div>
                    <label class="text-sm font-medium text-ink/70">About Text</label>
                    <textarea name="about_text" rows="3" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">{{ old('about_text', $settings['about_text'] ?? '') }}</textarea>
                </div>
                <div class="grid sm:grid-cols-3 gap-5 mt-5">
                    <div>
                        <label class="text-sm font-medium text-ink/70">Years Experience</label>
                        <input type="text" name="years_experience" value="{{ old('years_experience', $settings['years_experience'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Projects Completed</label>
                        <input type="text" name="projects_completed" value="{{ old('projects_completed', $settings['projects_completed'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Happy Clients</label>
                        <input type="text" name="happy_clients" value="{{ old('happy_clients', $settings['happy_clients'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                </div>
            </div>

            <div class="border-t border-mist-2 pt-6">
                <h3 class="font-display font-semibold text-navy mb-4 text-sm uppercase tracking-wide">Contact Info</h3>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="text-sm font-medium text-ink/70">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $settings['phone'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Email</label>
                        <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-ink/70">Business Hours</label>
                        <input type="text" name="business_hours" value="{{ old('business_hours', $settings['business_hours'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-ink/70">Address</label>
                        <input type="text" name="address" value="{{ old('address', $settings['address'] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-ink/70">Google Map Embed URL (optional)</label>
                        <input type="text" name="map_embed_url" value="{{ old('map_embed_url', $settings['map_embed_url'] ?? '') }}" placeholder="https://www.google.com/maps/embed?..." class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-volt">
                    </div>
                </div>
            </div>

            <div class="border-t border-mist-2 pt-6">
                <h3 class="font-display font-semibold text-navy mb-4 text-sm uppercase tracking-wide">Social Links</h3>
                <div class="grid sm:grid-cols-2 gap-5">
                    @foreach(['facebook_url'=>'Facebook','instagram_url'=>'Instagram','linkedin_url'=>'LinkedIn','youtube_url'=>'YouTube'] as $key => $label)
                        <div>
                            <label class="text-sm font-medium text-ink/70">{{ $label }} URL</label>
                            <input type="url" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="mt-1.5 w-full rounded-lg border border-mist-2 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-volt">
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="bg-volt hover:bg-orange-600 text-white font-semibold px-6 py-2.5 rounded-lg">Save Settings</button>
        </form>
    </div>
</div>
@endsection
