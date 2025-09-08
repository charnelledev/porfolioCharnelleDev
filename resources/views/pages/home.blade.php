@php
    // Hero
    $name = "Charnelle";
    $role = "Développeuse Fullstack & UI/UX Designer";
    $description = "Je conçois des sites et applications performants, esthétiques et optimisés pour convertir tes visiteurs en clients.";

    // Projets
    $projects = [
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
    ];

    // Skills
    $skills = ['Laravel', 'Tailwind', 'React', 'Vue', 'Alpine', 'Figma'];
@endphp

<x-app-layout>
    <!-- HERO -->
    <x-sections.hero :name="$name" :role="$role" :description="$description" />

    <!-- PROJECTS -->
    <x-sections.projects :projects="$projects" />

    <!-- SKILLS -->
    <section class="bg-gray-100 dark:bg-gray-900 py-16">
        <div class="max-w-6xl mx-auto text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200">Mes compétences</h2>
        </div>
        <div class="max-w-6xl mx-auto py-16 grid md:grid-cols-3 gap-6">
            @foreach($skills as $skill)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 text-center hover:shadow-lg transition">
                    <p class="font-semibold text-lg">{{ $skill }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <x-sections.cta 
        text="Prêt·e à lancer ton projet ?" 
        subtext="Parle-moi de ton besoin et je te propose une solution clef-en-main." 
        btntext="Demander un devis" 
        :btnlink="route('contact')" 
    />
</x-app-layout>
