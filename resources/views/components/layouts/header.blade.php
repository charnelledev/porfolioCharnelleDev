<header class="fixed top-0 left-0 w-full bg-white dark:bg-black shadow transition-colors duration-500 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="font-bold text-xl text-indigo-600">Charnelle Dev</a>

        <!-- Navigation -->
        <nav class="space-x-4 hidden md:flex">
            <a href="{{ route('home') }}" class="text-black dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-300">Accueil</a>
            <a href="{{ route('about') }}" class="text-black dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-300">À propos</a>
            <a href="{{ route('services') }}" class="text-black dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-300">Services</a>
            <a href="{{ route('projects') }}" class="text-black dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-300">Projets</a>
            <a href="{{ route('testimonials') }}" class="text-black dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-300">Témoignages</a>
            <a href="{{ route('contact') }}" class="text-black dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-300">Contact</a>
        </nav>

        <!-- Dark Mode Toggle -->
        <button id="dark-toggle" class="ml-4 p-2 bg-gray-200 dark:bg-gray-700 text-black dark:text-white rounded transition-colors duration-300">🌙</button>

        <!-- Mobile Menu -->
        <div class="md:hidden">
            <x-layouts.mobile-menu />
        </div>
    </div>
</header>

<!-- Main content -->
<main class="pt-24">
    {{ $slot }}
</main>
