@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-4xl mx-auto px-6">

        <!-- Heading -->
        <h1 id="heading" class="text-5xl font-bold text-cyan-400 mb-12 opacity-0 translate-y-6">
            Contact Me
        </h1>

        <!-- Contact Card -->
        <div id="contactCard" class="bg-slate-900 border border-slate-800 rounded-2xl p-8 space-y-6 opacity-0 translate-y-10 transition-all duration-700">

            <!-- EMAIL -->
            <a href="mailto:dzaki@example.com"
                class="block p-4 rounded-xl border border-slate-800 hover:border-cyan-400 hover:bg-slate-800/40 transition-all duration-300">

                <h3 class="text-slate-400">Email</h3>
                <p class="text-lg font-medium">dzaki@example.com</p>

            </a>

            <!-- GITHUB -->
            <a href="https://github.com/daffadzaki20"
                target="_blank"
                class="block p-4 rounded-xl border border-slate-800 hover:border-cyan-400 hover:bg-slate-800/40 transition-all duration-300">

                <h3 class="text-slate-400">GitHub</h3>
                <p class="text-lg font-medium">github.com/daffadzaki20</p>

            </a>

            <!-- YOUTUBE -->
            <a href="https://youtube.com/@dzakii20"
                target="_blank"
                class="block p-4 rounded-xl border border-slate-800 hover:border-cyan-400 hover:bg-slate-800/40 transition-all duration-300">

                <h3 class="text-slate-400">YouTube</h3>
                <p class="text-lg font-medium">dzakii20</p>

            </a>

        </div>

    </div>

</section>

<!-- JS ANIMATION -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    /* ======================
       1. HEADING
    ======================= */
    const heading = document.getElementById("heading");

    setTimeout(() => {
        heading.classList.add("transition-all", "duration-700", "ease-out");
        heading.classList.remove("opacity-0", "translate-y-6");
    }, 200);


    /* ======================
       2. CONTACT CARD
    ======================= */
    const card = document.getElementById("contactCard");

    setTimeout(() => {
        card.classList.add("transition-all", "duration-700", "ease-out");
        card.classList.remove("opacity-0", "translate-y-10");
    }, 400);

});
</script>

@endsection