@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- ================= HERO ================= -->
<section class="min-h-screen flex items-center relative overflow-hidden">

    <div class="absolute top-0 left-0 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- HERO LEFT -->
        <div class="reveal space-y-6 opacity-0 translate-y-10">

            <p class="text-cyan-400 font-semibold tracking-widest">HELLO, I'M</p>

            <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                Muhammad Daffa <br>
                Dzaki Pratama
            </h1>

            <p class="text-slate-400 text-lg">
                Informatics Engineering student who is passionate about Web Development, 
                mobile development, networking and intelligent systems
            </p>

            <!-- CTA -->
            <div class="flex gap-4">
                <a href="/projects" class="bg-cyan-500 px-6 py-3 rounded-xl font-semibold hover:scale-105 transition">
                    View Projects
                </a>

                <a href="/contact" class="border border-slate-700 px-6 py-3 rounded-xl hover:scale-105 transition">
                    Contact Me
                </a>
            </div>

            <!-- SOCIAL MEDIA (FIXED 🔥) -->
            <div class="flex items-center gap-4 pt-4">

                <a href="https://github.com/daffadzaki20"
                    target="_blank"
                    class="social w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">
                    GH
                </a>

                <a href="https://youtube.com/@dzakii20"
                    target="_blank"
                    class="social w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">
                    YT
                </a>

                <a href="https://www.tiktok.com/@huayra_dz"
                    target="_blank"
                    class="social w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">
                    TT
                </a>

                <a href="https://instagram.com"
                    target="_blank"
                    class="social w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">
                    IG
                </a>

            </div>

        </div>

        <!-- HERO RIGHT -->
        <div class="reveal opacity-0 scale-90 flex justify-center">

            <div class="w-80 h-80 md:w-96 md:h-96 rounded-full bg-linear-to-br from-cyan-500 to-blue-700 p-1">

                <div class="w-full h-full rounded-full overflow-hidden bg-white">

                    <img src="{{ asset('images/pp.jpeg') }}"
                        class="w-full h-full object-cover object-center">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= ABOUT ================= -->
<section class="reveal py-20 max-w-6xl mx-auto px-6 opacity-0 translate-y-10">
    <h2 class="text-3xl font-bold text-cyan-400 mb-6">About Me</h2>
    <p class="text-slate-400 text-lg">
        I am a 6th semester Informatics Engineering student passionate about building modern web applications.
    </p>
</section>

<!-- ================= SKILLS ================= -->
<section class="reveal py-10 max-w-6xl mx-auto px-6 opacity-0 translate-y-10">
    <h2 class="text-3xl font-bold text-cyan-400 mb-6">Skills</h2>

    <div class="flex flex-wrap gap-3">
        <span class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl">Laravel</span>
        <span class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl">PHP</span>
        <span class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl">Tailwind</span>
        <span class="px-4 py-2 bg-slate-900 border border-slate-800 rounded-xl">MySQL</span>
    </div>
</section>

<!-- ================= PROJECTS ================= -->
<section class="reveal py-20 max-w-6xl mx-auto px-6 opacity-0 translate-y-10">

    <h2 class="text-3xl font-bold text-cyan-400 mb-10">Featured Projects</h2>

    <div class="grid md:grid-cols-2 gap-6">

        <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-cyan-400 transition">
            Portfolio Website
        </div>

        <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-cyan-400 transition">
            E-Commerce System
        </div>

    </div>

</section>

<!-- ================= JOURNEY ================= -->
<section class="reveal py-20 max-w-6xl mx-auto px-6 opacity-0 translate-y-10">

    <h2 class="text-3xl font-bold text-cyan-400 mb-6">Learning Journey</h2>

    <ul class="space-y-3 text-slate-400">
        <li>🚀 Laravel Development</li>
        <li>🌐 Networking & MikroTik</li>
        <li>💻 UI/UX Design</li>
    </ul>

</section>

<!-- ================= CTA ================= -->
<section class="reveal py-20 text-center opacity-0 translate-y-10">

    <h2 class="text-3xl font-bold text-white">Let’s Work Together</h2>

    <a href="/contact"
        class="mt-6 inline-block bg-cyan-500 px-6 py-3 rounded-xl hover:scale-105 transition">
        Contact Me
    </a>

</section>

<!-- ================= JS GLOBAL SMOOTH REVEAL ================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {

    const elements = document.querySelectorAll(".reveal");

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.add("transition-all", "duration-1000", "ease-out");

                entry.target.classList.remove("opacity-0", "translate-y-10", "scale-90");

            }

        });

    }, {
        threshold: 0.15
    });

    elements.forEach(el => observer.observe(el));

});
</script>

@endsection