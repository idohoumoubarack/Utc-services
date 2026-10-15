@props(['programs'])

<section id="programmes" class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/3 left-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -ml-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Nos Ateliers
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight leading-tight">
                Apprendre en s'amusant
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                Des parcours adaptés à chaque tranche d'âge pour éveiller la curiosité et développer la logique numérique.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($programs as $index => $program)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $title = $program['title'] ?? 'Atelier';
                    $desc = $program['desc'] ?? 'Description de l\'atelier.';
                    $age = $program['age'] ?? '8-16 ans';
                    $color = $program['color'] ?? 'bg-academy-primary';
                    $icon = $program['icon'] ?? 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z';
                    
                    // Déterminer la couleur de l'icône selon le fond (Règle 9 : Contraste AAA)
                    // Si le fond est clair (ex: contient 'accent'), l'icône doit être sombre
                    $iconColor = str_contains($color, 'accent') ? 'text-academy-primary' : 'text-white';
                @endphp

                <article 
                    class="group relative bg-surface rounded-3xl p-8 border border-border hover:border-academy-accent/50 hover:shadow-xl hover:shadow-academy-primary/5 hover:-translate-y-1 transition-all duration-500 overflow-hidden" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 300) }}"
                    role="article"
                    aria-label="Atelier : {{ $title }}"
                >
                    <!-- Badge âge (Contraste AAA) -->
                    <div class="absolute top-6 right-6">
                        <span class="px-3 py-1.5 bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider rounded-full border border-academy-accent/20">
                            {{ $age }}
                        </span>
                    </div>

                    <!-- Icône avec glow au hover -->
                    <div class="w-16 h-16 {{ $color }} rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-500">
                        <svg class="w-8 h-8 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-display font-bold text-academy-primary mb-4 group-hover:text-academy-accent transition-colors duration-300 tracking-tight">
                        {{ $title }}
                    </h3>
                    
                    <p class="text-text-muted font-sans leading-relaxed mb-8">
                        {{ $desc }}
                    </p>

                    <!-- Lien d'action avec accessibilité -->
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center text-academy-primary font-display font-bold group-hover:text-academy-accent transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface rounded-lg">
                        Réserver une place
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>