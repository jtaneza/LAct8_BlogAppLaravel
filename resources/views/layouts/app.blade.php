<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel Blog') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite (Breeze Assets) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gradient-to-br from-indigo-100 via-white to-blue-100 min-h-screen">
    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-indigo-700 text-white flex flex-col justify-between shadow-xl">
            <div>
                <div class="p-6 text-2xl font-bold tracking-wide">
                    <a href="{{ url('/') }}" class="hover:text-indigo-200">
                        ✨ {{ config('app.name', 'Laravel') }}
                    </a>
                </div>

                <nav class="space-y-2 px-4">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-indigo-600 {{ request()->routeIs('dashboard') ? 'bg-indigo-600' : '' }}">🏠 Dashboard</a>
                    <a href="{{ route('blogs.index') }}" class="block px-4 py-2 rounded-lg hover:bg-indigo-600 {{ request()->routeIs('blogs.index') ? 'bg-indigo-600' : '' }}">📝 My Blogs</a>
                    <a href="{{ route('blogs.create') }}" class="block px-4 py-2 rounded-lg hover:bg-indigo-600 {{ request()->routeIs('blogs.create') ? 'bg-indigo-600' : '' }}">➕ Create Blog</a>
                </nav>
            </div>

            <div class="p-4 border-t border-indigo-600 text-sm text-indigo-200">
                Logged in as <strong>{{ Auth::user()->name ?? 'Guest' }}</strong>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col">

            {{-- Top Navbar --}}
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                    <h1 class="text-xl font-semibold text-gray-800">
                        {{ $header ?? 'Dashboard' }}
                    </h1>

                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-indigo-600 hover:text-indigo-800 font-medium">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                            Login
                        </a>
                    @endauth
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-6 bg-gray-50">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
