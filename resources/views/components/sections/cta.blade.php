@props([

    'text' => 'Prêt·e à lancer ton projet ?',
    'subtext' => 'Parle-moi de ton besoin et je te propose une solution clef-en-main.',
    'btntext' => 'Demander un devis',
    'btnlink' => route('contact')
])





<section class="bg-primary dark:darkPrimary text-white py-12 transition-colors duration-500">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h3 class="text-2xl font-bold">{{ $text }}</h3>
        <p class="mt-2 opacity-90">{{ $subtext }}</p>
        <div class="mt-4">
            <a href="{{ $btnlink }}" class="inline-block px-6 py-3 bg-white text-primary dark:text-darkPrimary font-semibold rounded-lg shadow hover:opacity-90 transition-opacity duration-300">{{ $btntext }}</a>
        </div>
    </div>
</section>

