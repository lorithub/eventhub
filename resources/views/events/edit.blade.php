<x-app-layout>
    <div class="max-w-2xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Modifier l'événement</h1>
        
        <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium mb-1">Titre</label>
                <input type="text" name="titre" value="{{ old('titre', $event->titre) }}" required class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block font-medium mb-1">Description</label>
                <textarea name="description" rows="4" required class="w-full border rounded-lg p-2">{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium mb-1">Date & Heure</label>
                    <input type="datetime-local" name="date" value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" required class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block font-medium mb-1">Lieu</label>
                    <input type="text" name="lieu" value="{{ old('lieu', $event->lieu) }}" required class="w-full border rounded-lg p-2">
                </div>
            </div>

            <div>
                <label class="block font-medium mb-1">Catégories</label>
                <div class="flex flex-wrap gap-3">
                    @foreach($categories as $cat)
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}" 
                                @checked($event->categories->contains($cat->id))>
                            <span>{{ $cat->nom }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block font-medium mb-1">Nouvelle image de couverture (optionnel)</label>
                @if($event->cover_path)
                    <img src="{{ Storage::url($event->cover_path) }}" class="h-24 rounded mb-2 object-cover" alt="Couverture actuelle">
                @endif
                <input type="file" name="cover" accept="image/*" class="w-full border rounded-lg p-2">
            </div>

            <div class="flex gap-3 pt-2">
                <button class="flex-1 py-2.5 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700">Enregistrer les modifications</button>
                <a href="{{ route('events.show', $event) }}" class="px-4 py-2.5 bg-gray-200 text-gray-800 rounded-lg font-medium">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>