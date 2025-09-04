<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($testimonials as $t)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 hover:shadow-lg transition">
            <p class="text-gray-600 dark:text-gray-300 mb-4">"{{ $t['text'] }}"</p>
            <p class="font-semibold">{{ $t['author'] }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $t['role'] }}</p>
        </div>
    @endforeach
</div>
