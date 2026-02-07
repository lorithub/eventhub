<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Oswald:wght@700&family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">

<style>
    :root {
        --paper: #F0EAD6;
        --ink: #1A1A1A;
        --crimson: #DC143C;
        --gold: #C5A945;
    }

    body {
        background-color: var(--paper) !important;
        color: var(--ink) !important;
        font-family: 'Roboto Mono', monospace;
        /* Texture papier + trame halftone + léger circuit imprimé fantôme */
        background-image: 
            radial-gradient(rgba(26, 26, 26, 0.08) 1px, transparent 0),
            linear-gradient(90deg, rgba(26, 26, 26, 0.03) 1px, transparent 1px),
            linear-gradient(rgba(26, 26, 26, 0.03) 1px, transparent 1px);
        background-size: 16px 16px, 64px 64px, 64px 64px;
    }

    .font-grunge-hero {
        font-family: 'Oswald', Impact, sans-serif;
        text-transform: uppercase;
        letter-spacing: -0.02em;
    }

    .font-grunge-script {
        font-family: 'Caveat', cursive;
    }

    .font-grunge-mono {
        font-family: 'Roboto Mono', monospace;
    }

    /* Carte style collage découpé avec ombre brute et micro-rotation */
    .zine-card {
        background-color: #FAF6EA;
        border: 3px solid var(--ink);
        box-shadow: 6px 6px 0px var(--ink);
        transition: transform 0.12s steps(2), box-shadow 0.12s steps(2);
    }

    .zine-card:hover {
        transform: translate(-3px, -3px) rotate(-0.8deg);
        box-shadow: 9px 9px 0px var(--crimson);
    }

    /* Bouton punk/zine brut */
    .zine-btn {
        background-color: var(--crimson);
        color: #F0EAD6;
        border: 2px solid var(--ink);
        box-shadow: 4px 4px 0px var(--ink);
        font-family: 'Oswald', sans-serif;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        transition: transform 0.08s steps(2);
    }

    .zine-btn:hover {
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0px var(--ink);
    }

    /* Effet de léger tremblement stop-motion au survol */
    @keyframes jitter {
        0%, 100% { transform: translate(0, 0) rotate(-1deg); }
        25% { transform: translate(-1px, 1px) rotate(-1.5deg); }
        50% { transform: translate(1px, -1px) rotate(-0.5deg); }
        75% { transform: translate(-1px, -1px) rotate(-1.2deg); }
    }

    .zine-stamp:hover {
        animation: jitter 0.25s infinite;
    }

    /* Trame halftone sur les images */
    .halftone-img {
        filter: contrast(1.15) saturate(1.1);
        border-bottom: 3px solid var(--ink);
    }
</style>

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Contenu -->
            <main>
                {{ $slot }}
            </main>
            <footer class="mt-16 bg-[#1A1A1A] text-[#F0EAD6] border-t-4 border-[#DC143C]">
                <div class="max-w-6xl mx-auto px-4 py-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div>
                        
                        <p class="font-grunge-mono text-xs text-[#F0EAD6]/70 mt-2">
                            Plateforme d'événements
                        </p>
                    </div>

                    <div class="text-xs font-grunge-mono text-right">
                        <span class="text-[#C5A945] font-bold">built by hoolie (@lorithub)</span><br>
                        <span class="text-[#F0EAD6]/60">Cotonou, Bénin • 2026</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
