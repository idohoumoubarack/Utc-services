<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-gradient-to-br from-primary via-primary-dark to-primary overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-accent/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-3xl -ml-20 -mb-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <span class="inline-block py-1 px-3 rounded-full bg-accent/20 text-accent text-xs font-bold uppercase tracking-wider mb-6">
                Galerie & Réalisations
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-tight mb-6 tracking-tight">
                L'UTC-ACADEMY <br>
                <span class="text-accent">en images.</span>
            </h1>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto leading-relaxed">
                Plongez au cœur de notre écosystème pédagogique. Découvrez l'ambiance de nos formations, l'énergie de nos événements et la fierté de nos diplômés.
            </p>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pt-8 border-t border-white/10">
                @foreach($stats as $index => $stat)
                    <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="text-3xl md:text-4xl font-display font-extrabold text-accent mb-1">{{ $stat['value'] }}</div>
                        <div class="text-sm text-gray-400">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
