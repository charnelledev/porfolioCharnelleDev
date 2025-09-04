@include('admin.layouts.header')

<div class="flex min-h-screen">
    @include('admin.layouts.sidebar')

    <main class="flex-1 p-6 bg-lightBg dark:bg-darkBg transition-colors duration-300">
        @yield('content')
    </main>
</div>
