<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $request->file('image')->store('projects', 'public');

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project/Gallery item add ho gaya.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request, forUpdate: true);

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project update ho gaya.');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }
        $project->delete();

        return back()->with('success', 'Project delete ho gaya.');
    }

    private function validated(Request $request, bool $forUpdate = false): array
    {
        $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'description'   => ['nullable', 'string'],
            'client_name'   => ['nullable', 'string', 'max:150'],
            'completed_on'  => ['nullable', 'date'],
            'sort_order'    => ['nullable', 'integer'],
            'image'         => [$forUpdate ? 'nullable' : 'required', 'image', 'max:2048'],
        ]);

        return [
            'title'        => $request->input('title'),
            'description'  => $request->input('description'),
            'client_name'  => $request->input('client_name'),
            'completed_on' => $request->input('completed_on'),
            'sort_order'   => $request->input('sort_order', 0),
            'is_active'    => $request->boolean('is_active'),
        ];
    }
}
