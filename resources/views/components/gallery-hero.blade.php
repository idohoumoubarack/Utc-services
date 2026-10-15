<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-academy-primary overflow-hidden">
    <!-- Éléments décoratifs : Gradient radial + Grille subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-academy-accent/10 via-transparent to-transparent pointer-events-none"></div>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Blobs d'ambiance -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up" data-aos-duration="800">
            
            <!-- Badge -->
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-accent text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Galerie & Réalisations
            </span>
            
            <!-- Titre Principal -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.1] mb-6 tracking-tight drop-shadow-sm">
                L'UTC-ACADEMY <br class="hidden md:block" />
                <span class="text-academy-accent">en images.</span>
            </h1>
            
            <!-- Sous-titre -->
            <p class="text-xl text-white/80 font-sans mb-12 max-w-2xl mx-auto leading-relaxed">
                Plongez au cœur de notre écosystème pédagogique. Découvrez l'ambiance de nos formations, l'énergie de nos événements et la fierté de nos diplômés.
            </p>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pt-8 border-t border-white/10">
                @foreach($stats as $index => $stat)
                    <div data-aos="fade-up" data-aos-delay="{{ min($index * 100, 400) }}">
                        <div class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_15px_rgba(252,215,11,0.2)]">
                            {{ $stat['value'] }}
                        </div>
                        <div class="text-sm text-white/60 font-sans font-medium uppercase tracking-wide">
                            {{ $stat['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>