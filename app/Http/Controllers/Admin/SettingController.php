<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /** Editable text fields shown in the settings form */
    private array $fields = [
        'site_name', 'tagline', 'hero_heading', 'hero_subheading',
        'about_text', 'phone', 'whatsapp', 'email', 'address',
        'map_embed_url', 'facebook_url', 'instagram_url', 'linkedin_url',
        'youtube_url', 'business_hours', 'years_experience', 'projects_completed', 'happy_clients',
    ];

    public function edit()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');

        return view('admin.settings.edit', [
            'settings' => $settings,
            'fields'   => $this->fields,
        ]);
    }

    public function update(Request $request)
    {
        foreach ($this->fields as $field) {
            if ($request->has($field)) {
                SiteSetting::set($field, $request->input($field));
            }
        }

        if ($request->hasFile('logo')) {
            $request->validate(['logo' => ['image', 'max:1024']]);
            $path = $request->file('logo')->store('branding', 'public');
            SiteSetting::set('logo', $path);
        }

        if ($request->hasFile('hero_image')) {
            $request->validate(['hero_image' => ['image', 'max:2048']]);
            $path = $request->file('hero_image')->store('branding', 'public');
            SiteSetting::set('hero_image', $path);
        }

        return back()->with('success', 'Website settings update ho gayi.');
    }
}
