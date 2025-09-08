@extends('admin.layouts.admin-layout')

@section('title', 'Détails du Projet')

@section('content')
<h1 class="text-2xl font-bold mb-6">Détails du Projet</h1>

<div class="bg-white dark:bg-gray-800 p-6 rounded shadow space-y-4">
    <div>
        <strong>Titre :</strong> {{ $project->title }}
    </div>
    <div>
        <strong>Description :</strong> {{ $project->description }}
    </div>
    <div>
        <strong>Stack :</strong> {{ $project->stack }}
    </div>
    <div>
        <strong>Demo :</strong> <a href="{{ $project->demo }}" class="text-indigo-600 hover:underline">{{ $project->demo }}</a>
    </div>
    <div>
        <strong>GitHub :</strong> <a href="{{ $project->github }}" class="text-indigo-600 hover:underline">{{ $project->github }}</a>
    </div>
    @if($project->image)
    <div>
        <img src="{{ asset('storage/'.$project->image) }}" alt="Image Projet" class="h-48 object-cover rounded">
    </div>
    @endif
    <div class="flex gap-2 mt-4">
        <a href="{{ route('admin.projects.edit', $project) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">Modifier</a>
        <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Retour</a>
    </div>
</div>
@endsection
