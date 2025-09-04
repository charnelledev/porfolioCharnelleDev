<x-app-layout>
    <section class="max-w-5xl mx-auto py-20 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">Témoignages</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10">Ce que disent mes clients</p>

        <x-sections.testimonials :testimonials="$testimonials" />
    </section>
</x-app-layout>
