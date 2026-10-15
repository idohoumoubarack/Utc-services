<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -ml-32 -mb-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            
            <!-- Colonne Texte -->
            <div data-aos="fade-right" data-aos-duration="800">
                <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                    La Méthode UTC
                </span>
                
                <h2 class="text-4xl md:text-5xl font-display font-extrabold text-academy-primary mb-6 leading-[1.1] tracking-tight">
                    Nous ne faisons pas que théoriser. <br class="hidden md:block" />
                    <span class="text-academy-accent">Nous construisons.</span>
                </h2>
                
                <p class="text-lg text-text-muted font-sans mb-10 leading-relaxed max-w-xl">
                    Oubliez les cours magistraux ennuyeux. À l'UTC-ACADEMY, vous apprenez en réalisant de vrais projets pour de vrais clients, encadré par des mentors qui travaillent dans l'industrie.
                </p>

                <div class="space-y-8">
                    @php
                        $steps = [
                            ['title' => 'Apprentissage Ciblé', 'desc' => 'Des modules courts et intenses pour maîtriser les concepts clés sans perte de temps.'],
                            ['title' => 'Projets Réels', 'desc' => 'Application immédiate sur des cas pratiques et des projets de groupe en conditions réelles.'],
                            ['title' => 'Mentorat 1:1', 'desc' => 'Suivi personnalisé hebdomadaire pour débloquer les situations et progresser rapidement.'],
                            ['title' => 'Certification & Carrière', 'desc' => 'Préparation intensive aux entretiens et mise en relation directe avec notre réseau.']
                        ];
                    @endphp

                    @foreach($steps as $index => $step)
                        <div class="flex group">
                            <div class="flex-shrink-0 mr-5">
                                <!-- Numéro avec contraste AAA et glow subtil -->
                                <div class="w-10 h-10 rounded-full bg-academy-accent flex items-center justify-center text-academy-primary font-display font-extrabold text-lg shadow-[0_0_15px_rgba(252,215,11,0.3)] group-hover:scale-110 transition-transform duration-500">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div class="pt-1">
                                <h4 class="text-xl font-display font-bold text-academy-primary mb-1.5 group-hover:text-academy-accent transition-colors duration-300">
                                    {{ $step['title'] }}
                                </h4>
                                <p class="text-text-muted font-sans leading-relaxed">
                                    {{ $step['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Colonne Visuelle -->
            <div class="relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <!-- Forme décorative en arrière-plan -->
                <div class="absolute inset-0 bg-academy-accent/10 rounded-3xl transform rotate-3 scale-[1.02]"></div>
                
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=80" 
                     alt="Étudiants UTC-ACADEMY en collaboration sur un projet" 
                     class="relative rounded-3xl shadow-2xl shadow-academy-primary/10 w-full h-[500px] lg:h-[600px] object-cover"
                     loading="lazy">

                <!-- Badge flottant (Animation 'floating' fluide, pas de bounce agressif) -->
                <div class="absolute -bottom-6 -left-6 md:-left-8 bg-surface p-5 md:p-6 rounded-2xl shadow-xl border border-border flex items-center space-x-4 floating">
                    <div class="w-12 h-12 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(252,215,11,0.3)] flex-shrink-0">
                        <svg class="w-6 h-6 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-academy-primary text-lg leading-tight">100% Pratique</div>
                        <div class="text-sm text-text-muted font-sans font-medium">Garantie compétences</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>