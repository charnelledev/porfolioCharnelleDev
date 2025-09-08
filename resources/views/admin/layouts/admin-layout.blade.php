@php
    $setting = \App\Models\Setting::first();
@endphp
<!DOCTYPE html>
<html lang="fr" class="{{ $setting && $setting->dark_mode ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 flex">

    {{-- Sidebar --}}
    @include('admin.layouts.sidebar')

    <div class="flex-1 flex flex-col ml-64">

        {{-- Header --}}
        @include('admin.layouts.header')

        {{-- Main content --}}
        <main class="flex-1 mt-16 p-6 overflow-auto">
            @yield('content')
        </main>

    </div>
    @stack('scripts')

</body>
</html>
