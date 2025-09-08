@extends('admin.layouts.admin-layout')
@section('title', 'Créer un article')
@section('content')

<h2 class="text-2xl font-bold mb-6">Créer un article</h2>

@include('admin.blog.form', [
    'blog' => null,
    'categories' => $categories,
    'tags' => $tags
])

@endsection
