@extends('admin.layouts.admin-layout')
@section('title', 'Messages')
@section('content')
<h1 class="text-2xl font-bold mb-6">Messages reçus</h1>

<table class="w-full border-collapse">
    <thead class="bg-gray-200 dark:bg-gray-700 text-left">
        <tr>
            <th class="px-4 py-2">Nom</th>
            <th class="px-4 py-2">Email</th>
            <th class="px-4 py-2">Message</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($contacts as $contact)
        <tr class="border-b border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
            <td class="px-4 py-2">{{ $contact->name }}</td>
            <td class="px-4 py-2">{{ $contact->email }}</td>
            <td class="px-4 py-2">{{ Str::limit($contact->message, 50) }}</td>
            <td class="px-4 py-2 flex gap-2">
                <a href="{{ route('admin.contacts.show', $contact) }}" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Voir</a>
                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">{{ $contacts->links() }}</div>
@endsection
