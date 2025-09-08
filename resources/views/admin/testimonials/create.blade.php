@extends('admin.layouts.admin-layout')
@section('title', 'Ajouter Témoignage')
@section('content')

<h1 class="text-2xl font-bold mb-6">Ajouter un Témoignage</h1>

<form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
        <label class="block mb-1 font-semibold">Nom</label>
        <input type="text" name="name" value="{{ old('name') }}" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white" required>
    </div>

    <div>
        <label class="block mb-1 font-semibold">Rôle</label>
        <input type="text" name="role" value="{{ old('role') }}" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white">
    </div>

    <div>
        <label class="block mb-1 font-semibold">Message</label>
        <textarea name="message" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white" required>{{ old('message') }}</textarea>
    </div>

    <div>
        <label class="block mb-1 font-semibold">Photo</label>
        <input type="file" name="photo" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white">
    </div>

    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Ajouter</button>
</form>

@endsection
