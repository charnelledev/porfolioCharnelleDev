@extends('admin.layouts.admin-layout')

@section('title', 'Ajouter Projet')

@section('content')
<h1 class="text-2xl font-bold mb-6">Ajouter un projet</h1>

<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
        <label class="block mb-1">Titre</label>
        <input type="text" name="title" class="w-full border rounded p-2" value="{{ old('title') }}">
    </div>
    <div>
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border rounded p-2">{{ old('description') }}</textarea>
    </div>
    <div>
        <label class="block mb-1">Stack</label>
        <input type="text" name="stack" class="w-full border rounded p-2" value="{{ old('stack') }}">
    </div>
    <div>
        <label class="block mb-1">Image</label>
        <input type="file" name="image">
    </div>
    <div>
        <label class="block mb-1">Demo URL</label>
        <input type="url" name="demo" class="w-full border rounded p-2" value="{{ old('demo') }}">
    </div>
    <div>
        <label class="block mb-1">GitHub URL</label>
        <input type="url" name="github" class="w-full border rounded p-2" value="{{ old('github') }}">
    </div>
    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Créer</button>
</form>
@endsection
