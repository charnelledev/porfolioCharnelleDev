<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')

    {{-- Alpine.js pour dark mode --}}
    <script src="https://unpkg.com/alpinejs" defer></script>

    {{-- Chart.js pour les graphiques --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 flex">

    {{-- Sidebar (pleine hauteur, décalée sous le header) --}}
    @include('admin.layouts.sidebar')

    <div class="flex-1 flex flex-col ml-64">

        {{-- Header (fixe, toujours visible en haut) --}}
        @include('admin.layouts.header')

        {{-- Main content --}}
        <main class="flex-1 mt-16 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>
</body>
</html>
