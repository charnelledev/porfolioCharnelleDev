@extends('admin.layouts.admin-layout')
@section('title', 'Créer À propos')
@section('content')

<h2 class="text-2xl font-bold mb-4">Créer À propos</h2>
@include('admin.about.form', ['about' => new \App\Models\About])

@endsection
