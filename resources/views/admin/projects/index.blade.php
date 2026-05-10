@extends('layouts.admin')

@section('title', 'Admin Projects')

@section('content')

<section class="pb-20">

    <div class="max-w-6xl mx-auto">

        <!-- Heading -->
        <div class="mb-12 flex items-center justify-between">

            <div>

                <h1 class="text-5xl font-bold text-cyan-400">
                    Admin Projects
                </h1>

                <p class="mt-4 text-slate-400 text-lg">
                    Manage your portfolio projects here.
                </p>

            </div>

            <!-- Add Project -->
            <a href="/admin/projects/create"
               class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-xl font-semibold transition">

                + Add Project

            </a>

        </div>

        <!-- Projects Grid -->
        <div class="grid md:grid-cols-2 gap-8">

            @forelse($projects as $project)

                <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden hover:border-cyan-400 transition">

                    <!-- Image -->
                    <div class="h-52 bg-gray-800 overflow-hidden">

                        @if($project->image)

                            <img src="{{ asset('storage/' . $project->image) }}"
                                 alt="{{ $project->title }}"
                                 class="w-full h-full object-cover">

                        @else

                            <div class="w-full h-full flex items-center justify-center text-gray-500">

                                No Image

                            </div>

                        @endif

                    </div>

                    <!-- Content -->
                    <div class="p-6">

                        <!-- Title -->
                        <h2 class="text-2xl font-bold">
                            {{ $project->title }}
                        </h2>

                        <!-- Description -->
                        <p class="mt-4 text-gray-400 leading-relaxed">
                            {{ $project->description }}
                        </p>

                        <!-- Technology -->
                        <div class="mt-5">

                            <span class="bg-cyan-500/10 text-cyan-400 px-4 py-2 rounded-xl text-sm border border-cyan-500/20">

                                {{ $project->technology }}

                            </span>

                        </div>

                        <!-- Buttons -->
                        <div class="mt-6 flex gap-4">

                            <!-- Edit -->
                            <a href="/admin/projects/{{ $project->id }}/edit"
                               class="border border-gray-700 hover:border-cyan-400 px-5 py-2 rounded-xl transition">

                                Edit

                            </a>

                            <!-- Delete -->
                            <form action="/admin/projects/{{ $project->id }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-xl transition">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-2 text-center py-20">

                    <h2 class="text-2xl font-bold text-gray-400">
                        No Projects Yet
                    </h2>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection