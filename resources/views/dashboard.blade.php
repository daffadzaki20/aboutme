@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-10">

    <div>
        <h2 class="text-4xl font-bold">
            Welcome Back 👋
        </h2>

        <p class="text-gray-400 mt-2">
            {{ session('user_name') }}
        </p>
    </div>

    <div class="bg-gray-900 border border-gray-800 px-5 py-3 rounded-xl">
        Admin Dashboard
    </div>

</div>

<!-- Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Card -->
    <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl">
        <p class="text-gray-400 mb-2">
            Total Projects
        </p>

        <h1 class="text-4xl font-bold text-cyan-400">
            {{ $totalProjects }}
        </h1>
    </div>

    <!-- Card -->
    <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl">
        <p class="text-gray-400 mb-2">
            Skills
        </p>

        <h1 class="text-4xl font-bold text-green-400">
            {{ $totalSkills }}
        </h1>
    </div>

    <!-- Card -->
    <div class="bg-gray-900 border border-gray-800 p-6 rounded-2xl">
        <p class="text-gray-400 mb-2">
            Status
        </p>

        <h1 class="text-2xl font-bold text-yellow-400">
            Active
        </h1>
    </div>

</div>

<!-- Recent Activity -->
<div class="mt-10 bg-gray-900 border border-gray-800 p-6 rounded-2xl">

    <h2 class="text-2xl font-bold mb-6">
        Recent Activity
    </h2>

    <div class="space-y-4">

        <div class="bg-gray-800 p-4 rounded-xl">
            Added new portfolio project
        </div>

        <div class="bg-gray-800 p-4 rounded-xl">
            Updated landing page design
        </div>

        <div class="bg-gray-800 p-4 rounded-xl">
            Login system configured
        </div>

    </div>

</div>

@endsection