<div class="max-w-6xl mx-auto py-16 grid md:grid-cols-3 gap-6">
    @foreach($skills as $skill)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center hover:shadow-lg transition">
            <p class="font-semibold text-lg">{{ $skill }}</p>
        </div>
    @endforeach
</div>
