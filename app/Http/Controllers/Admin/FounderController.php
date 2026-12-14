<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FounderProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FounderController extends Controller
{
    public function edit()
    {
        $founder = FounderProfile::instance();

        return view('admin.founder.edit', compact('founder'));
    }

    public function update(Request $request)
    {
        $founder = FounderProfile::instance();

        $data = $request->validate([
            'name'            => ['required', 'string', 'max:150'],
            'designation'     => ['required', 'string', 'max:150'],
            'qualification'   => ['required', 'string', 'max:150'],
            'experience'      => ['required', 'string', 'max:50'],
            'short_bio'       => ['nullable', 'string', 'max:500'],
            'full_bio'        => ['nullable', 'string'],
            'email'           => ['nullable', 'email', 'max:150'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'linkedin_url'    => ['nullable', 'url', 'max:255'],
            'photo'           => ['nullable', 'image', 'max:2048'],
            'achievements'    => ['nullable', 'string'],
            'expertise_areas' => ['nullable', 'string'],
        ]);

        $data['achievements'] = $this->linesToArray($request->input('achievements'));
        $data['expertise_areas'] = $this->linesToArray($request->input('expertise_areas'));

        if ($request->hasFile('photo')) {

            // Create public/founder directory if not exists
            $destinationPath = public_path('founder');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Delete old image
            if ($founder->photo && file_exists(public_path($founder->photo))) {
                unlink(public_path($founder->photo));
            }

            // Upload new image
            $imageName = time() . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();

            $request->file('photo')->move($destinationPath, $imageName);

            $data['photo'] = 'founder/' . $imageName;
        }

        $founder->update($data);

        return back()->with('success', 'Founder profile update ho gayi.');
    }

    private function linesToArray(?string $text): array
    {
        if (empty($text)) {
            return [];
        }

        return collect(explode("\n", $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
