@php
    // Variables pour le Hero
    $name = "Charnelle";
    $role = "Développeuse Fullstack & UI/UX Designer";
    $description = "Je conçois des sites et applications performants, esthétiques et optimisés pour convertir tes visiteurs en clients.";

    // Liste des projets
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
@endphp

<x-app-layout>
    <!-- HERO SECTION -->
    <x-sections.hero :name="$name" :role="$role" :description="$description" />

    <!-- PROJECTS SECTION -->
    <x-sections.projects :projects="$projects" />

    <!-- CALL TO ACTION -->
    <x-sections.cta 
        text="Prêt·e à lancer ton projet ?" 
        subtext="Parle-moi de ton besoin et je te propose une solution clef-en-main." 
        btntext="Demander un devis" 
        :btnlink="route('contact')" 
    />
</x-app-layout>
