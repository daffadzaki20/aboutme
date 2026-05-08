@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="min-h-screen flex items-center relative overflow-hidden">

    <!-- Background Glow -->
    <div class="absolute top-0 left-0 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl"></div>

    <div class="absolute bottom-0 right-0 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

        <!-- LEFT CONTENT -->
        <div>

            <!-- Intro -->
            <p class="text-cyan-400 font-semibold mb-3">
                Hello, I'm
            </p>

            <!-- Name -->
            <h1 class="text-5xl md:text-7xl font-bold leading-tight">
                Muhammad Daffa <br>
                Dzaki Pratama
            </h1>

            <!-- Description -->
            <p class="mt-6 text-slate-400 text-lg leading-relaxed">
                Informatics Engineering Student who passionate about
                Web Development, Database Systems, and Intelligent Systems.
            </p>

            <!-- Buttons -->
            <div class="mt-8 flex gap-4">

                <a href="/projects"
                    class="bg-cyan-500 hover:bg-cyan-600 transition px-6 py-3 rounded-xl font-semibold">

                    View Projects

                </a>

                <a href="/contact"
                    class="border border-slate-700 hover:border-cyan-400 px-6 py-3 rounded-xl transition">

                    Contact Me

                </a>

            </div>

            <!-- Social Media -->
            <div class="mt-10 flex items-center gap-4">

                <a href="https://github.com/daffadzaki20"
                    class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">

                    GH

                </a>

                <a href="#"
                    class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">

                    TT

                </a>

                <a href="#"
                    class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">

                    YT

                </a>

                <a href="#"
                    class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center hover:border-cyan-400 hover:-translate-y-1 transition">IG<i data-lucide="instagram"></i>
                </a>

            </div>

            <!-- Stats -->
            <div class="mt-12 grid grid-cols-3 gap-4">

                <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 text-center backdrop-blur">

                    <h2 class="text-2xl font-bold text-cyan-400">
                        3.81
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        GPA
                    </p>

                </div>

                <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 text-center backdrop-blur">

                    <h2 class="text-2xl font-bold text-cyan-400">
                        10+
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Projects
                    </p>

                </div>

                <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 text-center backdrop-blur">

                    <h2 class="text-2xl font-bold text-cyan-400">
                        6th
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Semester
                    </p>

                </div>

            </div>

        </div>

        <!-- RIGHT CONTENT -->
        <div class="flex justify-center">

            <div class="w-80 h-80 rounded-full bg-linear-to-br from-cyan-500 to-blue-700 p-1">

                <div class="w-full h-full rounded-full bg-slate-900 overflow-hidden">

                    <img
                        src="https://ui-avatars.com/api/?name=Dzaki&background=06b6d4&color=fff&size=300"
                        alt="Profile"
                        class="w-full h-full object-cover">

                </div>

            </div>

        </div>

    </div>

</section>

@endsection