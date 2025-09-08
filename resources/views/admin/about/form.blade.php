<form action="{{ $about->exists ? route('admin.about.update', $about) : route('admin.about.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($about->exists)
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="block mb-1 font-medium">Titre</label>
        <input type="text" name="title" value="{{ old('title', $about->title) }}" class="w-full p-2 border rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Description</label>
        <textarea name="description" rows="5" class="w-full p-2 border rounded">{{ old('description', $about->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Photo de profil</label>
        <input type="file" name="profile_image" class="w-full">
        @if($about->profile_image)
        <img src="{{ asset('storage/' . $about->profile_image) }}" class="w-24 h-24 mt-2 rounded-full object-cover">
        @endif
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">CV (PDF)</label>
        <input type="file" name="cv" class="w-full">
        @if($about->cv)
        <a href="{{ asset('storage/' . $about->cv) }}" class="text-indigo-600 hover:underline mt-2 block" target="_blank">Voir CV</a>
        @endif
    </div>

    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
        {{ $about->exists ? 'Mettre à jour' : 'Créer' }}
    </button>
</form>
