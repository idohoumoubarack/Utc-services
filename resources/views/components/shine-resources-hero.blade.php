<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-[#004A7A] border-b border-white/10 overflow-hidden">
    <!-- Élément décoratif subtil (Glow d'ambiance pour un rendu premium sur fond bleu) -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#FE961C]/10 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>
    
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up" data-aos-duration="800">
        
        <!-- Breadcrumb avec accessibilité WCAG -->
        <nav class="flex justify-center items-center space-x-2 text-sm text-white/60 mb-8" aria-label="Fil d'Ariane">
            <a href="{{ route('shine') }}" class="hover:text-[#FE961C] transition-colors duration-300 font-medium">Accueil</a>
            <svg class="w-4 h-4 text-white/40" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-[#FE961C] font-semibold" aria-current="page">Ressources & Blog</span>
        </nav>

        <!-- Titre Principal avec mise en valeur -->
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.1] mb-6 tracking-tight drop-shadow-sm">
            Le savoir pour <br class="hidden md:block" />
            <span class="text-[#FE961C]">entreprendre.</span>
        </h1>
        
        <!-- Sous-titre -->
        <p class="text-xl text-white/80 font-sans max-w-2xl mx-auto leading-relaxed">
            Guides pratiques, retours d'expérience et analyses pour bâtir la prochaine grande startup africaine. Écrit par des fondateurs, pour des fondateurs.
        </p>
    </div>
</section>