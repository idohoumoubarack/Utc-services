<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -ml-32 -mb-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            
            <!-- Colonne Texte -->
            <div data-aos="fade-right" data-aos-duration="800">
                <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                    Rejoignez-nous
                </span>
                
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mb-6 tracking-tight leading-[1.1]">
                    Vous êtes expert ? <br class="hidden md:block" />
                    <span class="text-academy-accent">Devenez mentor.</span>
                </h2>
                
                <p class="text-lg text-text-muted font-sans mb-8 leading-relaxed max-w-xl">
                    Nous recherchons constamment des professionnels passionnés pour rejoindre notre équipe pédagogique. Si vous avez de l'expérience terrain et l'envie de transmettre, nous voulons vous rencontrer.
                </p>

                <div class="space-y-4 mb-8">
                    <!-- Avantage 1 -->
                    <div class="flex items-start space-x-3 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent rounded-lg flex items-center justify-center shadow-sm group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-300">
                            <svg class="w-5 h-5 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300">Rémunération attractive</h4>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Tarifs compétitifs et paiements réguliers.</p>
                        </div>
                    </div>
                    
                    <!-- Avantage 2 -->
                    <div class="flex items-start space-x-3 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent rounded-lg flex items-center justify-center shadow-sm group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-300">
                            <svg class="w-5 h-5 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300">Flexibilité horaire</h4>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Enseignez selon votre disponibilité, en présentiel ou à distance.</p>
                        </div>
                    </div>
                    
                    <!-- Avantage 3 -->
                    <div class="flex items-start space-x-3 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent rounded-lg flex items-center justify-center shadow-sm group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-300">
                            <svg class="w-5 h-5 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300">Impact réel</h4>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Formez la prochaine génération de professionnels du numérique au Bénin.</p>
                        </div>
                    </div>
                </div>

                <!-- CTA Principal (Contraste AAA) -->
                <a href="{{ route('contact') }}" 
                   class="inline-flex items-center bg-academy-accent text-academy-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background group">
                    Postuler comme mentor
                    <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Colonne Visuelle -->
            <div class="relative" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <!-- Forme décorative en arrière-plan -->
                <div class="absolute inset-0 bg-academy-accent/10 rounded-3xl transform rotate-3 scale-[1.02]"></div>
                
                <img
                    src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&q=80"
                    alt="Mentor UTC-ACADEMY en formation"
                    class="relative rounded-3xl shadow-2xl shadow-academy-primary/10 w-full h-[500px] object-cover"
                    loading="lazy"
                    decoding="async"
                >

                <!-- Badge flottant (Animation fluide style Apple/Framer) -->
                <div class="absolute -top-6 -right-6 md:-top-8 md:-right-8 bg-surface p-5 md:p-6 rounded-2xl shadow-xl border border-border flex items-center space-x-3 floating">
                    <div class="w-12 h-12 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(252,215,11,0.3)] flex-shrink-0">
                        <svg class="w-6 h-6 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-display font-extrabold text-academy-primary leading-tight">12</div>
                        <div class="text-xs text-text-muted font-sans font-medium uppercase tracking-wider">Mentors actifs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>