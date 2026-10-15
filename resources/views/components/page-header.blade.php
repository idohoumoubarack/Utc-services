@props([
    'title', 
    'subtitle', 
    'breadcrumb' => true
])

<section class="bg-services-primary relative py-24 md:py-32 overflow-hidden">
    <!-- Éléments décoratifs d'arrière-plan (Nouvelle palette) -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-services-accent/10 rounded-full blur-[100px] -mr-20 -mt-20 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-services-secondary/10 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>
    
    <!-- Grille décorative subtile -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        
        @if($breadcrumb)
            <!-- Fil d'Ariane (Accessibilité & UX) -->
            <nav class="flex justify-center items-center space-x-2 text-sm font-sans mb-8" aria-label="Breadcrumb" data-aos="fade-down" data-aos-delay="100">
                <a href="{{ route('home') }}" class="text-white/60 hover:text-services-accent transition-colors duration-300 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Accueil
                </a>
                <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-services-accent font-bold uppercase tracking-wider text-xs">{{ $title }}</span>
            </nav>
        @endif

        <!-- Titre Principal -->
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white mb-6 tracking-tight leading-tight" data-aos="fade-up" data-aos-delay="150">
            {{ $title }}
        </h1>
        
        <!-- Sous-titre -->
        <p class="text-lg md:text-xl text-white/80 font-sans max-w-3xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="250">
            {{ $subtitle }}
        </p>
    </div>
</section>