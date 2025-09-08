@extends('admin.layouts.admin-layout')

@section('title', 'Projets')

@section('content')
<h1 class="text-2xl font-bold mb-6">Projets</h1>
<a href="{{ route('admin.projects.create') }}" class="mb-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Ajouter Projet</a>

<table class="w-full text-left border-collapse">
    <thead>
        <tr class="bg-gray-200 dark:bg-gray-700">
            <th class="px-4 py-2">Titre</th>
            <th class="px-4 py-2">Stack</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr class="border-b border-gray-300 dark:border-gray-600">
            <td class="px-4 py-2">{{ $project->title }}</td>
            <td class="px-4 py-2">{{ $project->stack }}</td>
            <td class="px-4 py-2 flex gap-2">
                <a href="{{ route('admin.projects.edit', $project) }}" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Modifier</a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Voulez-vous supprimer ce projet ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $projects->links() }}
</div>
@endsection
