@extends('layouts.app')

@section('title', 'About')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <h1 class="text-5xl font-bold mb-10 text-cyan-400">
            About Me
        </h1>

        <div class="grid md:grid-cols-2 gap-10">

            <div>
                <p class="text-slate-300 leading-relaxed text-lg">
                    I am a 6th semester Informatics Engineering student
                    at AMIKOM Surakarta who has an interest in
                    Web Development, Database Systems, and Intelligent Systems.
                </p>

                <p class="mt-6 text-slate-400 leading-relaxed">
                    I enjoy building modern web applications and learning
                    new technologies to improve my development skills.
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

                <div class="space-y-4">

                    <div>
                        <h3 class="text-slate-400">Name</h3>
                        <p class="font-semibold">
                            Muhammad Daffa Dzaki Pratama
                        </p>
                    </div>

                    <div>
                        <h3 class="text-slate-400">Study</h3>
                        <p class="font-semibold">
                            Informatics Engineering
                        </p>
                    </div>

                    <div>
                        <h3 class="text-slate-400">Semester</h3>
                        <p class="font-semibold">
                            6th Semester
                        </p>
                    </div>

                    <div>
                        <h3 class="text-slate-400">GPA</h3>
                        <p class="font-semibold text-cyan-400">
                            3.81
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection