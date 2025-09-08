@extends('admin.layouts.admin-layout')
@section('title','Articles')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Articles</h2>
    <a href="{{ route('admin.blog.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Ajouter</a>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-200 text-green-800 rounded">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto rounded-lg shadow-lg bg-white dark:bg-gray-800">
    <table class="min-w-full text-left">
        <thead class="bg-indigo-200 dark:bg-indigo-800 text-gray-700 dark:text-gray-200">
            <tr>
                <th class="px-6 py-3">Titre</th>
                <th class="px-6 py-3">Catégories</th>
                <th class="px-6 py-3">Tags</th>
                <th class="px-6 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($blogs as $blog)
            <tr class="border-b dark:border-gray-700 hover:bg-indigo-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-3">{{ $blog->title }}</td>
                <td class="px-6 py-3">
                    @foreach($blog->categories as $cat)
                        <span class="px-2 py-1 bg-blue-200 text-blue-800 rounded text-sm">{{ $cat->name }}</span>
                    @endforeach
                </td>
                <td class="px-6 py-3">
                    @foreach($blog->tags as $tag)
                        <span class="px-2 py-1 bg-green-200 text-green-800 rounded text-sm">{{ $tag->name }}</span>
                    @endforeach
                </td>
                <td class="px-6 py-3 flex gap-2">
                    <a href="{{ route('admin.blog.show',$blog) }}" class="px-3 py-1 bg-indigo-500 text-white rounded hover:bg-indigo-600 transition">Voir</a>
                    <a href="{{ route('admin.blog.edit',$blog) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Modifier</a>
                    <form action="{{ route('admin.blog.destroy',$blog) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
