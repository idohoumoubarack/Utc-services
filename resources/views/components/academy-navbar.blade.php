@php
    // Définition des liens de navigation de l'Academy
    $navLinks = [
        ['name' => 'Accueil', 'route' => 'academy', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        /* ['name' => 'Formations', 'route' => 'academy.catalog', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['name' => 'Méthode', 'route' => 'academy.method', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
        ['name' => 'Mentors', 'route' => 'academy.mentors', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['name' => 'Réussites', 'route' => 'academy.success', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
        ['name' => 'Passerelle', 'route' => 'academy.kids', 'icon' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['name' => 'Galerie', 'route' => 'academy.gallery', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['name' => 'Entreprises', 'route' => 'academy.b2b', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'], */
    ];
@endphp

{{--
    Sticky Sub-Nav :
    top-20 (80px) pour se placer exactement sous la navbar principale (h-20).
    z-40 pour passer au-dessus du contenu mais sous la navbar principale (z-50).
--}}
<nav class="sticky top-20 z-40 bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm" aria-label="Navigation UTC-ACADEMY">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center overflow-x-auto no-scrollbar snap-x -mb-px">

            @foreach($navLinks as $link)
                @php
                    // Détection de la route active (supporte les routes imbriquées)
                    $isActive = request()->routeIs($link['route']) || request()->routeIs($link['route'] . '.*');
                @endphp

                <a
                    href="{{ route($link['route']) }}"
                    class="flex items-center space-x-2 px-4 py-4 text-sm font-semibold whitespace-nowrap snap-center transition-all duration-300 border-b-2 relative group"
                    :class="{
                        'text-primary border-accent': {{ $isActive ? 'true' : 'false' }},
                        'text-gray-500 border-transparent hover:text-primary hover:border-gray-200': {{ $isActive ? 'false' : 'true' }}
                    }"
                    aria-current="{{ $isActive ? 'page' : 'false' }}"
                >
                    {{-- Icône (optionnelle, ajoutée pour le côté premium) --}}
                    <svg class="w-4 h-4 {{ $isActive ? 'text-accent' : 'text-gray-400 group-hover:text-primary' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"></path>
                    </svg>

                    <span>{{ $link['name'] }}</span>
                </a>
            @endforeach

        </div>
    </div>
</nav>

{{-- CSS pour masquer la scrollbar tout en gardant le scroll (Standard 2026) --}}
<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
