@extends('admin.layouts.admin-layout')
@section('title', 'Modifier À propos')
@section('content')

<h2 class="text-2xl font-bold mb-4">Modifier À propos</h2>
@include('admin.about.form', ['about' => $about])

@endsection
