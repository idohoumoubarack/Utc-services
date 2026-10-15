@props(['categories', 'startups'])

<section class="py-24 bg-[#F8FAFC] relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/3 right-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -mr-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" x-data="{ activeCategory: 'all' }">
        
        <!-- En-tête de section -->
        <div class="text-center mb-12" data-aos="fade-up">
            <!-- Badge avec contraste AAA -->
            <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                Notre portefeuille
            </span>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-[#004A7A] mt-4 mb-8 tracking-tight leading-tight">
                Les startups qui <span class="text-[#FE961C]">bougent</span>
            </h2>

            <!-- Filtres avec accessibilité WCAG -->
            <div class="flex flex-wrap justify-center gap-3" role="tablist" aria-label="Filtrer les startups par secteur">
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

        <!-- Grille des startups -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($startups as $index => $startup)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $name = $startup['name'] ?? 'Startup';
                    $founder = $startup['founder'] ?? 'Fondateur inconnu';
                    $sector = $startup['sector'] ?? 'all';
                    $stage = $startup['stage'] ?? 'En développement';
                    $description = $startup['description'] ?? 'Description à venir.';
                    $image = $startup['image'] ?? 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800&q=80';
                    $metric = $startup['metric'] ?? '—';
                @endphp

                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $sector }}'"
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
                    aria-label="Startup : {{ $name }}"
                >
                    <!-- Image avec badge stade -->
                    <div class="relative h-48 overflow-hidden bg-[#F8FAFC]">
                        <img 
                            src="{{ $image }}" 
                            alt="Photo de la startup {{ $name }}, fondée par {{ $founder }} - UTC-SHINE" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                            loading="lazy"
                            decoding="async"
                        >
                        
                        <!-- Badge stade (Contraste AAA) -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-white/95 backdrop-blur-md text-[#004A7A] px-3 py-1 rounded-full text-xs font-display font-bold shadow-md border border-white/50">
                                {{ $stage }}
                            </span>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6 flex flex-col flex-grow">
                        <!-- En-tête -->
                        <div class="mb-3">
                            <h3 class="text-xl font-display font-bold text-[#004A7A] group-hover:text-[#FE961C] transition-colors duration-300 tracking-tight leading-tight">
                                {{ $name }}
                            </h3>
                            <p class="text-sm text-[#004A7A]/60 font-sans mt-1.5 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                par {{ $founder }}
                            </p>
                        </div>

                        <!-- Description -->
                        <p class="text-[#004A7A]/70 font-sans text-sm leading-relaxed mb-6 line-clamp-3 flex-grow">
                            {{ $description }}
                        </p>

                        <!-- Footer : Métrique + Lien -->
                        <div class="flex items-center justify-between pt-4 border-t border-[#004A7A]/5 mt-auto">
                            <span class="text-sm font-display font-bold text-[#004A7A] flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                {{ $metric }}
                            </span>
                            
                            <a href="#" 
                               class="text-sm font-display font-bold text-[#FE961C] hover:text-[#e58515] flex items-center transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded group/link">
                                Voir le profil
                                <svg class="w-4 h-4 ml-1 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>