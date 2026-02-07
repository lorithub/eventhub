<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Créer un événement</h1>
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-4">
            @csrf
            <div>
                <label class="block font-medium mb-1">Titre</label>
                <input type="text" name="titre" value="{{ old('titre') }}" required class="w-full border rounded-lg p-2">
            </div>
            <div>
                <label class="block font-medium mb-1">Description</label>
                <textarea name="description" rows="4" required class="w-full border rounded-lg p-2">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium mb-1">Date & Heure</label>
                    <input type="datetime-local" name="date" required class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block font-medium mb-1">Lieu</label>
                    <input type="text" name="lieu" value="{{ old('lieu') }}" required class="w-full border rounded-lg p-2">
                </div>
            </div>
            <div>
                <label class="block font-medium mb-1">Catégories</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($categories as $cat)
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}">
                            <span>{{ $cat->nom }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block font-medium mb-1">Image de couverture (max 2 Mo)</label>
                <input type="file" name="cover" accept="image/*" class="w-full border rounded-lg p-2">
            </div>
            <button class="w-full py-2.5 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700">Publier l'événement</button>
        </form>
    </div>
</x-app-layout>