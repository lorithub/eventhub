<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">
        
        <!-- Hero Banner Grunge Collage -->
        <div class="relative mb-10 p-6 sm:p-8 bg-[#1A1A1A] text-[#F0EAD6] border-4 border-[#1A1A1A] shadow-[8px_8px_0px_#DC143C]">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-grunge-hero text-5xl sm:text-6xl leading-none tracking-tight">
                        SCÈNE <span class="text-[#DC143C] underline decoration-4">LIVE</span> & ATELIERS
                    </h1>
                    <p class="font-grunge-script text-2xl sm:text-3xl text-[#C5A945] mt-1 rotate-1">
                        Crée ton événement, rassemble ta communauté, fais du bruit.
                    </p>
                </div>
                @auth
                    <a href="{{ route('events.create') }}" class="zine-btn px-5 py-3 text-lg inline-block text-center">
                        + POSTER UN ÉVÉNEMENT
                    </a>
                @endauth
            </div>
        </div>

        <!-- Filtres style étiquettes découpées -->
        <div class="flex flex-wrap items-center gap-3 mb-8">
            <a href="{{ route('events.index') }}" 
               class="px-3 py-1 text-xs font-bold uppercase border-2 border-[#1A1A1A] transition {{ !request('category') ? 'bg-[#DC143C] text-[#F0EAD6] -rotate-2 shadow-[3px_3px_0px_#1A1A1A]' : 'bg-[#FAF6EA] text-[#1A1A1A] hover:bg-[#C5A945]' }}">
                TOUS
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('events.index', ['category' => $cat->id]) }}" 
                   class="px-3 py-1 text-xs font-bold uppercase border-2 border-[#1A1A1A] transition {{ request('category') == $cat->id ? 'bg-[#DC143C] text-[#F0EAD6] rotate-1 shadow-[3px_3px_0px_#1A1A1A]' : 'bg-[#FAF6EA] text-[#1A1A1A] hover:bg-[#C5A945]' }}">
                    #{{ $cat->nom }}
                </a>
            @endforeach
        </div>

        <!-- Grille des Affiches / Événements -->
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($events as $index => $event)
                <div class="zine-card flex flex-col justify-between {{ $index % 2 == 0 ? 'rotate-[0.4deg]' : '-rotate-[0.4deg]' }}">
                    <div>
                        <!-- Zone Visuelle verrouillée à h-48 -->
                        <div class="relative h-48 w-full overflow-hidden border-b-4 border-[#1A1A1A]">
                            @if($event->cover_path)
                                <img src="{{ Storage::url($event->cover_path) }}" class="h-full w-full object-cover" alt="{{ $event->titre }}">
                            @else
                                <div class="h-full w-full bg-[#1A1A1A] flex flex-col items-center justify-center p-4 text-center">
                                    <span class="font-grunge-hero text-4xl text-[#F0EAD6] tracking-wider">EVENT//HUB</span>
                                    <span class="font-grunge-script text-2xl text-[#DC143C] -rotate-3">Live Session</span>
                                </div>
                            @endif
                        </div>

                        <!-- Bandeau Date séparé -->
                        <div class="bg-[#C5A945] text-[#1A1A1A] px-4 py-1.5 border-b-2 border-[#1A1A1A] flex justify-between items-center text-xs font-bold">
                            <span>📅 {{ $event->date->format('d.m.Y') }}</span>
                            <span>⏰ {{ $event->date->format('H:i') }}</span>
                        </div>

                        <!-- Contenu Texte -->
                        <div class="p-5">
                            <div class="flex flex-wrap gap-1.5 mb-3">
                                @foreach($event->categories as $c)
                                    <span class="text-[11px] font-bold uppercase bg-[#1A1A1A] text-[#C5A945] px-2 py-0.5">
                                        {{ $c->nom }}
                                    </span>
                                @endforeach
                            </div>

                            <h2 class="font-grunge-hero text-2xl leading-snug mb-2 text-[#1A1A1A]">
                                {{ $event->titre }}
                            </h2>

                            <p class="text-xs text-[#1A1A1A]/80">
                                📍 <strong>LIEU :</strong> {{ $event->lieu }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3 bg-[#1A1A1A] text-[#F0EAD6] flex justify-between items-center text-xs">
                        <span class="font-bold text-[#C5A945]">
                            [{{ $event->participants->count() }} INSCRIT(S)]
                        </span>
                        <a href="{{ route('events.show', $event) }}" class="uppercase font-bold text-[#F0EAD6] hover:text-[#DC143C] tracking-wider">
                            VOIR L'AFFICHE →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>