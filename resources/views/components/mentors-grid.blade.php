@props(['mentors', 'specialties'])

<section class="py-24 bg-gray-50" x-data="{ activeFilter: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">L'équipe</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Rencontrez nos mentors
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Des professionnels passionnés, sélectionnés pour leur expertise et leur capacité à transmettre.
            </p>
        </div>

        <!-- Filtres par spécialité -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up" data-aos-delay="100">
            @foreach($specialties as $key => $label)
                <button
                    @click="activeFilter = '{{ $key }}'"
                    :class="{ 'bg-primary text-white shadow-lg shadow-primary/20': activeFilter === '{{ $key }}', 'bg-white text-gray-600 hover:bg-gray-100': activeFilter !== '{{ $key }}' }"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Grille de mentors -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($mentors as $index => $mentor)
                <article
                    x-show="activeFilter === 'all' || activeFilter === '{{ $mentor['specialty'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-accent/40 hover:shadow-card transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 100 }}"
                >
                    <!-- Photo avec overlay au hover -->
                    <div class="relative overflow-hidden aspect-[4/5] bg-gray-100">
                        <img
                            src="{{ $mentor['image'] }}"
                            alt="{{ $mentor['name'] }}, {{ $mentor['role'] }}"
                            class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700 ease-out"
                            loading="lazy"
                        >

                        <!-- Overlay gradient au hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <!-- Badge spécialité -->
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1.5 bg-white/95 backdrop-blur-sm text-primary text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">
                                {{ $mentor['specialtyLabel'] }}
                            </span>
                        </div>

                        <!-- Citation au hover -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out">
                            <p class="text-white text-sm italic leading-relaxed mb-3">
                                "{{ $mentor['quote'] }}"
                            </p>
                            <div class="flex items-center space-x-2 text-accent">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                </svg>
                                <span class="text-xs font-bold uppercase tracking-wider">En savoir plus</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="p-6">
                        <h3 class="text-xl font-display font-bold text-primary mb-1 group-hover:text-accent transition-colors">
                            {{ $mentor['name'] }}
                        </h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $mentor['role'] }}</p>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                            <div>
                                <div class="text-lg font-display font-extrabold text-primary">{{ $mentor['experience'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider">Expérience</div>
                            </div>
                            <div>
                                <div class="text-lg font-display font-extrabold text-primary">{{ $mentor['projects'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider">Projets</div>
                            </div>
                            <div>
                                <div class="text-lg font-display font-extrabold text-primary">{{ $mentor['students'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider">Étudiants</div>
                            </div>
                        </div>

                        <!-- Skills -->
                        <div class="flex flex-wrap gap-2 mt-4">
                            @foreach(array_slice($mentor['skills'], 0, 3) as $skill)
                                <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded-md border border-gray-100">
                                    {{ $skill }}
                                </span>
                            @endforeach
                            @if(count($mentor['skills']) > 3)
                                <span class="px-2.5 py-1 bg-accent/10 text-accent-dark text-xs font-bold rounded-md">
                                    +{{ count($mentor['skills']) - 3 }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
