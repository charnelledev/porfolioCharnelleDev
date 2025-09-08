@extends('admin.layouts.admin-layout')
@section('title', 'Dashboard')
@section('content')

{{-- Statistiques rapides --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-indigo-100 dark:bg-indigo-900 p-6 rounded-lg shadow-lg hover:shadow-xl">
        <h2 class="text-xl font-bold mb-2">Projets</h2>
        <p class="text-4xl font-extrabold text-indigo-800 dark:text-indigo-200">{{ $projects }}</p>
    </div>
    <div class="bg-green-100 dark:bg-green-900 p-6 rounded-lg shadow-lg hover:shadow-xl">
        <h2 class="text-xl font-bold mb-2">Services</h2>
        <p class="text-4xl font-extrabold text-green-800 dark:text-green-200">{{ $services }}</p>
    </div>
    <div class="bg-yellow-100 dark:bg-yellow-900 p-6 rounded-lg shadow-lg hover:shadow-xl">
        <h2 class="text-xl font-bold mb-2">Messages</h2>
        <p class="text-4xl font-extrabold text-yellow-800 dark:text-yellow-200">{{ $contacts }}</p>
    </div>
</div>

{{-- Graphique placeholder --}}
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg mb-8">
    <h2 class="text-2xl font-bold mb-4">Statistiques des projets</h2>
    <canvas id="projectsChart" height="100"></canvas>
</div>

{{-- Projets récents --}}
<div class="mb-8">
    <h2 class="text-2xl font-bold mb-4">Projets récents</h2>
    <div class="overflow-x-auto rounded-lg shadow-lg">
        <table class="min-w-full text-left bg-white dark:bg-gray-800">
            <thead class="bg-indigo-200 dark:bg-indigo-800 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-6 py-3">Titre</th>
                    <th class="px-6 py-3">Stack</th>
                    <th class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentProjects as $project)
                <tr class="border-b dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-3">{{ $project->title }}</td>
                    <td class="px-6 py-3">{{ $project->stack }}</td>
                    <td class="px-6 py-3 flex gap-2">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Modifier</a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('projectsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($projectsPerMonth)) !!},
            datasets: [{
                label: 'Projets par mois',
                data: {!! json_encode(array_values($projectsPerMonth)) !!},
                borderColor: 'rgb(99, 102, 241)',
                backgroundColor: 'rgba(99, 102, 241, 0.2)',
                tension: 0.4,
                fill: true
            }]
        }
    });
</script>
@endpush
