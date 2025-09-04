<x-app-layout>
    @php $title = "Témoignages"; @endphp

    <section class="max-w-5xl mx-auto py-20 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">Témoignages</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10">Ce que disent mes clients</p>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 hover:shadow-lg transition">
                    <p class="text-gray-600 dark:text-gray-300 mb-4">"{{ $t['text'] }}"</p>
                    <p class="font-semibold">{{ $t['author'] }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $t['role'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
