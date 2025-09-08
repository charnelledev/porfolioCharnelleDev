@extends('admin.layouts.admin-layout')
@section('title', 'Détails du Témoignage')
@section('content')

<h1 class="text-2xl font-bold mb-6">Détails du Témoignage</h1>

<div class="bg-white dark:bg-gray-800 shadow rounded p-6 space-y-4">
    <div class="flex items-center gap-4">
        @if($testimonial->photo)
            <img src="{{ asset('storage/'.$testimonial->photo) }}" class="w-24 h-24 rounded-full object-cover">
        @endif
        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $testimonial->name }}</h2>
            <p class="text-gray-600 dark:text-gray-300">{{ $testimonial->role }}</p>
        </div>
    </div>

    <div>
        <h3 class="font-semibold text-gray-700 dark:text-gray-200">Message :</h3>
        <p class="text-gray-600 dark:text-gray-300">{{ $testimonial->message }}</p>
    </div>

    <div class="flex gap-2 mt-4">
        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Modifier</a>
        <a href="{{ route('admin.testimonials.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">Retour</a>
    </div>
</div>

@endsection
