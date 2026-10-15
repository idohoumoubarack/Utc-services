@props(['timeline'])

<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/3 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-academy-primary/5 rounded-full blur-[100px] -ml-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Votre Parcours
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight leading-tight">
                De l'inscription à l'emploi
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                Un accompagnement structuré sur 6 mois, conçu pour vous rendre opérationnel rapidement.
            </p>
        </div>

        <div class="relative max-w-4xl mx-auto">
            <!-- Ligne verticale (desktop) - Dégradé élégant -->
            <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-gradient-to-b from-academy-accent/30 via-academy-primary/20 to-transparent -translate-x-1/2"></div>
            <!-- Ligne verticale (mobile) -->
            <div class="lg:hidden absolute left-8 top-0 bottom-0 w-0.5 bg-gradient-to-b from-academy-accent/30 via-academy-primary/20 to-transparent"></div>

            <div class="space-y-12 lg:space-y-24">
                @foreach($timeline as $index => $step)
                    @php
                        // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                        $title = $step['title'] ?? 'Étape';
                        $description = $step['description'] ?? '';
                        $week = $step['week'] ?? '';
                        $icon = $step['icon'] ?? 'M13 10V3L4 14h7v7l9-11h-7z';
                        $isEven = $index % 2 === 0;
                    @endphp

                    <div 
                        class="relative group" 
                        data-aos="fade-up" 
                        data-aos-delay="{{ min($index * 100, 400) }}"
                    >
                        <!-- Point sur la timeline (Contraste AAA : Fond doré + Icône bleu ardoise) -->
                        <div class="absolute left-8 lg:left-1/2 lg:-translate-x-1/2 w-16 h-16 bg-academy-accent border-4 border-surface rounded-full flex items-center justify-center z-10 shadow-[0_0_20px_rgba(252,215,11,0.3)] group-hover:scale-110 group-hover:shadow-[0_0_30px_rgba(252,215,11,0.5)] transition-all duration-500">
                            <svg class="w-7 h-7 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                            </svg>
                        </div>

                        <!-- Contenu -->
                        <div class="lg:grid lg:grid-cols-2 lg:gap-16">
                            <div class="{{ $isEven ? 'lg:text-right lg:pr-16 lg:col-start-1' : 'lg:pl-16 lg:col-start-2' }} pl-24 lg:pl-0 pt-4 lg:pt-0">
                                <!-- Badge Semaine (Contraste AAA) -->
                                <div class="inline-block px-3 py-1.5 bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider rounded-full mb-3 border border-academy-accent/20">
                                    {{ $week }}
                                </div>
                                
                                <!-- Titre -->
                                <h3 class="text-2xl font-display font-bold text-academy-primary mb-3 tracking-tight group-hover:text-academy-accent transition-colors duration-300">
                                    {{ $title }}
                                </h3>
                                
                                <!-- Description -->
                                <p class="text-text-muted font-sans leading-relaxed">
                                    {{ $description }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>