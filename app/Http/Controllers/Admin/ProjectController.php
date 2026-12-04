<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $projects = Project::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('technology', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");

                    if (Schema::hasColumn('projects', 'plat_nomor')) {
                        $q->orWhere('plat_nomor', 'like', "%{$search}%");
                    }
                    if (Schema::hasColumn('projects', 'rute')) {
                        $q->orWhere('rute', 'like', "%{$search}%");
                    }
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', compact('projects', 'search'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'technology'  => ['nullable', 'string', 'max:255'],
            'plat_nomor'  => ['nullable', 'string', 'max:100'],
            'rute'        => ['nullable', 'string', 'max:255'],
            'kapasitas'   => ['nullable', 'string', 'max:100'],
            'fasilitas'   => ['nullable', 'string', 'max:500'],
            'harga'       => ['nullable', 'string', 'max:100'],
            'status'      => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data project/armada PO. 27 Trans berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'technology'  => ['nullable', 'string', 'max:255'],
            'plat_nomor'  => ['nullable', 'string', 'max:100'],
            'rute'        => ['nullable', 'string', 'max:255'],
            'kapasitas'   => ['nullable', 'string', 'max:100'],
            'fasilitas'   => ['nullable', 'string', 'max:500'],
            'harga'       => ['nullable', 'string', 'max:100'],
            'status'      => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($project->image && Storage::disk('public')->exists($project->image)) {
                Storage::disk('public')->delete($project->image);
            }
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data project/armada berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->image && Storage::disk('public')->exists($project->image)) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data project/armada berhasil dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $projects = Project::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('technology', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.projects.pdf', compact('projects', 'search'));
    }
}