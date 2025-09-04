<!DOCTYPE html>
<html lang="fr" class="transition-colors duration-500 {{ session('dark') ? 'dark' : '' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Charnelle Dev')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-lightBg dark:bg-darkBg text-lightText dark:text-darkText transition-colors duration-500">

    <!-- Header -->
    <html class="{{ session('dark') ? 'dark' : '' }}">

    <x-layouts.header />

    <!-- Contenu -->
    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-layouts.footer />

    <!-- Toggle Script -->
    <script>
        const toggle = document.getElementById('dark-toggle');
        toggle?.addEventListener('click', () => {
            const html = document.documentElement;
            html.classList.toggle('dark');
            toggle.textContent = html.classList.contains('dark') ? '☀️' : '🌙';
            fetch('/toggle-dark'); // Optionnel si tu gères la session
        });
    </script>
</body>
</html>
