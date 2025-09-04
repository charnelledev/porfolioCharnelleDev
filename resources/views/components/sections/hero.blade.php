@props(['name', 'role', 'description'])

<section class="bg-lightBg dark:bg-darkBg transition-colors duration-500">
    <div class="max-w-7xl mx-auto px-6 py-20 md:py-28 grid md:grid-cols-2 gap-10 items-center">
        <div class="space-y-6">
            <p class="inline-block px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-300 text-sm font-semibold">
                Disponible pour freelances • Collaboration
            </p>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">
                Bonjour, je suis <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-pink-500 dark:from-indigo-400 dark:to-pink-400">{{ $name }}</span><br>
                {{ $role }}
            </h1>

            <p class="text-lightTextSecondary dark:text-darkTextSecondary max-w-2xl">{{ $description }}</p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary dark:darkPrimary text-white rounded-lg shadow hover:opacity-90 transition-opacity duration-300">Voir mes projets</a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-300">Me contacter</a>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-4">
                <span class="text-sm text-lightTextSecondary dark:text-darkTextSecondary">Tech & outils :</span>
                <img src="/assets/logos/laravel.svg" class="h-6" />
                <img src="/assets/logos/tailwind.svg" class="h-6" />
                <img src="/assets/logos/react.svg" class="h-6" />
                <img src="/assets/logos/figma.svg" class="h-6" />
            </div>
        </div>

        <div class="flex justify-center md:justify-end">
            <div class="relative w-full max-w-md transform transition-transform duration-500 hover:scale-[1.02]">
                <div class="rounded-2xl shadow-2xl overflow-hidden ring-1 ring-black/5 dark:ring-white/5">
                    <img src="/assets/hero-screenshot.png" alt="Aperçu projet" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </div>
</section>
