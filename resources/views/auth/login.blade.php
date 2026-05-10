<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-950 flex items-center justify-center min-h-screen">

    <form action="/login" method="POST"
          class="bg-gray-900 p-8 rounded-2xl w-full max-w-md border border-gray-800">

        @csrf

        <h1 class="text-white text-3xl font-bold mb-6 text-center">
            Login
        </h1>

        @if(session('error'))
            <div class="bg-red-500 text-white p-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        <input type="email"
               name="email"
               placeholder="Email"
               class="w-full mb-4 p-3 rounded-lg bg-gray-800 text-white">

        <input type="password"
               name="password"
               placeholder="Password"
               class="w-full mb-6 p-3 rounded-lg bg-gray-800 text-white">

        <button class="w-full bg-cyan-500 hover:bg-cyan-600 text-white p-3 rounded-lg transition">
            Login
        </button>

    </form>

</body>
</html>