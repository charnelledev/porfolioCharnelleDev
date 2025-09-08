{{-- <aside class="fixed top-0 left-0 w-64 h-screen bg-white dark:bg-gray-900 shadow-lg transition-colors z-40">
    <div class="h-16 flex items-center justify-center border-b border-gray-200 dark:border-gray-700">
        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">Admin Panel</span>
    </div>
    <nav class="mt-6 flex flex-col space-y-2 px-4">
        <a href="{{ route('admin.dashboard') }}" class="py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Dashboard</a>
        <a href="{{ route('admin.projects.index') }}" class="py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Projets</a>
        <a href="{{ route('admin.services.index') }}" class="py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Services</a>
        <a href="{{ route('admin.testimonials.index') }}" class="py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Témoignages</a>
        <a href="{{ route('admin.contacts.index') }}" class="py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition">Messages</a>
    </nav>
</aside> --}}

<aside class="fixed top-0 left-0 w-64 h-screen bg-white dark:bg-gray-900 shadow-lg transition-colors z-40 flex flex-col">
    {{-- Header de la sidebar --}}
    <div class="h-16 flex items-center justify-center border-b border-gray-200 dark:border-gray-700">
        <span class="text-xl font-bold text-indigo-600 dark:text-indigo-400">Admin Panel</span>
    </div>

    {{-- Navigation --}}
    <nav class="mt-6 flex flex-col space-y-2 px-4 flex-1">
        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : '' }}">
            📊 <span>Dashboard</span>
        </a>

        {{-- Projets --}}
        <a href="{{ route('admin.projects.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.projects.*') ? 'bg-indigo-600 text-white' : '' }}">
            💼 <span>Projets</span>
        </a>

        {{-- Services --}}
        <a href="{{ route('admin.services.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.services.*') ? 'bg-indigo-600 text-white' : '' }}">
            🛠️ <span>Services</span>
        </a>

        {{-- Témoignages --}}
        <a href="{{ route('admin.testimonials.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.testimonials.*') ? 'bg-indigo-600 text-white' : '' }}">
            💬 <span>Témoignages</span>
        </a>

        {{-- Messages --}}
        <a href="{{ route('admin.contacts.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.contacts.*') ? 'bg-indigo-600 text-white' : '' }}">
            📥 <span>Messages</span>
        </a>

        {{-- About Me --}}
        <a href="{{ route('admin.about.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.about.*') ? 'bg-indigo-600 text-white' : '' }}">
            👤 <span>À propos</span>
        </a>

        {{-- Compétences --}}
        <a href="{{ route('admin.skills.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.skills.*') ? 'bg-indigo-600 text-white' : '' }}">
            🧠 <span>Compétences</span>
        </a>

        {{-- Blog (optionnel) --}}
        <a href="{{ route('admin.blog.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.blog.*') ? 'bg-indigo-600 text-white' : '' }}">
            ✍️ <span>Blog</span>
        </a>

        {{-- Séparateur --}}
        <hr class="my-4 border-gray-300 dark:border-gray-700">

        {{-- Paramètres --}}
        <a href="{{ route('admin.settings.index') }}"
           class="flex items-center gap-2 py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-600 text-white' : '' }}">
            ⚙️ <span>Paramètres</span>
        </a>
    </nav>

    {{-- Footer Sidebar --}}
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full py-2 px-4 text-left rounded bg-red-600 text-white hover:bg-red-700 transition">
                🚪 Déconnexion
            </button>
        </form>
    </div>
</aside>

