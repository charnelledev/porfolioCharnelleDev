<x-app-layout>
    <section data-aos="fade-up" class="max-w-7xl mx-auto py-20 text-center">

        <h1 class="text-3xl md:text-4xl font-bold mb-6">Mes projets</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10">Découvrez mes projets récents avec liens Demo et GitHub.</p>

        <x-sections.projects :projects="$projects" />
    </section>
</x-app-layout>
