@php
    use App\Models\Setting;
    $setting = Setting::first();
@endphp

<header class="fixed top-0 left-64 right-0 h-16 bg-white dark:bg-gray-900 shadow-md z-50 transition-colors">
    <div class="px-6 h-full flex justify-between items-center">
        {{-- Logo --}}
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
            Charnelle Dev
        </a>

        {{-- Actions --}}
        <div class="flex items-center space-x-4" x-data>
            {{-- Dark mode toggle --}}
            <button id="toggle-dark" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700">
                🌙
            </button>

            {{-- Profil --}}
            <div class="flex items-center space-x-2">
                @if ($setting && $setting->profile_image)
                    <img src="{{ asset('storage/' . $setting->profile_image) }}"
                        class="w-10 h-10 rounded-full border-2 border-indigo-600 object-cover" alt="Photo">
                @else
                    <img src="{{ asset('assets/profile.jpg') }}"
                        class="w-10 h-10 rounded-full border-2 border-indigo-600 object-cover" alt="Photo">
                @endif
                <span class="font-medium text-gray-900 dark:text-gray-100">
                    Admin
                </span>
            </div>

            {{-- Déconnexion --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded">
                    Déconnexion
                </button>
            </form>

            {{-- Paramètres --}}
            <a href="{{ route('admin.settings.edit') }}"
                class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                ⚙️
            </a>
        </div>
    </div>
</header>

{{-- Script pour appliquer dark_mode en base --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
                const darkModeEnabled = @json($setting && $setting->dark_mode);

                if (darkModeEnabled) {
                    document.documentElement.classList.add("dark");
                } else {
                    document.documentElement.classList.remove("dark");
                }

                document.getElementById("toggle-dark").addEventListener("click", function() {
                    fetch("{{ route('admin.settings.toggleDarkMode') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.dark_mode) {
                                document.documentElement.classList.add("dark");
                            } else {
                                document.documentElement.classList.remove("dark");
                            }
                        });

                });
</script>
