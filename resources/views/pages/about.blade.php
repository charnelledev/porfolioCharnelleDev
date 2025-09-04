<x-app-layout>
    @php $title = "À propos"; @endphp

    <section class="max-w-5xl mx-auto py-20 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">À propos de moi</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-4">Je suis Charnelle, développeuse passionnée et designer UI/UX, spécialisée dans la création de sites et applications performants et modernes.</p>
        <p class="text-gray-600 dark:text-gray-300">Avec plusieurs projets réalisés pour des clients locaux et internationaux, je combine créativité, performance et ergonomie.</p>
    </section>

    <section class="max-w-6xl mx-auto py-16 grid md:grid-cols-3 gap-6">
        @foreach(['Laravel','Tailwind CSS','Vue.js','Figma','Alpine.js'] as $tech)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center hover:shadow-lg transition">
                <p class="font-semibold text-lg">{{ $tech }}</p>
            </div>
        @endforeach
    </section>
</x-app-layout>
