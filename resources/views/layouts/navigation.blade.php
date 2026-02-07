<nav class="bg-[#1A1A1A] text-[#F0EAD6] border-b-4 border-[#DC143C] sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('events.index') }}" class="font-grunge-hero text-3xl tracking-tight text-[#F0EAD6] bg-[#DC143C] px-3 py-0.5 -rotate-2 border-2 border-[#F0EAD6] zine-stamp">
                    EVENTHUB // ZINE
                </a>
                <a href="{{ route('events.index') }}" class="font-grunge-mono text-xs uppercase tracking-widest hover:text-[#C5A945]">
                    [Tous les événements]
                </a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <span class="hidden sm:inline font-grunge-mono text-xs text-[#C5A945] border border-[#C5A945] px-2 py-1">
                        USER: {{ strtoupper(Auth::user()->name) }}
                    </span>
                    <a href="{{ route('profile.edit') }}" class="text-xs uppercase hover:text-[#DC143C]">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs uppercase bg-[#DC143C] text-[#F0EAD6] px-2.5 py-1 font-bold hover:bg-red-700">
                            Sortir ✕
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs uppercase hover:text-[#C5A945]">Connexion</a>
                    <a href="{{ route('register') }}" class="text-xs uppercase bg-[#DC143C] text-[#F0EAD6] px-3 py-1.5 font-bold">Inscription</a>
                @endauth
            </div>
        </div>
    </div>
</nav>