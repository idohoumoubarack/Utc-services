<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-[#004A7A] overflow-hidden">
    <!-- Glow effects (Orange vif pour la cohérence Shine) -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#FE961C]/10 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            
            <!-- Colonne Texte -->
            <div data-aos="fade-right" data-aos-duration="800">
                <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-1.5 mb-8">
                    <span class="w-2 h-2 bg-[#FE961C] rounded-full animate-pulse"></span>
                    <span class="text-sm font-bold text-white">Cohorte 2026 - Inscriptions ouvertes</span>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.1] mb-6 tracking-tight drop-shadow-sm">
                    De l'idée à <br class="hidden md:block" />
                    <span class="text-[#FE961C]">l'impact.</span>
                </h1>

                <p class="text-xl text-white/80 font-sans mb-10 leading-relaxed max-w-lg">
                    L'incubateur dédié aux étudiants, jeunes diplômés et porteurs de projets digitaux du Bénin. Nous transformons vos concepts en startups viables.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- Bouton Principal (Contraste optimisé + Animation) -->
                    <a href="{{ route('shine.apply') }}" 
                       class="bg-[#FE961C] text-white px-8 py-4 rounded-xl font-display font-extrabold text-lg hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 text-center flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#004A7A] group">
                        Soumettre mon projet
                        <svg class="w-5 h-5 ml-2 inline-block transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    
                    <!-- Bouton Secondaire (Glassmorphism) -->
                    <a href="{{ route('shine.programs') }}" 
                       class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-white/20 hover:border-white/40 transition-all duration-300 text-center flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50">
                        Découvrir les programmes
                    </a>
                </div>
            </div>

            <!-- Colonne Visuelle -->
            <div class="relative hidden lg:block" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <!-- Forme décorative en arrière-plan -->
                <div class="absolute inset-0 bg-[#FE961C]/10 rounded-3xl transform rotate-3 scale-[1.02]"></div>
                
                <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1000&q=80" 
                     alt="Jeunes entrepreneurs en collaboration à UTC-SHINE" 
                     class="relative rounded-3xl shadow-2xl shadow-[#004A7A]/40 w-full h-[500px] object-cover border border-white/10"
                     loading="lazy"
                     decoding="async">

                <!-- Floating Badge (Animation fluide "floating" au lieu de "bounce" agressif) -->
                <div class="absolute -bottom-6 -left-6 md:-left-8 bg-white p-5 rounded-2xl shadow-xl border border-gray-100 flex items-center space-x-4 floating">
                    <div class="w-12 h-12 bg-[#FE961C] rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(254,150,28,0.3)] flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-[#004A7A] text-lg leading-tight">+40</div>
                        <div class="text-sm text-gray-500 font-sans font-medium">Startups incubées</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>