@props([
      
    'projects' => [
        [
            'image' => '/assets/projects/project-1.png',
            'title' => 'Projet 1 — Boutique en ligne',
            'desc' => 'Site e-commerce complet avec paiement, tableau d\'administration et optimisation SEO.',
            'stack' => 'Laravel • Tailwind',
            'demo' => '#',
            'github' => '#'
        ],
        [
            'image' => '/assets/projects/project-2.png',
            'title' => 'Projet 2 — Portfolio d\'agence',
            'desc' => 'Design sur-mesure et intégration responsive pour une agence créative.',
            'stack' => 'Laravel • Alpine',
            'demo' => '#',
            'github' => '#'
        ],
        [
            'image' => '/assets/projects/project-3.png',
            'title' => 'Projet 3 — Application SaaS',
            'desc' => 'Dashboard, authentification et API pour un service SaaS.',
            'stack' => 'Laravel • Vue',
            'demo' => '#',
            'github' => '#'
        ],
    ]
])


<section class="bg-lightBg dark:bg-darkBg transition-colors duration-500 py-12">
    <h2 class="text-2xl md:text-3xl font-bold mb-6 text-lightText dark:text-darkText">Projets sélectionnés</h2>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($projects as $project)
        <article class="bg-lightCard dark:bg-darkCard rounded-xl shadow p-4 hover:shadow-lg transition-shadow duration-300">
            <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="rounded-md mb-4 w-full h-40 object-cover">
            <h3 class="font-semibold text-lg text-lightText dark:text-darkText">{{ $project['title'] }}</h3>
            <p class="text-sm text-lightTextSecondary dark:text-darkTextSecondary my-2">{{ $project['desc'] }}</p>
            <div class="flex justify-between items-center mt-2 text-sm text-lightTextSecondary dark:text-darkTextSecondary">
                <span>Stack: {{ $project['stack'] }}</span>
                <div class="flex gap-2">
                    <a href="{{ $project['demo'] }}" class="text-primary dark:darkPrimary hover:underline">Demo</a>
                    <a href="{{ $project['github'] }}" class="hover:text-lightText dark:hover:text-darkText">GitHub</a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>

