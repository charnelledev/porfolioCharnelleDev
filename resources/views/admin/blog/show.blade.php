@extends('admin.layouts.admin-layout')
@section('title','Voir Article')
@section('content')

<h2 class="text-2xl font-bold mb-4">{{ $blog->title }}</h2>

@if($blog->image)
<img src="{{ asset('storage/'.$blog->image) }}" class="w-64 h-64 object-cover rounded mb-4">
@endif

<div class="mb-4">
{!! nl2br(e($blog->content)) !!}
</div>

<div class="mb-4">
<strong>Catégories:</strong>
@foreach($blog->categories as $cat)
<span class="px-2 py-1 bg-blue-200 text-blue-800 rounded text-sm">{{ $cat->name }}</span>
@endforeach
</div>

<div class="mb-4">
<strong>Tags:</strong>
@foreach($blog->tags as $tag)
<span class="px-2 py-1 bg-green-200 text-green-800 rounded text-sm">{{ $tag->name }}</span>
@endforeach
</div>

<a href="{{ route('admin.blog.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">Retour</a>
@endsection
