<header class="fixed top-0 left-64 right-0 h-16 bg-white dark:bg-gray-900 shadow-md z-50 transition-colors">
    <div class="px-6 h-full flex justify-between items-center">
        {{-- Logo --}}
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
            Charnelle Dev
        </a>

        {{-- Actions --}}
        <div class="flex items-center space-x-4" x-data>
            {{-- Dark mode toggle --}}
            <button @click="document.documentElement.classList.toggle('dark')"
                class="p-2 rounded-full bg-gray-200 dark:bg-gray-700">
                🌙
            </button>

            {{-- Profil --}}
            <div class="flex items-center space-x-2">
                <img src="{{ asset('assets/profile.jpg') }}"
                     class="w-10 h-10 rounded-full border-2 border-indigo-600 object-cover" alt="Photo">
                <span class="font-medium text-gray-900 dark:text-gray-100">Admin</span>
            </div>

            {{-- Déconnexion --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded">
                    Déconnexion
                </button>
            </form>
        </div>
    </div>
</header>
