<header class="fixed top-0 left-0 right-0 bg-white dark:bg-black shadow-md z-50 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-indigo-600">Charnelle Dev</a>

        <!-- Utilisateur & toggle -->
        <div class="flex items-center space-x-4">
            <!-- Nom et photo -->
            <div class="flex items-center space-x-2">
                <img src="{{ asset('assets/profile.jpg') }}" alt="Photo" class="w-10 h-10 rounded-full object-cover border-2 border-indigo-600">
                <span class="text-black dark:text-white font-medium">Admin</span>
            </div>

            <!-- Déconnexion -->
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded transition-colors duration-300">Déconnexion</button>
            </form>
        </div>
    </div>
</header>
