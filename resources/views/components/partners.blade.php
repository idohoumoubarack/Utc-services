@props(['partners' => []])

<section class="py-20 bg-surface border-y border-border overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12 text-center" data-aos="fade-up">
        <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
            Ils nous font confiance
        </span>
        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mt-4 tracking-tight">
            Nos partenaires officiels
        </h2>
    </div>

    @if(!empty($partners))
        <!-- Conteneur du carrousel infini -->
        <div class="relative w-full">
            <!-- Masques de dégradé pour fondre les bords (pointer-events-none pour ne pas bloquer les clics) -->
            <div class="absolute left-0 top-0 bottom-0 w-24 md:w-32 bg-gradient-to-r from-surface to-transparent z-10 pointer-events-none"></div>
            <div class="absolute right-0 top-0 bottom-0 w-24 md:w-32 bg-gradient-to-l from-surface to-transparent z-10 pointer-events-none"></div>

            <!-- Utilisation de la classe .partners-scroll définie dans app.css pour une animation propre -->
            <div class="partners-scroll flex w-max">
                {{-- Bloc 1 --}}
                <div class="flex items-center space-x-16 px-8">
                    @foreach($partners as $partner)
                        <div class="flex items-center justify-center w-40 h-20 grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition-all duration-300">
                            @if(!empty($partner['url']) && $partner['url'] !== '#')
                                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center" aria-label="Visiter le site de {{ $partner['name'] }}">
                                    <img src="{{ $partner['logo'] }}" 
                                         alt="Logo de {{ $partner['name'] }}" 
                                         class="max-h-12 max-w-full object-contain" 
                                         loading="lazy" 
                                         width="160" 
                                         height="80">
                                </a>
                            @else
                                <img src="{{ $partner['logo'] }}" 
                                     alt="Logo de {{ $partner['name'] }}" 
                                     class="max-h-12 max-w-full object-contain" 
                                     loading="lazy" 
                                     width="160" 
                                     height="80">
                            @endif
                        </div>
                    @endforeach
                </div>
                
                {{-- Bloc 2 (Dupliqué pour l'effet infini sans coupure) --}}
                <div class="flex items-center space-x-16 px-8">
                    @foreach($partners as $partner)
                        <div class="flex items-center justify-center w-40 h-20 grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition-all duration-300">
                            @if(!empty($partner['url']) && $partner['url'] !== '#')
                                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center" aria-label="Visiter le site de {{ $partner['name'] }}">
                                    <img src="{{ $partner['logo'] }}" 
                                         alt="Logo de {{ $partner['name'] }}" 
                                         class="max-h-12 max-w-full object-contain" 
                                         loading="lazy" 
                                         width="160" 
                                         height="80">
                                </a>
                            @else
                                <img src="{{ $partner['logo'] }}" 
                                     alt="Logo de {{ $partner['name'] }}" 
                                     class="max-h-12 max-w-full object-contain" 
                                     loading="lazy" 
                                     width="160" 
                                     height="80">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        {{-- État vide (Règle 7 : UX) --}}
        <div class="max-w-7xl mx-auto px-4 text-center py-12">
            <p class="text-text-muted font-medium">Nos partenaires seront bientôt affichés ici.</p>
        </div>
    @endif
</section>