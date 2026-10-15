@props(['categories', 'upcomingEvents'])

<section class="py-24 bg-[#F8FAFC] relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/3 right-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -mr-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" x-data="{ activeCategory: 'all' }">
        
        <!-- En-tête de section -->
        <div class="text-center mb-12" data-aos="fade-up">
            <!-- Badge avec contraste AAA -->
            <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                Agenda
            </span>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-[#004A7A] mt-4 mb-8 tracking-tight leading-tight">
                Prochains <span class="text-[#FE961C]">événements</span>
            </h2>

            <!-- Filtres avec accessibilité WCAG -->
            <div class="flex flex-wrap justify-center gap-3" role="tablist" aria-label="Filtrer les événements par catégorie">
                @foreach($categories as $key => $label)
                    <button
                        @click="activeCategory = '{{ $key }}'"
                        :class="activeCategory === '{{ $key }}' 
                            ? 'bg-[#004A7A] text-white shadow-lg shadow-[#004A7A]/20' 
                            : 'bg-white text-[#004A7A]/70 hover:bg-[#004A7A]/5 hover:text-[#004A7A] border border-[#004A7A]/10'"
                        class="px-5 py-2.5 rounded-xl text-sm font-display font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2"
                        :aria-pressed="activeCategory === '{{ $key }}' ? 'true' : 'false'"
                        role="tab"
                        aria-label="Filtrer par : {{ $label }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grille des événements -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($upcomingEvents as $index => $event)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $type = $event['type'] ?? 'all';
                    $date = $event['date'] ?? '—';
                    $month = $event['month'] ?? '—';
                    $title = $event['title'] ?? 'Événement';
                    $description = $event['description'] ?? 'Description à venir.';
                    $time = $event['time'] ?? '—';
                    $location = $event['location'] ?? '—';
                    $spots = $event['spots'] ?? 0;
                    $categoryLabel = $categories[$type] ?? 'Événement';
                @endphp

                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $type }}'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="group bg-white rounded-2xl overflow-hidden border border-[#004A7A]/5 hover:border-[#FE961C]/30 hover:shadow-xl hover:shadow-[#FE961C]/5 hover:-translate-y-1 transition-all duration-500 flex flex-col"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 400) }}"
                    role="article"
                    aria-label="Événement : {{ $title }}"
                >
                    <!-- Bloc Date (Palette Shine) -->
                    <div class="bg-[#004A7A] p-6 text-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-[#FE961C]/5 group-hover:bg-[#FE961C]/10 transition-colors duration-500"></div>
                        <div class="relative z-10">
                            <div class="text-4xl font-display font-extrabold text-[#FE961C] leading-none mb-1 tracking-tight drop-shadow-sm">
                                {{ $date }}
                            </div>
                            <div class="text-sm font-bold text-white uppercase tracking-wider">
                                {{ $month }}
                            </div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6 flex flex-col flex-grow">
                        <!-- Badge catégorie (Contraste AAA) -->
                        <span class="inline-block self-start px-2.5 py-1 bg-[#FE961C]/10 text-[#004A7A] text-xs font-bold uppercase tracking-wider rounded-md mb-4 border border-[#FE961C]/20">
                            {{ $categoryLabel }}
                        </span>

                        <h3 class="text-lg font-display font-bold text-[#004A7A] mb-3 group-hover:text-[#FE961C] transition-colors duration-300 leading-tight tracking-tight">
                            {{ $title }}
                        </h3>

                        <p class="text-[#004A7A]/70 text-sm leading-relaxed mb-6 flex-grow line-clamp-3 font-sans">
                            {{ $description }}
                        </p>

                        <!-- Métadonnées -->
                        <div class="space-y-2 mb-6 text-xs text-[#004A7A]/60 font-sans">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $time }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ $location }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                {{ $spots }} places restantes
                            </div>
                        </div>

                        <!-- CTA avec contraste AAA -->
                        <a href="#" 
                           class="block w-full bg-[#FE961C] text-[#004A7A] text-center px-4 py-3 rounded-xl font-display font-extrabold text-sm hover:bg-[#e58515] hover:shadow-[0_0_20px_rgba(254,150,28,0.3)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 group/btn">
                            S'inscrire gratuitement
                            <svg class="w-4 h-4 inline-block ml-1.5 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>