@extends('admin.layouts.admin-layout')
@section('title', 'Modifier Compétence')
@section('content')

<h2 class="text-2xl font-bold mb-4">Modifier la compétence</h2>
@include('admin.skills.form', ['skill' => $skill])

@endsection
