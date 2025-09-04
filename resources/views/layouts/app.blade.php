{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html> --}}


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Portfolio') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">

    <!-- HEADER -->
    <header class="flex justify-between items-center px-6 py-4 shadow-md bg-gray-100 dark:bg-gray-800">
        <!-- LOGO -->
        <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
            Charnelle.Dev
        </div>

        <!-- NAVIGATION -->
        <nav class="hidden md:flex space-x-6 font-medium">
            <a href="{{ url('/') }}" class="hover:text-indigo-500">Accueil</a>
            <a href="{{ url('/about') }}" class="hover:text-indigo-500">À propos</a>
            <a href="{{ url('/services') }}" class="hover:text-indigo-500">Services</a>
            <a href="{{ url('/projects') }}" class="hover:text-indigo-500">Projets</a>
            <a href="{{ url('/testimonials') }}" class="hover:text-indigo-500">Témoignages</a>
            <a href="{{ url('/contact') }}" class="hover:text-indigo-500">Contact</a>
        </nav>

        <!-- DARK MODE TOGGLE -->
        <button id="theme-toggle" class="p-2 rounded-md bg-gray-200 dark:bg-gray-700">
            🌙 / ☀️
        </button>
    </header>

    <!-- MAIN CONTENT -->
    <main class="min-h-screen p-6">
        {{ $slot }}
    </main>

    <!-- FOOTER -->
    <footer class="p-6 text-center bg-gray-100 dark:bg-gray-800">
        <p class="text-sm">© {{ date('Y') }} Charnelle Dev. Tous droits réservés.</p>
        <div class="flex justify-center space-x-4 mt-2">
            <a href="#" class="hover:text-indigo-500">LinkedIn</a>
            <a href="#" class="hover:text-indigo-500">GitHub</a>
            <a href="#" class="hover:text-indigo-500">Twitter</a>
        </div>
    </footer>

    <!-- SCRIPT DARK MODE -->
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark') {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }

        themeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>
