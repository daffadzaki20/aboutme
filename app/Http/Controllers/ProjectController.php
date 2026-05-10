<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PUBLIC PROJECTS
    |--------------------------------------------------------------------------
    */

    public function publicProjects()
    {
        $projects = Project::latest()->get();

        return view('pages.projects', compact('projects'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN PROJECTS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PROJECT
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.projects.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE PROJECT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'technology' => 'required',
        'github_link' => 'nullable|url',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('projects', 'public');
    }

    Project::create([
        'title' => $request->title,
        'description' => $request->description,
        'technology' => $request->technology,
        'github_link' => $request->github_link,
        'image' => $imagePath,
    ]);

    return redirect('/admin/projects');
}

    /*
    |--------------------------------------------------------------------------
    | EDIT PROJECT
    |--------------------------------------------------------------------------
    */

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROJECT
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Project $project)
    {
        $request->validate([

            'title' => 'required|max:255',
            'description' => 'required',
            'technology' => 'required',
            'github_link' => 'nullable|url',

        ]);

        $project->update([

            'title' => $request->title,
            'description' => $request->description,
            'technology' => $request->technology,
            'github_link' => $request->github_link,

        ]);

        return redirect('/admin/projects');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PROJECT
    |--------------------------------------------------------------------------
    */

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect('/admin/projects');
    }
}