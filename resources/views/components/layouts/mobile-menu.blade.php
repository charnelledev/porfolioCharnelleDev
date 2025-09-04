<div x-data="{ open: false }" class="relative">
    <button @click="open = !open" class="p-2 bg-gray-200 dark:bg-gray-700 rounded md:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-lightText dark:text-darkText" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-lightCard dark:bg-darkCard rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 transition-all duration-300 z-50">
        <nav class="flex flex-col p-4 space-y-2 text-lightText dark:text-darkText">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Accueil</a>
            <a href="{{ route('about') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">À propos</a>
            <a href="{{ route('services') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Services</a>
            <a href="{{ route('projects') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Projets</a>
            <a href="{{ route('testimonials') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Témoignages</a>
            <a href="{{ route('contact') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Contact</a>
        </nav>
    </div>
</div>
