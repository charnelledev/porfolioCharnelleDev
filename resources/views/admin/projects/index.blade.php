@extends('admin.layouts.admin-layout')

@section('title', 'Projets')

@section('content')
<h1 class="text-2xl font-bold mb-6">Projets</h1>
<a href="{{ route('admin.projects.create') }}" class="mb-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
    Ajouter Projet
</a>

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
                <!-- Voir -->
                <a href="{{ route('admin.projects.show', $project) }}" class="p-2 text-blue-500 hover:text-blue-700" title="Voir">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 3C5 3 1.73 7.11 1 10c.73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zM10 15a5 5 0 110-10 5 5 0 010 10z"/>
                        <path d="M10 7a3 3 0 100 6 3 3 0 000-6z"/>
                    </svg>
                </a>

                <!-- Modifier -->
                <a href="{{ route('admin.projects.edit', $project) }}" class="p-2 text-yellow-500 hover:text-yellow-700" title="Modifier">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M17.414 2.586a2 2 0 010 2.828l-10 10a2 2 0 01-.707.414l-4 1a1 1 0 01-1.212-1.212l1-4a2 2 0 01.414-.707l10-10a2 2 0 012.828 0z"/>
                    </svg>
                </a>

                <!-- Supprimer -->
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Voulez-vous supprimer ce projet ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Supprimer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H3.5A1.5 1.5 0 002 5.5v1A1.5 1.5 0 003.5 8H4v9a2 2 0 002 2h8a2 2 0 002-2V8h.5A1.5 1.5 0 0018 6.5v-1A1.5 1.5 0 0016.5 4H15V3a1 1 0 00-1-1H6zm3 4a1 1 0 012 0v7a1 1 0 11-2 0V6zm-4 0a1 1 0 012 0v7a1 1 0 11-2 0V6zm8 0a1 1 0 012 0v7a1 1 0 11-2 0V6z" clip-rule="evenodd"/>
                        </svg>
                    </button>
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
