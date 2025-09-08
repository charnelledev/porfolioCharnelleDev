@extends('admin.layouts.admin-layout')
@section('title', 'Modifier Message')
@section('content')
<h1 class="text-2xl font-bold mb-6">Modifier le message</h1>

<form action="{{ route('admin.contacts.update', $contact) }}" method="POST" class="bg-white dark:bg-gray-800 p-6 rounded shadow space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block mb-1 font-semibold">Nom</label>
        <input type="text" name="name" value="{{ $contact->name }}" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100" required>
    </div>
    <div>
        <label class="block mb-1 font-semibold">Email</label>
        <input type="email" name="email" value="{{ $contact->email }}" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100" required>
    </div>
    <div>
        <label class="block mb-1 font-semibold">Sujet</label>
        <input type="text" name="subject" value="{{ $contact->subject }}" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    </div>
    <div>
        <label class="block mb-1 font-semibold">Message</label>
        <textarea name="message" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100" required>{{ $contact->message }}</textarea>
    </div>
    <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Mettre à jour</button>
</form>
@endsection
