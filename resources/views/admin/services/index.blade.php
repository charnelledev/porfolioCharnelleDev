@extends('admin.layouts.admin-layout')
@section('title', 'Services')
@section('content')
<h1 class="text-2xl font-bold mb-6">Services</h1>

<a href="{{ route('admin.services.create') }}" class="mb-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Ajouter Service</a>

<table class="w-full border-collapse">
    <thead class="bg-gray-200 dark:bg-gray-700 text-left">
        <tr>
            <th class="px-4 py-2">Nom</th>
            <th class="px-4 py-2">Description</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($services as $service)
        <tr class="border-b border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
            <td class="px-4 py-2">{{ $service->name }}</td>
            <td class="px-4 py-2">{{ $service->description }}</td>
            <td class="px-4 py-2 flex gap-2">
                <a href="{{ route('admin.services.show', $service) }}" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Voir</a>
                <a href="{{ route('admin.services.edit', $service) }}" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Modifier</a>
                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Supprimer ce service ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">{{ $services->links() }}</div>
@endsection
