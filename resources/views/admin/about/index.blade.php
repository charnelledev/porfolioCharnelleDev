@extends('admin.layouts.admin-layout')
@section('title', 'À propos')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">À propos</h2>
    <a href="{{ route('admin.about.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 flex items-center gap-2 transition">
        <i class="fas fa-plus"></i> Ajouter
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto rounded-lg shadow-lg">
    <table class="min-w-full bg-white dark:bg-gray-800 text-left">
        <thead class="bg-indigo-200 dark:bg-indigo-800 text-gray-700 dark:text-gray-200">
            <tr>
                <th class="px-6 py-3">Titre</th>
                <th class="px-6 py-3">Description</th>
                <th class="px-6 py-3">Photo</th>
                <th class="px-6 py-3">CV</th>
                <th class="px-6 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($abouts as $about)
            <tr class="border-b dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-3">{{ $about->title }}</td>
                <td class="px-6 py-3">{{ Str::limit($about->description, 50) }}</td>
                <td class="px-6 py-3">
                    @if($about->profile_image)
                        <img src="{{ asset('storage/' . $about->profile_image) }}" class="w-16 h-16 rounded-full object-cover">
                    @endif
                </td>
                <td class="px-6 py-3">
                    @if($about->cv)
                        <a href="{{ asset('storage/' . $about->cv) }}" class="text-indigo-600 hover:underline" target="_blank">Voir CV</a>
                    @endif
                </td>
                <td class="px-6 py-3 flex gap-2">
                    <a href="{{ route('admin.about.show', $about) }}" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 flex items-center gap-1 transition">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                    <a href="{{ route('admin.about.edit', $about) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 flex items-center gap-1 transition">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <form action="{{ route('admin.about.destroy', $about) }}" method="POST" onsubmit="return confirm('Supprimer ce contenu ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 flex items-center gap-1 transition">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
