@php
$skills = [
    'HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'Vue.js', 'React', 'Tailwind CSS', 'Figma', 'Adobe XD'
];
@endphp

<x-app-layout>
    @php
        $name = "Charnelle";
        $role = "Développeuse Fullstack & UI/UX Designer";
        $description = "Passionnée par le web et le design, je crée des expériences utilisateurs uniques et performantes.";
    @endphp

    <x-sections.hero :name="$name" :role="$role" :description="$description" />

    <section class="max-w-5xl mx-auto py-20 text-center">
        <h2 class="text-3xl font-bold mb-6">Mon parcours</h2>
        <p class="text-gray-600 dark:text-gray-300 mb-4">
            Passionnée par le web et le design, j'ai travaillé sur plusieurs projets pour des startups et entreprises.
        </p>
        <p class="text-gray-600 dark:text-gray-300">
            J'allie créativité et technique pour délivrer des sites et applications performants et intuitifs.
        </p>
    </section>

    <x-sections.skills :skills="$skills" />
</x-app-layout>
