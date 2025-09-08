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

<!-- resources/views/components/sections/projects.blade.php -->
@props(['projects'])

<section id="projects" class="py-20 bg-gray-100 dark:bg-gray-900 transition-colors duration-500">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800 dark:text-gray-200">Mes Projets</h2>

        <div class="grid gap-8 md:grid-cols-3">
            @foreach($projects as $project)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden transform transition hover:scale-105 hover:shadow-2xl duration-500">
                    <!-- Image -->
                    <div class="h-56 w-full overflow-hidden">
                        <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                    </div>

                    <!-- Contenu -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">{{ $project['title'] }}</h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">{{ $project['desc'] }}</p>

                        <!-- Stack badges -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach(explode(' • ', $project['stack']) as $tech)
                                <span class="px-3 py-1 bg-indigo-100 dark:bg-indigo-700 text-indigo-800 dark:text-indigo-200 rounded-full text-sm font-medium">{{ $tech }}</span>
                            @endforeach
                        </div>

                        <!-- Boutons -->
                        <div class="flex gap-3">
                            @if($project['demo'] != '#')
                                <a href="{{ $project['demo'] }}" target="_blank" class="px-4 py-2 bg-green-500 text-white rounded-lg font-semibold shadow hover:bg-green-600 transition">Démo</a>
                            @endif
                            @if($project['github'] != '#')
                                <a href="{{ $project['github'] }}" target="_blank" class="px-4 py-2 bg-gray-800 text-white rounded-lg font-semibold shadow hover:bg-gray-900 transition">GitHub</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>



