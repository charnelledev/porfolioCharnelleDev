<form action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST">
    @csrf
    @if($skill->exists)
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="block mb-1 font-medium">Nom de la compétence</label>
        <input type="text" name="name" value="{{ old('name', $skill->name) }}" class="w-full p-2 border rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Niveau (%)</label>
        <input type="number" name="level" value="{{ old('level', $skill->level) }}" min="0" max="100" class="w-full p-2 border rounded">
    </div>

    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
        {{ $skill->exists ? 'Mettre à jour' : 'Créer' }}
    </button>
</form>
