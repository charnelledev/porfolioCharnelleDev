@extends('admin.layouts.admin-layout')

@section('title', 'Modifier Projet')

@section('content')
<h1 class="text-2xl font-bold mb-6">Modifier le projet</h1>

<form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block mb-1">Titre</label>
        <input type="text" name="title" class="w-full border rounded p-2" value="{{ old('title', $project->title) }}">
    </div>
    <div>
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border rounded p-2">{{ old('description', $project->description) }}</textarea>
    </div>
    <div>
        <label class="block mb-1">Stack</label>
        <input type="text" name="stack" class="w-full border rounded p-2" value="{{ old('stack', $project->stack) }}">
    </div>
    <div>
        <label class="block mb-1">Image actuelle</label>
        @if($project->image)
            <img src="{{ asset('storage/'.$project->image) }}" alt="" class="h-24 mb-2">
        @endif
        <input type="file" name="image">
    </div>
    <div>
        <label class="block mb-1">Demo URL</label>
        <input type="url" name="demo" class="w-full border rounded p-2" value="{{ old('demo', $project->demo) }}">
    </div>
    <div>
        <label class="block mb-1">GitHub URL</label>
        <input type="url" name="github" class="w-full border rounded p-2" value="{{ old('github', $project->github) }}">
    </div>
    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Mettre à jour</button>
</form>
@endsection
