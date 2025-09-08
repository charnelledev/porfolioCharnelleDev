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
                    <!-- Voir -->
                    <a href="{{ route('admin.testimonials.show', $testimonial) }}" class="p-2 rounded hover:bg-blue-100 dark:hover:bg-blue-800" title="Voir">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 hover:text-blue-700" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 3C5 3 1.73 7.11 1 10c.73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zM10 15a5 5 0 110-10 5 5 0 010 10z"/>
                            <path d="M10 7a3 3 0 100 6 3 3 0 000-6z"/>
                        </svg>
                    </a>

                    <!-- Modifier -->
                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-2 rounded hover:bg-yellow-100 dark:hover:bg-yellow-800" title="Modifier">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500 hover:text-yellow-700" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M17.414 2.586a2 2 0 010 2.828l-10 10a2 2 0 01-.707.414l-4 1a1 1 0 01-1.212-1.212l1-4a2 2 0 01.414-.707l10-10a2 2 0 012.828 0z"/>
                        </svg>
                    </a>

                    <!-- Supprimer -->
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Supprimer ce témoignage ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded hover:bg-red-100 dark:hover:bg-red-800" title="Supprimer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500 hover:text-red-700" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H3.5A1.5 1.5 0 002 5.5v1A1.5 1.5 0 003.5 8H4v9a2 2 0 002 2h8a2 2 0 002-2V8h.5A1.5 1.5 0 0018 6.5v-1A1.5 1.5 0 0016.5 4H15V3a1 1 0 00-1-1H6zm3 4a1 1 0 100 6 1 1 0 000-6zm-4 0a1 1 0 100 6 1 1 0 000-6zm8 0a1 1 0 100 6 1 1 0 000-6z" clip-rule="evenodd"/>
                            </svg>
                        </button>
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
