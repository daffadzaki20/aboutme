@extends('layouts.app')

@section('title', 'Learning')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <!-- Heading -->
        <h1 id="heading" class="text-5xl font-bold text-cyan-400 mb-12 opacity-0 translate-y-6">
            Learning Journey
        </h1>

        <!-- Timeline -->
        <div id="learningList" class="space-y-6">

            <!-- ITEM 1 -->
            <div class="learning-card bg-slate-900 border border-slate-800 rounded-2xl p-6 opacity-0 translate-y-10 transition-all duration-700 hover:-translate-y-2 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/10">

                <h2 class="text-2xl font-bold">
                    Laravel Development
                </h2>

                <p class="mt-4 text-slate-400">
                    Learning CRUD, authentication, and modern web development.
                </p>

            </div>

            <!-- ITEM 2 -->
            <div class="learning-card bg-slate-900 border border-slate-800 rounded-2xl p-6 opacity-0 translate-y-10 transition-all duration-700 hover:-translate-y-2 hover:border-cyan-400 hover:shadow-lg hover:shadow-cyan-500/10">

                <h2 class="text-2xl font-bold">
                    Networking & MikroTik
                </h2>

                <p class="mt-4 text-slate-400">
                    Learning bridge, routing, DHCP, and network configuration.
                </p>

            </div>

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
    const items = document.querySelectorAll(".learning-card");

    items.forEach((item, i) => {

        setTimeout(() => {
            item.classList.add("opacity-100");
            item.classList.remove("opacity-0", "translate-y-10");
        }, 300 + i * 200);

    });

});
</script>

@endsection