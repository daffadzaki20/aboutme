@extends('layouts.app')

@section('title', 'Skills')

@section('content')

<section class="pt-20 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <!-- Heading -->
        <div id="heading" class="mb-14 text-center opacity-0 translate-y-6">

            <h1 class="text-5xl font-bold text-cyan-400">
                My Skills
            </h1>

            <p class="mt-4 text-slate-400 text-lg">
                Technologies and tools that I use for development.
            </p>

        </div>

        <!-- Skills Grid -->
        <div id="skillsGrid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($skills as $skill)

                <div class="skill-card bg-slate-900 border border-slate-800 rounded-2xl p-8 transition-all duration-500 hover:-translate-y-3 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/10 opacity-0 translate-y-10">

                    <h2 class="text-3xl font-bold text-white mb-5">
                        {{ $skill->name }}
                    </h2>

                    <span class="inline-block bg-cyan-500/10 text-cyan-400 text-sm px-4 py-2 rounded-xl border border-cyan-500/20">
                        {{ $skill->level }}
                    </span>

                </div>

            @empty

                <div id="emptyState" class="col-span-3 text-center py-20 opacity-0 translate-y-6">

                    <h2 class="text-2xl font-bold text-slate-400">
                        No Skills Yet
                    </h2>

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
    const cards = document.querySelectorAll(".skill-card");

    cards.forEach((card, i) => {

        setTimeout(() => {
            card.classList.add("transition-all", "duration-700", "ease-out");
            card.classList.remove("opacity-0", "translate-y-10");
        }, 300 + i * 120);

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