@extends('admin.layouts.admin-layout')
@section('title', 'Voir À propos')
@section('content')

<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold">À propos</h2>
    <a href="{{ route('admin.about.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">Retour</a>
</div>

<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
    <div class="mb-4">
        <h3 class="text-xl font-semibold mb-2">Titre</h3>
        <p class="text-gray-700 dark:text-gray-200">{{ $about->title ?? 'N/A' }}</p>
    </div>

    <div class="mb-4">
        <h3 class="text-xl font-semibold mb-2">Description</h3>
        <p class="text-gray-700 dark:text-gray-200">{{ $about->description ?? 'N/A' }}</p>
    </div>

    <div class="mb-4">
        <h3 class="text-xl font-semibold mb-2">Photo de profil</h3>
        @if($about->profile_image)
            <img src="{{ asset('storage/' . $about->profile_image) }}" class="w-32 h-32 rounded-full object-cover">
        @else
            <p class="text-gray-500">Aucune photo</p>
        @endif
    </div>

    <div class="mb-4">
        <h3 class="text-xl font-semibold mb-2">CV</h3>
        @if($about->cv)
            <a href="{{ asset('storage/' . $about->cv) }}" target="_blank" class="text-indigo-600 hover:underline">Voir le CV</a>
        @else
            <p class="text-gray-500">Aucun CV</p>
        @endif
    </div>
</div>

@endsection
