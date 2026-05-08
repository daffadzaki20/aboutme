@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')

<section class="pt-20 pb-20">

    <div class="max-w-3xl mx-auto px-6">

        <h1 class="text-4xl font-bold text-cyan-400 mb-10">
            Edit Project
        </h1>

        <form action="/projects/{{ $project->id }}"
              method="POST"
              class="bg-slate-900 border border-slate-800 rounded-2xl p-8 space-y-6">

            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label class="block mb-2 text-slate-300">Project Title</label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $project->title) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3">
            </div>

            <!-- Description -->
            <div>
                <label class="block mb-2 text-slate-300">Description</label>

                <textarea name="description"
                          rows="5"
                          class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3">{{ old('description', $project->description) }}</textarea>
            </div>

            <!-- Technology -->
            <div>
                <label class="block mb-2 text-slate-300">Technology</label>

                <input type="text"
                       name="technology"
                       value="{{ old('technology', $project->technology) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3">
            </div>

            <!-- Github -->
            <div>
                <label class="block mb-2 text-slate-300">Github Link</label>

                <input type="text"
                       name="github_link"
                       value="{{ old('github_link', $project->github_link) }}"
                       class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3">
            </div>

            <button type="submit"
                    class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-xl font-semibold transition">

                Update Project

            </button>

        </form>

    </div>

</section>

@endsection