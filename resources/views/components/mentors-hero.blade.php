<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-academy-primary overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Blobs d'ambiance -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-academy-accent/10 rounded-full blur-[150px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up" data-aos-duration="800">
            
            <!-- Badge -->
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Nos Mentors
            </span>
            
            <!-- Titre Principal -->
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.1] mb-6 tracking-tight drop-shadow-sm">
                Apprenez avec ceux <br class="hidden md:block" />
                <span class="text-academy-accent">qui font.</span>
            </h1>
            
            <!-- Sous-titre -->
            <p class="text-xl text-white/80 font-sans mb-12 max-w-2xl mx-auto leading-relaxed">
                Nos formateurs ne sont pas des théoriciens. Ce sont des professionnels actifs dans l'industrie, qui partagent leur expérience terrain avec vous chaque jour.
            </p>

            @php
                // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs sur les collections vides
                $mentorsCount = $mentors->count() ?? 0;
                $totalExperience = $mentors->sum('years_experience') ?? 0;
                $totalProjects = 500; // Peut être rendu dynamique plus tard si stocké en BDD
                $totalStudents = 850; // Peut être rendu dynamique plus tard si stocké en BDD
            @endphp

            <!-- Stats clés -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pt-8 border-t border-white/10" data-aos="fade-up" data-aos-delay="200">
                <div class="group">
                    <div class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_15px_rgba(252,215,11,0.2)] group-hover:scale-105 transition-transform duration-300">
                        {{ $mentorsCount }}
                    </div>
                    <div class="text-sm text-white/60 font-sans font-medium uppercase tracking-wide">
                        Mentors experts
                    </div>
                </div>
                <div class="group">
                    <div class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_15px_rgba(252,215,11,0.2)] group-hover:scale-105 transition-transform duration-300">
                        {{ $totalExperience }}<span class="text-academy-accent/60">+</span>
                    </div>
                    <div class="text-sm text-white/60 font-sans font-medium uppercase tracking-wide">
                        Années d'expérience
                    </div>
                </div>
                <div class="group">
                    <div class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_15px_rgba(252,215,11,0.2)] group-hover:scale-105 transition-transform duration-300">
                        {{ $totalProjects }}<span class="text-academy-accent/60">+</span>
                    </div>
                    <div class="text-sm text-white/60 font-sans font-medium uppercase tracking-wide">
                        Projets réalisés
                    </div>
                </div>
                <div class="group">
                    <div class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_15px_rgba(252,215,11,0.2)] group-hover:scale-105 transition-transform duration-300">
                        {{ $totalStudents }}<span class="text-academy-accent/60">+</span>
                    </div>
                    <div class="text-sm text-white/60 font-sans font-medium uppercase tracking-wide">
                        Apprenants formés
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>