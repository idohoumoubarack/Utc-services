<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-gradient-to-br from-primary via-primary-dark to-primary overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-accent/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-3xl -ml-20 -mb-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <span class="inline-block py-1 px-3 rounded-full bg-accent/20 text-accent text-xs font-bold uppercase tracking-wider mb-6">
                Nos Mentors
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-tight mb-6 tracking-tight">
                Apprenez avec ceux <br>
                <span class="text-accent">qui font.</span>
            </h1>
            <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto leading-relaxed">
                Nos formateurs ne sont pas des théoriciens. Ce sont des professionnels actifs dans l'industrie, qui partagent leur expérience terrain avec vous chaque jour.
            </p>

            @php
                // Calcul des statistiques dynamiques depuis la collection $mentors
                $mentorsCount = $mentors->count();
                $totalExperience = $mentors->sum('years_experience');
                $totalProjects = 500; // Peut être rendu dynamique plus tard si stocké en BDD
                $totalStudents = 850; // Peut être rendu dynamique plus tard si stocké en BDD
            @endphp

            <!-- Stats clés -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pt-8 border-t border-white/10">
                <div>
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-accent mb-1">
                        {{ $mentorsCount }}
                    </div>
                    <div class="text-sm text-gray-400">Mentors experts</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-accent mb-1">
                        {{ $totalExperience }}+
                    </div>
                    <div class="text-sm text-gray-400">Années d'expérience</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-accent mb-1">
                        {{ $totalProjects }}+
                    </div>
                    <div class="text-sm text-gray-400">Projets réalisés</div>
                </div>
                <div>
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-accent mb-1">
                        {{ $totalStudents }}+
                    </div>
                    <div class="text-sm text-gray-400">Apprenants formés</div>
                </div>
            </div>
        </div>
    </div>
</section>
