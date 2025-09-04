<x-app-layout>
    @php $title = "Services"; @endphp

    <section class="max-w-7xl mx-auto py-20 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">Mes services</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10">Je propose des solutions complètes pour vos projets web et mobile.</p>
        
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['title'=>'Développement Web','desc'=>'Sites web performants et responsives, avec backend sur mesure.'],
                ['title'=>'UI/UX Design','desc'=>'Design moderne et ergonomique pour vos applications.'],
                ['title'=>'Applications SaaS','desc'=>'Développement de plateformes complètes et sécurisées.'],
                ['title'=>'E-commerce','desc'=>'Boutiques en ligne avec paiement intégré et optimisation SEO.'],
                ['title'=>'Maintenance & Support','desc'=>'Suivi, mise à jour et assistance technique.'],
                ['title'=>'Consulting','desc'=>'Accompagnement stratégique pour vos projets digitaux.'],
            ] as $service)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold mb-2">{{ $service['title'] }}</h3>
                    <p class="text-gray-500 dark:text-gray-400">{{ $service['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
