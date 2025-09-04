<x-app-layout>
    @php $title = "Projets"; @endphp

    <section class="max-w-7xl mx-auto py-20 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">Mes projets</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10">Découvrez mes projets récents avec liens Demo et GitHub.</p>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 hover:shadow-lg transition">
                    <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="rounded-md mb-4 w-full h-40 object-cover">
                    <h3 class="font-semibold text-lg">{{ $project['title'] }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 my-2">{{ $project['desc'] }}</p>
                    <div class="flex justify-between items-center mt-2">
                        <div class="text-sm text-gray-500 dark:text-gray-400">Stack: {{ $project['stack'] }}</div>
                        <div class="flex gap-2">
                            <a href="{{ $project['demo'] }}" class="text-indigo-600 hover:underline text-sm">Demo</a>
                            <a href="{{ $project['github'] }}" class="text-gray-500 dark:text-gray-300 text-sm">GitHub</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
