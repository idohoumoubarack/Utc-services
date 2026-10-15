@props(['comparison'])

<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Pourquoi nous choisir
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight leading-tight">
                UTC-ACADEMY vs Centres classiques
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                La différence est claire. Nous ne formons pas des diplômés, nous formons des professionnels.
            </p>
        </div>

        <div class="max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-surface rounded-3xl shadow-xl shadow-academy-primary/5 border border-border overflow-hidden">
                
                <!-- En-tête du tableau -->
                <div class="grid grid-cols-3 bg-academy-primary text-white">
                    <div class="p-6 font-display font-bold text-lg">Critères</div>
                    <div class="p-6 font-display font-bold text-lg text-center bg-academy-accent/10 border-x border-white/10">
                        <span class="text-academy-accent">UTC-ACADEMY</span>
                    </div>
                    <div class="p-6 font-display font-bold text-lg text-center text-white/50">Autres centres</div>
                </div>

                <!-- Lignes du tableau -->
                @foreach($comparison['utc'] as $criterion => $utcValue)
                    @php
                        // ✅ SÉCURITÉ (Règle 17) : Fallback pour éviter les erreurs
                        $otherValue = $comparison['others'][$criterion] ?? '—';
                    @endphp

                    <div class="grid grid-cols-3 border-b border-border last:border-0 transition-colors duration-300 hover:bg-academy-accent/5 group">
                        
                        <!-- Colonne Critère -->
                        <div class="p-6 font-semibold text-academy-primary flex items-center">
                            {{ $criterion }}
                        </div>
                        
                        <!-- Colonne UTC-ACADEMY (Mise en avant) -->
                        <div class="p-6 text-center bg-academy-accent/5 border-x border-border group-hover:bg-academy-accent/10 transition-colors duration-300 flex items-center justify-center">
                            <span class="inline-flex items-center px-3 py-1.5 bg-academy-accent text-academy-primary text-sm font-bold rounded-full shadow-sm">
                                {{ $utcValue }}
                            </span>
                        </div>
                        
                        <!-- Colonne Autres centres -->
                        <div class="p-6 text-center text-text-muted font-sans flex items-center justify-center">
                            {{ $otherValue }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>