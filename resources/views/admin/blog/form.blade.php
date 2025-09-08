@php
    // Détermine si on est en édition ou création
    $isEdit = isset($blog) && $blog !== null;
@endphp

<form action="{{ $isEdit ? route('admin.blog.update', ['blog' => $blog->id]) : route('admin.blog.store') }}" 
      method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 p-6 rounded shadow-md">
    
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Titre</label>
        <input type="text" name="title" 
               value="{{ old('title', $isEdit ? $blog->title : '') }}"
               class="w-full border px-3 py-2 rounded">
        @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Contenu</label>
        <textarea name="content" rows="6" 
                  class="w-full border px-3 py-2 rounded">{{ old('content', $isEdit ? $blog->content : '') }}</textarea>
        @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Image</label>
        <input type="file" name="image" class="w-full">
        @if($isEdit && $blog->image)
            <img src="{{ asset('storage/'.$blog->image) }}" alt="Image" class="mt-2 w-32 h-20 object-cover rounded">
        @endif
        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Catégories</label>
        <select name="categories[]" multiple class="w-full border px-3 py-2 rounded">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @if($isEdit && $blog->categories->contains($category->id)) selected @endif>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-semibold">Tags</label>
        <select name="tags[]" multiple class="w-full border px-3 py-2 rounded">
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}"
                    @if($isEdit && $blog->tags->contains($tag->id)) selected @endif>
                    {{ $tag->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
        {{ $isEdit ? 'Mettre à jour' : 'Créer' }}
    </button>
</form>
