{{-- <x-app-layout>
  <!-- HERO -->
  <section class="bg-gradient-to-b from-white dark:from-gray-900 to-gray-50 dark:to-gray-900">
    <div class="max-w-7xl mx-auto px-6 py-20 md:py-28 grid md:grid-cols-2 gap-10 items-center">
      <!-- Left: texte -->
      <div class="space-y-6">
        <p class="inline-block px-3 py-1 rounded-full bg-indigo-50 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-300 text-sm font-semibold">Disponible pour freelances • Collaboration</p>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight">
          Bonjour, je suis <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-pink-500 dark:from-indigo-400 dark:to-pink-400">Charnelle</span><br>
          Développeuse Fullstack & UI/UX Designer
        </h1>

        <p class="text-gray-600 dark:text-gray-300 max-w-2xl">
          Je conçois des sites et applications performants, esthétiques et optimisés pour convertir tes visiteurs en clients. Portfolio professionnel, démonstrations et gestion de projet inclus.
        </p>

        <div class="flex flex-wrap gap-3">
          <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-indigo-400">
            Voir mes projets
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
          </a>

          <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">
            Me contacter
          </a>

          <a href="/cv.pdf" class="ml-2 self-center text-sm text-gray-500 dark:text-gray-400">Télécharger CV (PDF)</a>
        </div>

        <!-- Tech logos -->
        <div class="mt-6 flex flex-wrap items-center gap-4">
          <span class="text-sm text-gray-500 dark:text-gray-400">Tech & outils :</span>
          <img src="/assets/logos/laravel.svg" alt="Laravel" class="h-6 w-auto" />
          <img src="/assets/logos/tailwind.svg" alt="Tailwind" class="h-6 w-auto" />
          <img src="/assets/logos/vue.svg" alt="Vue" class="h-6 w-auto" />
          <img src="/assets/logos/figma.svg" alt="Figma" class="h-6 w-auto" />
          <!-- Remplace les logos dans /public/assets/logos/ -->
        </div>
      </div>

      <!-- Right: preview / mockup -->
      <div class="flex justify-center md:justify-end">
        <div class="relative w-full max-w-md transform transition-transform duration-500 hover:scale-[1.02]">
          <div class="rounded-2xl shadow-2xl overflow-hidden ring-1 ring-black/5 dark:ring-white/5">
            <img src="/assets/hero-screenshot.png" alt="Aperçu projet" class="w-full h-auto object-cover">
          </div>

          <!-- small card over image -->
          <div class="absolute -bottom-6 left-6 bg-white dark:bg-gray-800 rounded-xl p-4 shadow-lg ring-1 ring-black/5 dark:ring-white/5 w-[78%]">
            <div class="flex justify-between items-center">
              <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Projet en vedette</p>
                <p class="font-semibold">Site e-commerce – Demo</p>
              </div>
              <div class="flex gap-2">
                <a href="#" class="text-sm font-medium text-indigo-600 hover:underline">Demo</a>
                <a href="#" class="text-sm text-gray-500 dark:text-gray-300">GitHub</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURED PROJECTS -->
  <section class="max-w-7xl mx-auto px-6 py-16">
    <h2 class="text-2xl md:text-3xl font-bold mb-6">Projets sélectionnés</h2>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <!-- Exemple de carte projet -->
      <article class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 hover:shadow-lg transition">
        <img src="/assets/projects/project-1.png" alt="Projet 1" class="rounded-md mb-4 w-full h-40 object-cover">
        <h3 class="font-semibold text-lg">Projet 1 — Boutique en ligne</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 my-2">Site e-commerce complet avec paiement, tableau d'administration et optimisation SEO.</p>
        <div class="flex justify-between items-center mt-2">
          <div class="text-sm text-gray-500 dark:text-gray-400">Stack: Laravel • Tailwind</div>
          <div class="flex gap-2">
            <a href="#" class="text-indigo-600 hover:underline text-sm">Demo</a>
            <a href="#" class="text-gray-500 dark:text-gray-300 text-sm">GitHub</a>
          </div>
        </div>
      </article>

      <!-- Duplique pour les autres projets -->
      <article class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 hover:shadow-lg transition">
        <img src="/assets/projects/project-2.png" alt="Projet 2" class="rounded-md mb-4 w-full h-40 object-cover">
        <h3 class="font-semibold text-lg">Projet 2 — Portfolio d'agence</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 my-2">Design sur-mesure et intégration responsive pour une agence créative.</p>
        <div class="flex justify-between items-center mt-2">
          <div class="text-sm text-gray-500 dark:text-gray-400">Stack: Laravel • Alpine</div>
          <div class="flex gap-2">
            <a href="#" class="text-indigo-600 hover:underline text-sm">Demo</a>
            <a href="#" class="text-gray-500 dark:text-gray-300 text-sm">GitHub</a>
          </div>
        </div>
      </article>

      <article class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 hover:shadow-lg transition">
        <img src="/assets/projects/project-3.png" alt="Projet 3" class="rounded-md mb-4 w-full h-40 object-cover">
        <h3 class="font-semibold text-lg">Projet 3 — Application SaaS</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 my-2">Dashboard, authentification et API pour un service SaaS.</p>
        <div class="flex justify-between items-center mt-2">
          <div class="text-sm text-gray-500 dark:text-gray-400">Stack: Laravel • Vue</div>
          <div class="flex gap-2">
            <a href="#" class="text-indigo-600 hover:underline text-sm">Demo</a>
            <a href="#" class="text-gray-500 dark:text-gray-300 text-sm">GitHub</a>
          </div>
        </div>
      </article>
    </div>

    <div class="text-center mt-8">
      <a href="{{ route('projects') }}" class="inline-block px-6 py-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">Voir tous les projets</a>
    </div>
  </section>

  <!-- CALL TO ACTION -->
  <section class="bg-indigo-600 text-white py-12">
    <div class="max-w-4xl mx-auto px-6 text-center">
      <h3 class="text-2xl font-bold">Prêt·e à lancer ton projet ?</h3>
      <p class="mt-2 opacity-90">Parle-moi de ton besoin et je te propose une solution clef-en-main.</p>
      <div class="mt-4">
        <a href="{{ route('contact') }}" class="inline-block px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow">Demander un devis</a>
      </div>
    </div>
  </section>
</x-app-layout> --}}

<x-app-layout>
    @php $title = "Accueil"; @endphp

    <!-- HERO -->
    <x-sections.hero :name="'Charnelle'" :role="'Développeuse Fullstack & UI/UX Designer'" :description="'Je conçois des sites et applications performants, esthétiques et optimisés pour convertir tes visiteurs en clients.'" />

    <!-- FEATURED PROJECTS -->
    <x-sections.projects :projects="$projects" />

    <!-- CALL TO ACTION -->
    <x-sections.cta :text="'Prêt·e à lancer ton projet ?'" :subtext="'Parle-moi de ton besoin et je te propose une solution clef-en-main.'" :btntext="'Demander un devis'" :btnlink="route('contact')" />
</x-app-layout>
