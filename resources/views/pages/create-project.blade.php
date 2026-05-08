@extends('layouts.app')

@section('title', 'Create Project')

@section('content')

<section class="pt-20 pb-20">

    <div class="max-w-3xl mx-auto px-6">

        <h1 class="text-4xl font-bold text-cyan-400 mb-10">
            Create Project
        </h1>

        <form action="/projects/store"
            method="POST"
            enctype="multipart/form-data"
            class="bg-slate-900 border border-slate-800 rounded-2xl p-8 space-y-6">

            @csrf

            <!-- Title -->
            <div>

                <label class="block mb-2 text-slate-300">
                    Project Title
                </label>

                <input type="text"
                    name="title"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-cyan-400">

            </div>

            <!-- Description -->
            <div>

                <label class="block mb-2 text-slate-300">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-cyan-400"></textarea>

            </div>

            <!-- Technology -->
            <div>

                <label class="block mb-2 text-slate-300">
                    Technology
                </label>

                <input type="text"
                    name="technology"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-cyan-400">

            </div>

            <!-- Github -->
            <div>

                <label class="block mb-2 text-slate-300">
                    Github Link
                </label>

                <input type="text"
                    name="github_link"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 focus:outline-none focus:border-cyan-400">

            </div>
            <!-- Image -->
            <div>

                <label class="block mb-2 text-slate-300">
                    Project Image
                </label>

                <input
                    type="file"
                    name="image"
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3">

                @error('image')

                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>
            <!-- Button -->
            <button
                type="submit"
                class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-xl font-semibold transition">

                Save Project

            </button>

        </form>

    </div>

</section>

@endsection