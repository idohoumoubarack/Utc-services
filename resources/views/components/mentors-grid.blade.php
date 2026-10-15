@props(['mentors', 'specialties'])

<section class="py-24 bg-background relative overflow-hidden" x-data="{ activeFilter: 'all' }">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/3 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                L'Équipe
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight leading-tight">
                Rencontrez nos mentors
            </h2>
            <p class="text-lg text-text-muted font-sans max-w-2xl mx-auto leading-relaxed">
                Des professionnels passionnés, sélectionnés pour leur expertise et leur capacité à transmettre.
            </p>
        </div>

        <!-- Filtres par spécialité -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up" data-aos-delay="100">
            @foreach($specialties as $key => $label)
                <button
                    @click="activeFilter = '{{ $key }}'"
                    :class="activeFilter === '{{ $key }}' 
                        ? 'bg-academy-primary text-white shadow-lg shadow-academy-primary/20' 
                        : 'bg-surface text-text-muted hover:bg-academy-primary/5 hover:text-academy-primary border border-border'"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                    :aria-pressed="activeFilter === '{{ $key }}' ? 'true' : 'false'"
                    aria-label="Filtrer par : {{ $label }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Grille de mentors -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($mentors as $index => $mentor)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $name = $mentor['name'] ?? 'Mentor';
                    $role = $mentor['role'] ?? 'Formateur';
                    $image = $mentor['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop';
                    $specialty = $mentor['specialty'] ?? 'all';
                    $specialtyLabel = $mentor['specialtyLabel'] ?? 'Expert';
                    $quote = $mentor['quote'] ?? 'Passionné par la transmission.';
                    $experience = $mentor['experience'] ?? '—';
                    $projects = $mentor['projects'] ?? '—';
                    $students = $mentor['students'] ?? '—';
                    $skills = $mentor['skills'] ?? [];
                @endphp

                <article
                    x-show="activeFilter === 'all' || activeFilter === '{{ $specialty }}'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="group bg-surface rounded-2xl overflow-hidden border border-border hover:border-academy-accent/50 hover:shadow-xl hover:shadow-academy-primary/5 hover:-translate-y-1 transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 400) }}"
                    role="article"
                    aria-label="Profil de {{ $name }}"
                >
                    <!-- Photo avec overlay au hover -->
                    <div class="relative overflow-hidden aspect-[4/5] bg-background">
                        <img
                            src="{{ $image }}"
                            alt="{{ $name }}, {{ $role }} - Mentor UTC-ACADEMY"
                            class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-700 ease-out"
                            loading="lazy"
                            decoding="async"
                        >

                        <!-- Overlay gradient au hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-academy-primary/95 via-academy-primary/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <!-- Badge spécialité (Glassmorphism Premium) -->
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1.5 bg-surface/95 backdrop-blur-md text-academy-primary text-xs font-bold uppercase tracking-wider rounded-full shadow-sm border border-border">
                                {{ $specialtyLabel }}
                            </span>
                        </div>

                        <!-- Citation au hover -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out">
                            <p class="text-white text-sm italic leading-relaxed mb-3 font-sans">
                                "{{ $quote }}"
                            </p>
                            <div class="flex items-center space-x-2 text-academy-accent">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                <span class="text-xs font-bold uppercase tracking-wider">En savoir plus</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="p-6">
                        <h3 class="text-xl font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300 tracking-tight">
                            {{ $name }}
                        </h3>
                        <p class="text-sm text-text-muted font-sans mb-4">{{ $role }}</p>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-border">
                            <div class="group/stat">
                                <div class="text-lg font-display font-extrabold text-academy-primary tracking-tight transition-colors duration-300 group-hover/stat:text-academy-accent">
                                    {{ $experience }}
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider font-medium">Exp.</div>
                            </div>
                            <div class="group/stat">
                                <div class="text-lg font-display font-extrabold text-academy-primary tracking-tight transition-colors duration-300 group-hover/stat:text-academy-accent">
                                    {{ $projects }}
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider font-medium">Projets</div>
                            </div>
                            <div class="group/stat">
                                <div class="text-lg font-display font-extrabold text-academy-primary tracking-tight transition-colors duration-300 group-hover/stat:text-academy-accent">
                                    {{ $students }}
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider font-medium">Étudiants</div>
                            </div>
                        </div>

                        <!-- Skills -->
                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach(array_slice($skills, 0, 3) as $skill)
                                <span class="px-2.5 py-1 bg-background text-text-muted text-xs font-medium rounded-md border border-border transition-colors duration-300 group-hover:border-academy-accent/30">
                                    {{ $skill }}
                                </span>
                            @endforeach
                            @if(count($skills) > 3)
                                <span class="px-2.5 py-1 bg-academy-accent/10 text-academy-primary text-xs font-bold rounded-md border border-academy-accent/20">
                                    +{{ count($skills) - 3 }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>