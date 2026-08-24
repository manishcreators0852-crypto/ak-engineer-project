<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service add ho gayi.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service update ho gayi.');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();

        return back()->with('success', 'Service delete ho gayi.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'title'             => ['required', 'string', 'max:150'],
            'icon'              => ['nullable', 'string', 'max:50'],
            'short_description' => ['required', 'string', 'max:255'],
            'description'       => ['nullable', 'string'],
            'sort_order'        => ['nullable', 'integer'],
            'image'             => ['nullable', 'image', 'max:2048'],
        ]);

        return [
            'title'             => $request->input('title'),
            'icon'              => $request->input('icon'),
            'short_description' => $request->input('short_description'),
            'description'       => $request->input('description'),
            'sort_order'        => $request->input('sort_order', 0),
            'is_active'         => $request->boolean('is_active'),
            'slug'              => Str::slug($request->input('title')) . '-' . Str::random(4),
        ];
    }
}
