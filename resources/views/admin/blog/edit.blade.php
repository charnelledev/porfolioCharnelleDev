@extends('admin.layouts.admin-layout')
@section('title', 'Modifier un article')
@section('content')

<h2 class="text-2xl font-bold mb-6">Modifier l'article</h2>

@include('admin.blog.form', [
    'blog' => $blog,
    'categories' => $categories,
    'tags' => $tags
])

@endsection
