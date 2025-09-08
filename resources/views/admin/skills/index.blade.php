@extends('admin.layouts.admin-layout')
@section('title', 'Compétences')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Compétences</h2>
    <a href="{{ route('admin.skills.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Ajouter</a>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto rounded-lg shadow-lg bg-white dark:bg-gray-800">
    <table class="min-w-full text-left">
        <thead class="bg-indigo-200 dark:bg-indigo-800 text-gray-700 dark:text-gray-200">
            <tr>
                <th class="px-6 py-3">Nom</th>
                <th class="px-6 py-3">Niveau</th>
                <th class="px-6 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($skills as $skill)
            <tr class="border-b dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-3">{{ $skill->name }}</td>
                <td class="px-6 py-3">
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4">
                        <div class="bg-indigo-600 h-4 rounded-full" style="width: {{ $skill->level }}%"></div>
                    </div>
                    <span class="text-sm text-gray-700 dark:text-gray-200">{{ $skill->level }}%</span>
                </td>
                <td class="px-6 py-3 flex gap-2">
                    <a href="{{ route('admin.skills.edit', $skill) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Modifier</a>
                    <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Supprimer cette compétence ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
