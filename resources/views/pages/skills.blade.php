@extends('layouts.app')

@section('title', 'Skills')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <h1 class="text-5xl font-bold text-cyan-400 mb-12">
            My Skills
        </h1>

        <div class="grid md:grid-cols-3 gap-6">

            @php
                $skills = [
                    'Laravel',
                    'PHP',
                    'TailwindCSS',
                    'MySQL',
                    'DynamoDB',
                    'Python',
                    'Git & GitHub',
                    'Docker',
                    'MikroTik'
                ];
            @endphp

            @foreach($skills as $skill)

                <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl hover:border-cyan-400 hover:-translate-y-2 transition duration-300">

                    <h3 class="text-xl font-semibold">
                        {{ $skill }}
                    </h3>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection