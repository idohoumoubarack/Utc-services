<section class="py-24 bg-surface overflow-hidden relative">
    <!-- Éléments décoratifs d'arrière-plan -->
    <div class="absolute top-20 left-0 w-72 h-72 bg-services-accent/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-0 w-96 h-96 bg-services-primary/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-20" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-primary text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Notre approche
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-services-primary mt-4 mb-6 tracking-tight">
                Notre processus de travail
            </h2>
            <p class="text-lg text-text-muted font-sans max-w-2xl mx-auto leading-relaxed">
                Une méthodologie agile et éprouvée pour garantir le succès et la qualité de vos projets.
            </p>
        </div>

        <div class="relative">
            {{-- Ligne de connexion Desktop (avec gradient subtil) --}}
            <div class="hidden lg:block absolute top-10 left-[12.5%] right-[12.5%] h-0.5 bg-gradient-to-r from-transparent via-border to-transparent"></div>
            
            {{-- Ligne de connexion Mobile --}}
            <div class="lg:hidden absolute top-0 bottom-0 left-8 w-0.5 bg-gradient-to-b from-transparent via-border to-transparent"></div>

            <div class="grid lg:grid-cols-4 gap-12 relative">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Consultation', 'desc' => 'Analyse approfondie de vos besoins, objectifs et contraintes techniques.', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
                        ['num' => '02', 'title' => 'Planification', 'desc' => 'Élaboration d\'une stratégie sur mesure et d\'une feuille de route claire.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                        ['num' => '03', 'title' => 'Réalisation', 'desc' => 'Exécution avec expertise, rigueur et points de contrôle réguliers.', 'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
                        ['num' => '04', 'title' => 'Livraison', 'desc' => 'Remise finale, formation et suivi post-projet pour garantir votre succès.', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z']
                    ];
                @endphp

                @foreach($steps as $index => $step)
                    <div class="group relative" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                        
                        {{-- Point sur la timeline (Desktop) --}}
                        <div class="absolute lg:top-5 lg:left-1/2 lg:-translate-x-1/2 w-20 h-20 bg-surface border-2 border-services-accent rounded-full flex items-center justify-center z-10 shadow-lg group-hover:scale-110 group-hover:border-services-secondary group-hover:shadow-[0_0_25px_rgba(31,200,200,0.3)] transition-all duration-500">
                            <span class="text-lg font-display font-extrabold text-services-primary group-hover:text-services-accent transition-colors duration-500">
                                {{ $step['num'] }}
                            </span>
                        </div>

                        {{-- Icône décorative au-dessus du point --}}
                        <div class="hidden lg:flex absolute lg:top-[-2.5rem] lg:left-1/2 lg:-translate-x-1/2 w-10 h-10 bg-services-primary/5 rounded-full items-center justify-center opacity-0 group-hover:opacity-100 -translate-y-2 group-hover:translate-y-0 transition-all duration-500">
                            <svg class="w-5 h-5 text-services-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"></path>
                            </svg>
                        </div>
                    
                        {{-- Contenu de l'étape --}}
                        <div class="lg:pt-28 pt-20 lg:text-center px-4 lg:px-0">
                            <h3 class="text-xl font-display font-bold text-services-primary mb-3 group-hover:text-services-secondary transition-colors duration-300">
                                {{ $step['title'] }}
                            </h3>
                            <p class="text-text-muted font-sans leading-relaxed">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>