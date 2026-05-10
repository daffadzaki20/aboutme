@extends('layouts.app')

@section('title', 'About')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <!-- HERO TITLE -->
        <h1 id="typing" class="text-5xl font-bold mb-6 text-cyan-400"></h1>

        <p class="text-slate-400 text-lg mb-16 opacity-0 translate-y-5 transition-all duration-700" id="subtitle">
            A passionate Informatics Engineering student who loves building modern web applications.
        </p>

        <!-- MAIN GRID -->
        <div id="aboutGrid" class="grid md:grid-cols-2 gap-10 opacity-0 translate-y-10 transition-all duration-1000">

            <!-- LEFT CONTENT -->
            <div class="space-y-6">

                <p class="text-slate-300 leading-relaxed text-lg">
                    I'm a sixth-semester student at Amikom Surakarta, majoring in Informatics Engineering.
                    I focus on full-stack web development including front-end, back-end, database systems, UI/UX, and system design.
                </p>

                <p class="text-slate-400 leading-relaxed">
                    I enjoy turning ideas into real digital products. For me, coding is not just writing logic,
                    but building solutions that can actually be used by people.
                </p>

                <!-- HIGHLIGHTS -->
                <div class="grid grid-cols-2 gap-4 mt-6">

                    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl hover:border-cyan-500 transition">
                        <h3 class="text-cyan-400 font-bold">Frontend</h3>
                        <p class="text-slate-400 text-sm">UI/UX, Tailwind, Bootstrap</p>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl hover:border-cyan-500 transition">
                        <h3 class="text-cyan-400 font-bold">Backend</h3>
                        <p class="text-slate-400 text-sm">Laravel, PHP, API</p>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl hover:border-cyan-500 transition">
                        <h3 class="text-cyan-400 font-bold">Database</h3>
                        <p class="text-slate-400 text-sm">MySQL, Laragon</p>
                    </div>

                    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl hover:border-cyan-500 transition">
                        <h3 class="text-cyan-400 font-bold">Networking</h3>
                        <p class="text-slate-400 text-sm">MikroTik, Routing</p>
                    </div>

                </div>

            </div>

            <!-- RIGHT CARD -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 hover:scale-105 transition duration-300">

                <div class="space-y-5">

                    <div>
                        <h3 class="text-slate-400">Name</h3>
                        <p class="font-semibold">Muhammad Daffa Dzaki Pratama</p>
                    </div>

                    <div>
                        <h3 class="text-slate-400">Study</h3>
                        <p class="font-semibold">Informatics Engineering</p>
                    </div>

                    <div>
                        <h3 class="text-slate-400">Semester</h3>
                        <p class="font-semibold">6th Semester</p>
                    </div>

                    <div>
                        <h3 class="text-slate-400">GPA</h3>
                        <p class="font-semibold text-cyan-400">3.81</p>
                    </div>

                </div>

            </div>

        </div>

        <!-- EXTRA SECTION -->
        <div class="mt-20 grid md:grid-cols-3 gap-6">

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl text-center hover:-translate-y-2 transition">
                <h2 class="text-3xl font-bold text-cyan-400">10+</h2>
                <p class="text-slate-400 mt-2">Projects Completed</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl text-center hover:-translate-y-2 transition">
                <h2 class="text-3xl font-bold text-cyan-400">6+</h2>
                <p class="text-slate-400 mt-2">Technologies Learned</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl text-center hover:-translate-y-2 transition">
                <h2 class="text-3xl font-bold text-cyan-400">2026</h2>
                <p class="text-slate-400 mt-2">Current Journey</p>
            </div>

        </div>

    </div>

</section>

<!-- JAVASCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    /* TYPEWRITER */
    const text = "About Me";
    let i = 0;
    const typingEl = document.getElementById("typing");

    function type() {
        if (i < text.length) {
            typingEl.innerHTML += text.charAt(i);
            i++;
            setTimeout(type, 150);
        }
    }
    type();

    /* SUBTITLE FADE */
    setTimeout(() => {
        document.getElementById("subtitle").classList.remove("opacity-0", "translate-y-5");
    }, 500);

    /* GRID ANIMATION */
    setTimeout(() => {
        document.getElementById("aboutGrid").classList.remove("opacity-0", "translate-y-10");
    }, 800);

});
</script>

@endsection