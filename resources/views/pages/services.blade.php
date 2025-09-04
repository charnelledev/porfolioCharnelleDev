@php
$services = [
    [
        'icon' => '💻',
        'title' => 'Développement Web',
        'desc' => 'Création de sites web performants, responsive et optimisés SEO.'
    ],
    [
        'icon' => '🎨',
        'title' => 'UI/UX Design',
        'desc' => 'Design d’interfaces modernes et expérience utilisateur optimale.'
    ],
    [
        'icon' => '⚡',
        'title' => 'Applications SaaS',
        'desc' => 'Développement d’applications web et SaaS sur mesure.'
    ],
];
@endphp

<x-app-layout>
    <section class="max-w-7xl mx-auto py-20 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-6">Mes services</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-10">Je propose des solutions complètes pour vos projets web et mobile.</p>
        
        <x-sections.services :services="$services" />
    </section>
</x-app-layout>
