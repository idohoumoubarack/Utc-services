<section class="py-24 bg-background overflow-hidden relative">
    <!-- Éléments décoratifs d'arrière-plan subtils -->
    <div class="absolute top-1/2 left-0 w-96 h-96 bg-services-accent/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-1/2 right-0 w-96 h-96 bg-services-primary/5 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Notre Écosystème
            </span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mt-4 tracking-tight">
                Des prestations spécialisées par pôle
            </h2>
            <p class="text-text-muted font-sans mt-4 max-w-2xl mx-auto leading-relaxed text-lg">
                UTC-SERVICES s'appuie sur deux structures dédiées pour répondre à des besoins spécifiques de formation et d'innovation.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- UTC-ACADEMY (Carte Sombre) -->
            <div class="relative bg-services-primary rounded-3xl p-8 md:p-10 text-white overflow-hidden group hover:shadow-2xl hover:shadow-services-primary/20 transition-all duration-500" data-aos="fade-right">
                <!-- Glow effect -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-services-accent/10 rounded-full blur-3xl -mr-16 -mt-16 group-hover:bg-services-accent/20 transition-all duration-700"></div>
                
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-14 h-14 bg-services-accent rounded-xl flex items-center justify-center mb-6 shadow-[0_0_20px_rgba(31,200,200,0.3)]">
                        <svg class="w-7 h-7 text-services-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold mb-4">UTC-ACADEMY</h3>
                    <p class="text-white/80 font-sans mb-8 leading-relaxed flex-grow">
                        Le pôle éducatif dédié à la montée en compétences numériques. Formations intensives, camps de vacances et programmes de reconversion pour les talents de demain.
                    </p>
                    <a href="{{ route('academy.index') }}" class="inline-flex items-center justify-center w-fit bg-services-accent text-services-primary px-6 py-3 rounded-xl font-display font-bold hover:bg-services-accent-light hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-services-primary group/btn">
                        Découvrir les formations
                        <svg class="w-5 h-5 ml-2 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- UTC-SHINE (Carte Claire) -->
            <div class="relative bg-surface rounded-3xl p-8 md:p-10 border border-border overflow-hidden group hover:border-services-accent/50 hover:shadow-xl transition-all duration-500" data-aos="fade-left">
                <!-- Glow effect -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-services-primary/5 rounded-full blur-3xl -mr-16 -mt-16 group-hover:bg-services-primary/10 transition-all duration-700"></div>
                
                <div class="relative z-10 flex flex-col h-full">
                    <div class="w-14 h-14 bg-services-primary rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-7 h-7 text-services-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-services-primary mb-4">UTC-SHINE</h3>
                    <p class="text-text-muted font-sans mb-8 leading-relaxed flex-grow">
                        Le pôle incubation et innovation. Nous accompagnons les porteurs de projets de l'idéation au lancement, en fournissant mentorat, ressources et réseau.
                    </p>
                    <a href="{{ route('shine') }}" class="inline-flex items-center justify-center w-fit bg-services-primary text-white px-6 py-3 rounded-xl font-display font-bold hover:bg-services-primary-dark hover:shadow-lg hover:shadow-services-primary/20 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-primary focus:ring-offset-2 group/btn">
                        Soumettre un projet
                        <svg class="w-5 h-5 ml-2 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>