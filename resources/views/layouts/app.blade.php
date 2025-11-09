<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyTaskFinance')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-white shadow-md p-5 hidden md:block">
            <h1 class="text-2xl font-bold text-blue-600 mb-6">MyTaskFinance</h1>
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-blue-50 {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600' : '' }}">Dashboard</a>
                <a href="{{ route('tasks.index') }}" class="block px-3 py-2 rounded hover:bg-blue-50 {{ request()->routeIs('tasks.*') ? 'bg-blue-100 text-blue-600' : '' }}">Tasks</a>
                <a href="{{ route('finances.index') }}" class="block px-3 py-2 rounded hover:bg-blue-50 {{ request()->routeIs('finances.*') ? 'bg-blue-100 text-blue-600' : '' }}">Finances</a>
            </nav>
        </aside>

        <!-- MAIN -->
        <main class="flex-1 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold">@yield('page_title')</h2>
                <div>
                    <form action="/logout" method="POST">
                        @csrf
                        <button class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600">Logout</button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
