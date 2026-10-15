<section class="relative pt-32 pb-12 lg:pt-40 lg:pb-20 bg-[#004A7A] overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Glow effects (Orange vif pour la cohérence Shine) -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#FE961C]/10 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up" data-aos-duration="800">
        
        <!-- Breadcrumb avec accessibilité WCAG -->
        <nav class="flex justify-center items-center space-x-2 text-sm text-white/60 mb-8" aria-label="Fil d'Ariane">
            <a href="{{ route('shine') }}" class="hover:text-[#FE961C] transition-colors duration-300 font-medium">Accueil</a>
            <svg class="w-4 h-4 text-white/40" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-[#FE961C] font-semibold" aria-current="page">Candidature</span>
        </nav>

        <!-- Titre Principal avec mise en valeur -->
        <h1 class="text-4xl md:text-5xl font-display font-extrabold text-white leading-[1.1] mb-4 tracking-tight drop-shadow-sm">
            Postule pour la <br class="hidden md:block" />
            <span class="text-[#FE961C]">Cohorte 2026</span>
        </h1>
        
        <!-- Sous-titre -->
        <p class="text-lg md:text-xl text-white/80 font-sans max-w-2xl mx-auto leading-relaxed">
            Remplis ce formulaire en 5 minutes. Nous cherchons des fondateurs motivés, pas des idées parfaites.
        </p>
    </div>
</section>