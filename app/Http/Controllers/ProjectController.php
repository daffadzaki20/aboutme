<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;



class ProjectController extends Controller
{

    public function index()
    {
        $projects = Project::latest()->get();

        return view('pages.projects', compact('projects'));
    }

        public function create()
    {
        return view('pages.create-project');
    }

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

    return redirect('/projects');
}

public function edit(Project $project)
{
    return view('pages.edit-project', compact('project'));
}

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

    return redirect('/projects');
}

public function destroy(Project $project)
{
    $project->delete();

    return redirect('/projects');
}

}
