@extends('admin.layouts.admin-layout')
@section('title', 'Compétence : ' . $skill->name)
@section('content')

<h2 class="text-2xl font-bold mb-4">Compétence : {{ $skill->name }}</h2>

<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
    <p class="mb-4"><strong>Nom :</strong> {{ $skill->name }}</p>
    <p><strong>Niveau :</strong> {{ $skill->level }}%</p>
    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4">
        <div class="bg-indigo-600 h-4 rounded-full" style="width: {{ $skill->level }}%"></div>
    </div>

    <a href="{{ route('admin.skills.index') }}" class="mt-4 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Retour</a>
</div>

@endsection
