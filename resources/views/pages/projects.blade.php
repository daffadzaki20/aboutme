@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<section class="pt-20 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <!-- Heading -->
        <div class="mb-12 flex items-center justify-between">

            <div>

                <h1 class="text-5xl font-bold text-cyan-400">
                    My Projects
                </h1>

                <p class="mt-4 text-slate-400 text-lg">
                    Some projects that I have built and learned from.
                </p>

            </div>

            <!-- Add Project Button -->
            <a href="/projects/create"
                class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-xl font-semibold transition">

                + Add Project

            </a>

        </div>

        <!-- Project Grid -->
        <div class="grid md:grid-cols-2 gap-8">

            @forelse($projects as $project)

                <!-- Project Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden hover:-translate-y-2 hover:border-cyan-400 transition duration-300">

                    
                                        <!-- Project Image -->
                    <div class="h-52 bg-slate-800 overflow-hidden">

                        @if($project->image)

                            <img src="{{ asset('storage/' . $project->image) }}"
                                alt="{{ $project->title }}"
                                class="w-full h-full object-cover">

                        @else

                            <div class="w-full h-full flex items-center justify-center">

                                <span class="text-slate-500">
                                    No Image
                                </span>

                            </div>

                        @endif

                    </div>

                    <!-- Project Content -->
                    <div class="p-6">

                        <!-- Title -->
                        <h2 class="text-2xl font-bold">
                            {{ $project->title }}
                        </h2>

                        <!-- Description -->
                        <p class="mt-4 text-slate-400 leading-relaxed">
                            {{ $project->description }}
                        </p>

                        <!-- Technology -->
                        <div class="mt-5">

                            <span class="inline-block bg-cyan-500/10 text-cyan-400 text-sm px-4 py-2 rounded-xl border border-cyan-500/20">

                                {{ $project->technology }}

                            </span>

                        </div>

                        <!-- Buttons -->
                        <div class="mt-6 flex flex-wrap gap-4">

                            @if($project->github_link)

                                <a href="{{ $project->github_link }}"
                                    target="_blank"
                                    class="bg-cyan-500 hover:bg-cyan-600 px-5 py-2 rounded-xl transition font-medium">

                                    GitHub

                                </a>

                            @endif

                            <!-- Edit -->
                            <a href="/projects/{{ $project->id }}/edit"
                                class="border border-slate-700 hover:border-cyan-400 px-5 py-2 rounded-xl transition">

                                Edit

                            </a>

                            <!-- Delete -->
                            <form action="/projects/{{ $project->id }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-xl transition font-medium">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <!-- Empty State -->
                <div class="col-span-2 text-center py-20">

                    <h2 class="text-2xl font-bold text-slate-300">
                        No Projects Yet
                    </h2>

                    <p class="mt-4 text-slate-500">
                        Add your first project in the database.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection