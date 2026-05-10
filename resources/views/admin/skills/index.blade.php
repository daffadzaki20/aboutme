@extends('layouts.admin')

@section('title', 'Admin Skills')

@section('content')

<section class="pb-20">

    <div class="max-w-6xl mx-auto">

        <!-- Heading -->
        <div class="mb-12 flex items-center justify-between">

            <div>

                <h1 class="text-5xl font-bold text-cyan-400">
                    Admin Skills
                </h1>

                <p class="mt-4 text-slate-400 text-lg">
                    Manage your portfolio skills here.
                </p>

            </div>

            <!-- Add Skill -->
            <a href="/admin/skills/create"
               class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-xl font-semibold transition">

                + Add Skill

            </a>

        </div>

        <!-- Skills Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($skills as $skill)

                <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 hover:border-cyan-400 transition">

                    <!-- Skill Name -->
                    <h2 class="text-2xl font-bold mb-3">
                        {{ $skill->name }}
                    </h2>

                    <!-- Level -->
                    <div class="mb-6">

                        <span class="bg-cyan-500/10 text-cyan-400 px-4 py-2 rounded-xl text-sm border border-cyan-500/20">

                            {{ $skill->level }}

                        </span>

                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4">

                        <!-- Edit -->
                        <a href="/admin/skills/{{ $skill->id }}/edit"
                           class="border border-gray-700 hover:border-cyan-400 px-5 py-2 rounded-xl transition">

                            Edit

                        </a>

                        <!-- Delete -->
                        <form action="/admin/skills/{{ $skill->id }}"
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

            @empty

                <div class="col-span-3 text-center py-20">

                    <h2 class="text-2xl font-bold text-gray-400">
                        No Skills Yet
                    </h2>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection