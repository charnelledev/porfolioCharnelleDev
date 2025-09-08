@extends('admin.layouts.admin-layout')
@section('title', 'Détails Message')
@section('content')
<h1 class="text-2xl font-bold mb-6">Message de {{ $contact->name }}</h1>

<div class="bg-white dark:bg-gray-800 p-6 rounded shadow space-y-4">
    <div><strong>Nom :</strong> {{ $contact->name }}</div>
    <div><strong>Email :</strong> {{ $contact->email }}</div>
    <div><strong>Sujet :</strong> {{ $contact->subject }}</div>
    <div><strong>Message :</strong> {{ $contact->message }}</div>

    <div class="flex gap-2 mt-4">
        <a href="{{ route('admin.contacts.edit', $contact) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Modifier</a>
        <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">Retour</a>
    </div>
</div>
@endsection
