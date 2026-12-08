<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'teknologi' => 'nullable|string|max:255',
            'link' => 'nullable|url',
        ]);

        $data = $request->only([
            'nama_proyek',
            'deskripsi',
            'teknologi',
            'link',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('projects', 'public');
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil ditambahkan!');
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
        $request->validate([
            'nama_proyek' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'teknologi' => 'nullable|string|max:255',
            'link' => 'nullable|url',
        ]);

        $data = $request->only([
            'nama_proyek',
            'deskripsi',
            'teknologi',
            'link',
        ]);

        if ($request->hasFile('foto')) {
            if ($project->foto) {
                Storage::disk('public')->delete($project->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('projects', 'public');
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil diubah!');
    }

    public function destroy(Project $project)
    {
        if ($project->foto) {
            Storage::disk('public')->delete($project->foto);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus!');
    }
}