@props(['partners' => []])

@if(!empty($partners))
<section class="py-16 bg-surface border-y border-border overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
        <p class="text-center text-sm font-bold text-text-muted uppercase tracking-widest">
            Ils nous font confiance
        </p>
    </div>
    
    <div class="relative w-full">
        <!-- Masques de dégradé pour fondre les bords (Effet Premium) -->
        <div class="absolute left-0 top-0 bottom-0 w-24 md:w-40 bg-gradient-to-r from-surface to-transparent z-10 pointer-events-none"></div>
        <div class="absolute right-0 top-0 bottom-0 w-24 md:w-40 bg-gradient-to-l from-surface to-transparent z-10 pointer-events-none"></div>

        <!-- Carrousel infini (Utilise la classe .partners-scroll définie dans app.css) -->
        <div class="partners-scroll flex w-max">
            {{-- On double les partenaires pour créer l'effet de boucle infinie fluide --}}
            @foreach(array_merge($partners, $partners) as $partner)
                <div class="flex-shrink-0 flex items-center justify-center w-44 md:w-52 h-20 md:h-24 bg-background rounded-xl border border-border p-4 md:p-6 grayscale hover:grayscale-0 hover:border-services-accent/30 hover:shadow-sm transition-all duration-300 mx-3">
                    @if(!empty($partner['url']) && $partner['url'] !== '#')
                        <a href="{{ $partner['url'] }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="w-full h-full flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-surface"
                           aria-label="Visiter le site web de {{ $partner['name'] }}">
                            <img src="{{ $partner['logo'] }}" 
                                 alt="Logo de {{ $partner['name'] }}" 
                                 class="max-h-10 md:max-h-12 max-w-full object-contain" 
                                 loading="lazy"
                                 width="160" 
                                 height="64">
                        </a>
                    @else
                        <img src="{{ $partner['logo'] }}" 
                             alt="Logo de {{ $partner['name'] }}" 
                             class="max-h-10 md:max-h-12 max-w-full object-contain" 
                             loading="lazy"
                             width="160" 
                             height="64">
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif