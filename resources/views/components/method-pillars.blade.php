@props(['pillars'])

<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Nos Fondations
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight leading-tight">
                Les 5 piliers de notre méthode
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                Une approche holistique qui combine technique, humain et professionnalisme pour garantir votre réussite.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($pillars as $index => $pillar)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $title = $pillar['title'] ?? 'Pilier';
                    $description = $pillar['description'] ?? '';
                    $icon = $pillar['icon'] ?? 'M13 10V3L4 14h7v7l9-11h-7z';
                    $color = $pillar['color'] ?? 'bg-academy-primary';
                    
                    // Déterminer la couleur de l'icône selon le fond (Règle 9 : Contraste AAA)
                    // Si le fond est clair (academy-accent), l'icône doit être sombre
                    $iconColor = str_contains($color, 'accent') ? 'text-academy-primary' : 'text-white';
                @endphp

                <div 
                    class="group bg-surface rounded-2xl p-8 border border-border hover:border-academy-accent/50 hover:shadow-xl hover:shadow-academy-primary/5 hover:-translate-y-1 transition-all duration-500" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 400) }}"
                >
                    <!-- Numéro et icône -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 {{ $color }} rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(252,215,11,0.3)] transition-all duration-500">
                            <svg class="w-7 h-7 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                            </svg>
                        </div>
                        <span class="text-5xl font-display font-extrabold text-academy-primary/10 group-hover:text-academy-accent/20 transition-colors duration-500 select-none">
                            0{{ $index + 1 }}
                        </span>
                    </div>

                    <h3 class="text-2xl font-display font-bold text-academy-primary mb-4 group-hover:text-academy-accent transition-colors duration-300 tracking-tight">
                        {{ $title }}
                    </h3>
                    <p class="text-text-muted font-sans leading-relaxed">
                        {{ $description }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>