@extends('layouts.admin')

@section('title', 'Add Project')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-10">

        <h1 class="text-5xl font-bold text-cyan-400">
            Add New Project
        </h1>

        <p class="text-gray-400 mt-3 text-lg">
            Create and publish a new portfolio project.
        </p>

    </div>

    <!-- Form -->
    <form action="/admin/projects"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 bg-gray-900 border border-gray-800 p-8 rounded-3xl">

        @csrf

        <!-- Title -->
        <div>

            <label class="block mb-3 text-gray-400">
                Project Title
            </label>

            <input type="text"
                   name="title"
                   class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-cyan-400">

        </div>

        <!-- Description -->
        <div>

            <label class="block mb-3 text-gray-400">
                Description
            </label>

            <textarea name="description"
                      rows="5"
                      class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-cyan-400"></textarea>

        </div>

        <!-- Technology -->
        <div>

            <label class="block mb-3 text-gray-400">
                Technology
            </label>

            <input type="text"
                   name="technology"
                   class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-cyan-400">

        </div>

        <!-- Github -->
        <div>

            <label class="block mb-3 text-gray-400">
                Github Link
            </label>

            <input type="text"
                   name="github_link"
                   class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4 focus:outline-none focus:border-cyan-400">

        </div>

        <!-- Image -->
        <div>

            <label class="block mb-3 text-gray-400">
                Project Image
            </label>

            <input type="file"
                   name="image"
                   class="w-full bg-gray-950 border border-gray-700 rounded-2xl px-5 py-4">

        </div>

        <!-- Button -->
        <button
            type="submit"
            class="bg-cyan-500 hover:bg-cyan-600 px-8 py-4 rounded-2xl font-semibold transition">

            Save Project

        </button>

    </form>

</div>

@endsection