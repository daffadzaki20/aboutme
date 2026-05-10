<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-gray-950 text-white min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6">

        <h1 class="text-3xl font-bold text-cyan-400 mb-10">
            DzakiPanel
        </h1>

        <nav class="space-y-4">

            <a href="/dashboard"
               class="block hover:bg-gray-800 px-4 py-3 rounded-xl transition">
                Dashboard
            </a>

            <a href="/admin/projects"
               class="block hover:bg-gray-800 px-4 py-3 rounded-xl transition">
                Projects
            </a>

            <a href="/admin/skills"
                class="block hover:bg-gray-800 px-4 py-3 rounded-xl transition">
                    Skills
            </a>

            <a href="/admin/projects/create"
               class="block hover:bg-gray-800 px-4 py-3 rounded-xl transition">
                Add Project
            </a>

            <a href="/admin/skills/create"
                class="block hover:bg-gray-800 px-4 py-3 rounded-xl transition">
                    Add Skill
            </a>

            <a href="/"
               class="block hover:bg-gray-800 px-4 py-3 rounded-xl transition">
                Portfolio
            </a>

        </nav>

        <!-- Logout -->
        <form action="/logout" method="POST" class="mt-10">
            @csrf

            <button
                class="w-full bg-red-500 hover:bg-red-600 p-3 rounded-xl font-semibold transition">
                Logout
            </button>
        </form>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">

        @yield('content')

    </main>

</body>
</html>