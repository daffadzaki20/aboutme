@extends('layouts.admin')

@section('title', 'Edit Skill')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Header -->
    <div class="mb-10">

        <h1 class="text-5xl font-bold text-cyan-400">
            Edit Skill
        </h1>

        <p class="text-gray-400 mt-3 text-lg">
            Update your portfolio skill.
        </p>

    </div>

    <!-- Form -->
    <form action="/admin/skills/{{ $skill->id }}"
          method="POST"
          class="space-y-6 bg-gray-900 border border-gray-800 p-8 rounded-3xl">

        @csrf
        @method('PUT')

        <!-- Skill Name -->
        <div>

            <label class="block mb-3 text-gray-400">
                Skill Name
            </label>

            <input type="text"
                   name="name"
                   value="{{ $skill->name }}"
                   class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-cyan-400">

        </div>

        <!-- Skill Level -->
        
    <label class="block mb-3 text-gray-400">
        Skill Level
    </label>

    <select name="level"
            class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-cyan-400">

        <option value="Beginner"
            {{ $skill->level == 'Beginner' ? 'selected' : '' }}>
            Beginner
        </option>

        <option value="Intermediate"
            {{ $skill->level == 'Intermediate' ? 'selected' : '' }}>
            Intermediate
        </option>

        <option value="Advanced"
            {{ $skill->level == 'Advanced' ? 'selected' : '' }}>
            Advanced
        </option>

        <option value="Expert"
            {{ $skill->level == 'Expert' ? 'selected' : '' }}>
            Expert
        </option>

    </select>

</div>
        </div>

        <!-- Button -->
        <button
            type="submit"
            class="bg-cyan-500 hover:bg-cyan-600 px-8 py-4 rounded-2xl font-semibold transition">

            Update Skill

        </button>

    </form>

</div>

@endsection