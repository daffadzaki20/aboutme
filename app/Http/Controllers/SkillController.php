<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PUBLIC
    |--------------------------------------------------------------------------
    */

    public function publicSkills()
    {
        $skills = Skill::latest()->get();

        return view('pages.skills', compact('skills'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $skills = Skill::latest()->get();

        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required',
            'level' => 'required',

        ]);

        Skill::create($request->all());

        return redirect('/admin/skills');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([

            'name' => 'required',
            'level' => 'required',

        ]);

        $skill->update($request->all());

        return redirect('/admin/skills');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return redirect('/admin/skills');
    }
}