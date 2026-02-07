<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-xl shadow p-6">
            @if($event->cover_path)
                <img src="{{ Storage::url($event->cover_path) }}" class="w-full h-64 object-cover rounded-lg mb-6" alt="{{ $event->titre }}">
            @endif

            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold">{{ $event->titre }}</h1>
                    <p class="text-gray-500 mt-1">Organisé par <strong>{{ $event->organizer->name }}</strong> • {{ $event->date->format('d/m/Y à H:i') }} • {{ $event->lieu }}</p>
                </div>
                @can('update', $event)
                    <div class="flex gap-2">
                        <a href="{{ route('events.edit', $event) }}" class="px-3 py-1.5 bg-amber-500 text-white rounded text-sm">Modifier</a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Supprimer cet événement ?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1.5 bg-red-600 text-white rounded text-sm">Supprimer</button>
                        </form>
                    </div>
                @endcan
            </div>

            <div class="flex gap-2 mb-4">
                @foreach($event->categories as $c)
                    <span class="text-xs bg-indigo-100 text-indigo-800 px-2.5 py-1 rounded-full">{{ $c->nom }}</span>
                @endforeach
            </div>

            <p class="text-gray-700 leading-relaxed mb-6">{{ $event->description }}</p>

            @auth
                <form action="{{ route('events.participate', $event) }}" method="POST" class="mb-6">
                    @csrf
                    @if($event->participants->contains(auth()->id()))
                        <button class="px-5 py-2 bg-gray-200 text-gray-800 rounded-lg font-medium">✓ Inscrit (Se désinscrire)</button>
                    @else
                        <button class="px-5 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700">S'inscrire à l'événement</button>
                    @endif
                </form>
            @endauth

            <div class="border-t pt-4">
                <h3 class="font-semibold mb-2">Participants ({{ $event->participants->count() }})</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($event->participants as $p)
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">{{ $p->name }}</span>
                    @empty
                        <span class="text-sm text-gray-400">Aucun participant pour le moment.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>