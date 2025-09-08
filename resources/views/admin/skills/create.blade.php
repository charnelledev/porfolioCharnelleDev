@extends('admin.layouts.admin-layout')
@section('title', 'Créer Compétence')
@section('content')

<h2 class="text-2xl font-bold mb-4">Créer une compétence</h2>
@include('admin.skills.form', ['skill' => new \App\Models\Skill])

@endsection
