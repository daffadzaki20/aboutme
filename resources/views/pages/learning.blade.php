@extends('layouts.app')

@section('title', 'Learning')

@section('content')

<section class="pt-32 pb-20">

    <div class="max-w-6xl mx-auto px-6">

        <h1 class="text-5xl font-bold text-cyan-400 mb-12">
            Learning Journey
        </h1>

        <div class="space-y-6">

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

                <h2 class="text-2xl font-bold">
                    Laravel Development
                </h2>

                <p class="mt-4 text-slate-400">
                    Learning CRUD, authentication, and modern web development.
                </p>

            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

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

@endsection