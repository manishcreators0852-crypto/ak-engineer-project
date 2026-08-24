<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')->paginate(10);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('client_photo')) {
            $data['client_photo'] = $request->file('client_photo')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial add ho gaya.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $this->validated($request);

        if ($request->hasFile('client_photo')) {
            if ($testimonial->client_photo) {
                Storage::disk('public')->delete($testimonial->client_photo);
            }
            $data['client_photo'] = $request->file('client_photo')->store('testimonials', 'public');
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial update ho gaya.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->client_photo) {
            Storage::disk('public')->delete($testimonial->client_photo);
        }
        $testimonial->delete();

        return back()->with('success', 'Testimonial delete ho gaya.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'client_name'        => ['required', 'string', 'max:150'],
            'client_designation' => ['nullable', 'string', 'max:150'],
            'message'             => ['required', 'string', 'max:1000'],
            'rating'              => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order'          => ['nullable', 'integer'],
            'client_photo'        => ['nullable', 'image', 'max:2048'],
        ]);

        return [
            'client_name'        => $request->input('client_name'),
            'client_designation' => $request->input('client_designation'),
            'message'            => $request->input('message'),
            'rating'             => $request->input('rating'),
            'sort_order'         => $request->input('sort_order', 0),
            'is_active'          => $request->boolean('is_active'),
        ];
    }
}
