@props(['caseStudy'])

<section class="py-24 bg-surface relative overflow-hidden">
    <!-- Élément décoratif subtil -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-services-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Étude de cas
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-services-primary tracking-tight">
                Résultats concrets
            </h2>
        </div>

        {{-- Carte principale de l'étude de cas --}}
        <div class="bg-background rounded-3xl overflow-hidden border border-border shadow-sm hover:shadow-xl transition-shadow duration-500" data-aos="fade-up">
            <div class="grid lg:grid-cols-2">
                
                <!-- Image avec overlay -->
                <div class="relative h-64 lg:h-auto min-h-[400px]">
                    <img src="{{ $caseStudy['image'] }}" 
                         alt="Étude de cas : projet {{ $caseStudy['client'] }}" 
                         class="absolute inset-0 w-full h-full object-cover">
                    
                    <!-- Overlay dégradé pour lisibilité du badge -->
                    <div class="absolute inset-0 bg-gradient-to-t from-services-primary/40 via-transparent to-transparent"></div>
                    
                    {{-- Badge Secteur (Contraste AAA : Turquoise + Bleu Foncé) --}}
                    <div class="absolute top-6 left-6">
                        <span class="inline-flex items-center bg-services-accent text-services-primary px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg">
                            {{ $caseStudy['sector'] }}
                        </span>
                    </div>
                </div>
                
                <!-- Contenu -->
                <div class="p-8 lg:p-12 flex flex-col">
                    <h3 class="text-2xl md:text-3xl font-display font-extrabold text-services-primary mb-8 tracking-tight">
                        {{ $caseStudy['client'] }}
                    </h3>
                    
                    {{-- Défi & Solution --}}
                    <div class="space-y-6 mb-8 flex-grow">
                        <div>
                            <div class="inline-flex items-center text-xs font-bold text-services-accent uppercase tracking-wider mb-2">
                                <span class="w-6 h-0.5 bg-services-accent mr-2"></span>
                                Défi
                            </div>
                            <p class="text-text font-sans text-sm leading-relaxed">
                                {{ $caseStudy['challenge'] }}
                            </p>
                        </div>
                        <div>
                            <div class="inline-flex items-center text-xs font-bold text-services-accent uppercase tracking-wider mb-2">
                                <span class="w-6 h-0.5 bg-services-accent mr-2"></span>
                                Solution
                            </div>
                            <p class="text-text font-sans text-sm leading-relaxed">
                                {{ $caseStudy['solution'] }}
                            </p>
                        </div>
                    </div>

                    {{-- Résultats chiffrés --}}
                    <div class="grid grid-cols-2 gap-4 py-6 border-t border-border">
                        @foreach($caseStudy['results'] as $result)
                            <div>
                                <div class="text-2xl md:text-3xl font-display font-extrabold text-services-primary tracking-tight">
                                    {{ $result['metric'] }}
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider mt-1">
                                    {{ $result['label'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Témoignage --}}
                    <div class="pt-6 border-t border-border mt-auto">
                        <svg class="w-8 h-8 text-services-accent/40 mb-3" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017Z"/>
                        </svg>
                        <p class="text-text font-sans italic leading-relaxed mb-4">
                            "{{ $caseStudy['quote'] }}"
                        </p>
                        <div class="text-sm font-display font-bold text-services-primary">
                            — {{ $caseStudy['author'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>