@extends('admin.layouts.admin-layout')
@section('title','Témoignages')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Témoignages</h1>
    <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Ajouter</a>
</div>

@if(session('success'))
<div class="mb-4 p-3 bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200 rounded">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto">
    <table class="w-full text-left rounded-lg overflow-hidden shadow">
        <thead class="bg-indigo-200 dark:bg-indigo-800">
            <tr>
                <th class="px-4 py-2">Nom</th>
                <th class="px-4 py-2">Rôle</th>
                <th class="px-4 py-2">Message</th>
                <th class="px-4 py-2">Photo</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-gray-800">
            @foreach($testimonials as $testimonial)
            <tr class="border-b dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-4 py-2">{{ $testimonial->name }}</td>
                <td class="px-4 py-2">{{ $testimonial->role }}</td>
                <td class="px-4 py-2">{{ Str::limit($testimonial->message,50) }}</td>
                <td class="px-4 py-2">
                    @if($testimonial->photo)
                        <img src="{{ asset('storage/'.$testimonial->photo) }}" class="w-12 h-12 rounded-full object-cover">
                    @endif
                </td>
                <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Modifier</a>
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $testimonials->links() }}
</div>

@endsection
