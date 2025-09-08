@extends('admin.layouts.admin-layout')
@section('title', 'Modifier Témoignage')
@section('content')

<h1 class="text-2xl font-bold mb-6">Modifier Témoignage</h1>

<form action="{{ route('admin.testimonials.update',$testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1 font-semibold">Nom</label>
        <input type="text" name="name" value="{{ old('name',$testimonial->name) }}" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white" required>
    </div>

    <div>
        <label class="block mb-1 font-semibold">Rôle</label>
        <input type="text" name="role" value="{{ old('role',$testimonial->role) }}" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white">
    </div>

    <div>
        <label class="block mb-1 font-semibold">Message</label>
        <textarea name="message" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white" required>{{ old('message',$testimonial->message) }}</textarea>
    </div>

    <div>
        <label class="block mb-1 font-semibold">Photo</label>
        <input type="file" name="photo" class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white">
        @if($testimonial->photo)
            <img src="{{ asset('storage/'.$testimonial->photo) }}" class="w-20 h-20 mt-2 rounded-full object-cover">
        @endif
    </div>

    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Mettre à jour</button>
</form>

@endsection
