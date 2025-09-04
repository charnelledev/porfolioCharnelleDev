<aside class="fixed top-16 left-0 w-64 h-[calc(100%-64px)] bg-gray-100 dark:bg-gray-900 shadow-md transition-colors duration-300 overflow-y-auto">
    <nav class="mt-6 flex flex-col space-y-2 px-4">
        <a href="{{ route('admin.dashboard') }}" class="py-2 px-4 rounded text-black dark:text-white hover:bg-purple-600 hover:text-white dark:hover:bg-purple-500 transition-colors duration-300">Dashboard</a>
        <a href="{{ route('admin.projects.index') }}" class="py-2 px-4 rounded text-black dark:text-white hover:bg-purple-600 hover:text-white dark:hover:bg-purple-500 transition-colors duration-300">Projets</a>
        <a href="{{ route('admin.services.index') }}" class="py-2 px-4 rounded text-black dark:text-white hover:bg-purple-600 hover:text-white dark:hover:bg-purple-500 transition-colors duration-300">Services</a>
        <a href="{{ route('admin.testimonials.index') }}" class="py-2 px-4 rounded text-black dark:text-white hover:bg-purple-600 hover:text-white dark:hover:bg-purple-500 transition-colors duration-300">Témoignages</a>
        <a href="{{ route('admin.contacts.index') }}" class="py-2 px-4 rounded text-black dark:text-white hover:bg-purple-600 hover:text-white dark:hover:bg-purple-500 transition-colors duration-300">Messages Contact</a>
    </nav>
</aside>
