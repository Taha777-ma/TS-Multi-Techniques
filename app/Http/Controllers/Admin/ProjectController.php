<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Category;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['category', 'images'])->latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = Category::where('type', 'projet')->get();
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'required|in:published,draft',
            'cover_image' => 'nullable|image|max:2048',
            'client'      => 'nullable|string|max:255',
            'location'    => 'nullable|string|max:255',
            'surface'     => 'nullable|string|max:255',
            'year'        => 'nullable|string|max:255',
            'duration'    => 'nullable|string|max:255',
        ]);

        $data = $request->except('cover_image', 'images');
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('projects', 'public');
        }

        $project = Project::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('projects/gallery', 'public');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'order'      => $i,
                ]);
            }
        }

        if (! $project->cover_image) {
            $firstGallery = $project->images()->orderBy('order')->first();
            if ($firstGallery) {
                $project->update(['cover_image' => $firstGallery->image_path]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Projet créé avec succès.');
    }

    public function edit(Project $project)
    {
        $categories = Category::where('type', 'projet')->get();
        return view('admin.projects.edit', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'status'      => 'required|in:published,draft',
            'cover_image' => 'nullable|image|max:2048',
            'client'      => 'nullable|string|max:255',
            'location'    => 'nullable|string|max:255',
            'surface'     => 'nullable|string|max:255',
            'year'        => 'nullable|string|max:255',
            'duration'    => 'nullable|string|max:255',
        ]);

        $data = $request->except('cover_image', 'images');
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('projects', 'public');
        }

        $project->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $path = $image->store('projects/gallery', 'public');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'order'      => $i,
                ]);
            }
        }

        $project->refresh();
        if (! $project->cover_image) {
            $firstGallery = $project->images()->orderBy('order')->first();
            if ($firstGallery) {
                $project->update(['cover_image' => $firstGallery->image_path]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Projet mis à jour.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')
            ->with('success', 'Projet supprimé.');
    }

    public function show(Project $project)
    {
        return redirect()->route('admin.projects.edit', $project);
    }

    public function destroyImage(Project $project, ProjectImage $image)
    {
        if ($image->project_id !== $project->id) {
            abort(404);
        }

        if ($project->cover_image === $image->image_path) {
            $project->update(['cover_image' => null]);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        $project->refresh();
        if (! $project->cover_image) {
            $firstGallery = $project->images()->orderBy('order')->first();
            if ($firstGallery) {
                $project->update(['cover_image' => $firstGallery->image_path]);
            }
        }

        return back()->with('success', 'Photo supprimée.');
    }
}
