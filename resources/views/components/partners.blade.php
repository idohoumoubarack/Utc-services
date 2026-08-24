@props(['partners' => []])

<section class="py-20 bg-white border-y border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12 text-center" data-aos="fade-up">
        <span class="text-accent font-bold text-sm uppercase tracking-widest">Ils nous font confiance</span>
        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4">
            Nos partenaires officiels
        </h2>
    </div>

    @if(!empty($partners))
        <!-- Conteneur du carrousel infini -->
        <div class="relative w-full overflow-hidden">
            <!-- Masques de dégradé pour fondre les bords -->
            <div class="absolute left-0 top-0 bottom-0 w-32 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-32 bg-gradient-to-l from-white to-transparent z-10"></div>

            <div class="flex w-max animate-[scroll_30s_linear_infinite] hover:[animation-play-state:paused]">
                {{-- Bloc 1 --}}
                <div class="flex items-center space-x-20 px-10">
                    @foreach($partners as $partner)
                        <div class="flex items-center justify-center w-40 h-20 grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition-all duration-300 cursor-pointer">
                            @if($partner['url'] && $partner['url'] !== '#')
                                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center" aria-label="Visiter le site de {{ $partner['name'] }}">
                                    <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" class="max-h-16 max-w-full object-contain" loading="lazy">
                                </a>
                            @else
                                <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" class="max-h-16 max-w-full object-contain" loading="lazy">
                            @endif
                        </div>
                    @endforeach
                </div>
                
                {{-- Bloc 2 (Dupliqué pour l'effet infini) --}}
                <div class="flex items-center space-x-20 px-10">
                    @foreach($partners as $partner)
                        <div class="flex items-center justify-center w-40 h-20 grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition-all duration-300 cursor-pointer">
                            @if($partner['url'] && $partner['url'] !== '#')
                                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center" aria-label="Visiter le site de {{ $partner['name'] }}">
                                    <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" class="max-h-16 max-w-full object-contain" loading="lazy">
                                </a>
                            @else
                                <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" class="max-h-16 max-w-full object-contain" loading="lazy">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        {{-- État vide (Règle 7 : UX) --}}
        <div class="max-w-7xl mx-auto px-4 text-center py-12">
            <p class="text-gray-500 font-medium">Nos partenaires seront bientôt affichés ici.</p>
        </div>
    @endif
</section>

{{-- CSS pour l'animation du carrousel --}}
<style>
    @keyframes scroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
</style>