@extends('admin.layouts.admin-layout')
@section('title','Paramètres')
@section('content')

<h2 class="text-2xl font-bold mb-4">Paramètres du compte</h2>

@if(session('success'))
<div class="mb-4 p-4 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email',$setting->email) }}" class="w-full p-2 border rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Mot de passe (laisser vide pour ne pas changer)</label>
        <input type="password" name="password" class="w-full p-2 border rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Confirmer mot de passe</label>
        <input type="password" name="password_confirmation" class="w-full p-2 border rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Photo de profil</label>
        <input type="file" name="profile_image" class="w-full">
        @if($setting->profile_image)
        <img src="{{ asset('storage/'.$setting->profile_image) }}" class="w-24 h-24 mt-2 rounded-full object-cover">
        @endif
    </div>

    <div class="mb-4 flex items-center gap-2">
        <input type="checkbox" name="dark_mode" id="dark_mode" {{ $setting->dark_mode ? 'checked' : '' }}>
        <label for="dark_mode">Mode sombre</label>
    </div>

    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
        Mettre à jour
    </button>
</form>

@endsection
