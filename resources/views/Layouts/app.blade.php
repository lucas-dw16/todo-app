<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todo App')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen font-sans">

<div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white min-h-screen p-6">
        <h1 class="text-xl font-bold mb-6">TODO APP</h1>
        <nav>
            <a href="{{ route('tasks.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700 mb-2">Vandaag</a>
            <a href="{{ route('tasks.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700 mb-2">Deze week</a>
            <a href="{{ route('tasks.index') }}" class="block py-2 px-3 rounded hover:bg-gray-700 mb-2">Alles</a>
        </nav>
        <div class="mt-6">
            <h2 class="text-sm uppercase mb-2 text-gray-400">Categorieën</h2>
            <ul>
                <li class="mb-1"><a href="#" class="hover:underline">School</a></li>
                <li class="mb-1"><a href="#" class="hover:underline">Werk</a></li>
                <li class="mb-1"><a href="#" class="hover:underline">Side-projecten</a></li>
                <li class="mb-1"><a href="#" class="hover:underline">Privé</a></li>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        @yield('content')
    </main>
</div>

</body>
</html>
