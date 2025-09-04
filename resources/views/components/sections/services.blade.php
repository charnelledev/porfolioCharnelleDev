<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($services as $service)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-semibold mb-2">{{ $service['title'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400">{{ $service['desc'] }}</p>
        </div>
    @endforeach
</div>
