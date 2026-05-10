@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<section class="pt-20 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <!-- Heading -->
        <div id="heading" class="mb-12 flex items-center justify-between opacity-0 translate-y-6">

            <div>

                <h1 class="text-5xl font-bold text-cyan-400">
                    My Projects
                </h1>

                <p class="mt-4 text-slate-400 text-lg">
                    Some projects that I have built and learned from.
                </p>

            </div>

        </div>

        <!-- Project Grid -->
        <div id="projectGrid" class="grid md:grid-cols-2 gap-8">

            @forelse($projects as $project)

                <!-- Project Card -->
                <div class="project-card bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden transition-all duration-700 hover:-translate-y-3 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/10 opacity-0 translate-y-10">

                    <!-- Image -->
                    <div class="h-52 bg-slate-800 overflow-hidden">

                        @if($project->image)

                            <img src="{{ asset('storage/' . $project->image) }}"
                                alt="{{ $project->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">

                        @else

                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-slate-500">No Image</span>
                            </div>

                        @endif

                    </div>

                    <!-- Content -->
                    <div class="p-6">

                        <h2 class="text-2xl font-bold">
                            {{ $project->title }}
                        </h2>

                        <p class="mt-4 text-slate-400 leading-relaxed">
                            {{ $project->description }}
                        </p>

                        <div class="mt-5">

                            <span class="inline-block bg-cyan-500/10 text-cyan-400 text-sm px-4 py-2 rounded-xl border border-cyan-500/20">
                                {{ $project->technology }}
                            </span>

                        </div>

                        <div class="mt-6 flex flex-wrap gap-4">

                            @if($project->github_link)

                                <a href="{{ $project->github_link }}"
                                    target="_blank"
                                    class="bg-cyan-500 hover:bg-cyan-600 px-5 py-2 rounded-xl transition-all duration-300 hover:scale-105">

                                    GitHub

                                </a>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <!-- Empty State -->
                <div id="emptyState" class="col-span-2 text-center py-20 opacity-0 translate-y-6">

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

<!-- JS ANIMATION -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ======================
       1. HEADING ANIMATION
    ======================= */
    const heading = document.getElementById("heading");

    setTimeout(() => {
        heading.classList.add("transition-all", "duration-700", "ease-out");
        heading.classList.remove("opacity-0", "translate-y-6");
    }, 200);


    /* ======================
       2. STAGGER CARDS
    ======================= */
    const cards = document.querySelectorAll(".project-card");

    cards.forEach((card, i) => {

        setTimeout(() => {
            card.classList.add("transition-all", "duration-700", "ease-out");
            card.classList.remove("opacity-0", "translate-y-10");
        }, 300 + i * 150);

    });


    /* ======================
       3. EMPTY STATE
    ======================= */
    const empty = document.getElementById("emptyState");

    if (empty) {
        setTimeout(() => {
            empty.classList.add("transition-all", "duration-700", "ease-out");
            empty.classList.remove("opacity-0", "translate-y-6");
        }, 400);
    }

});
</script>

@endsection