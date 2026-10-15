@props(['categories', 'mentors'])

<section class="py-24 bg-[#F8FAFC] relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -ml-32 -translate-y-1/2 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" x-data="{ activeCategory: 'all' }">
        
        <!-- En-tête de section -->
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-[#004A7A] mb-8 tracking-tight leading-tight">
                Rencontrez notre <span class="text-[#FE961C]">réseau</span>
            </h2>

            <!-- Filtres avec accessibilité WCAG -->
            <div class="flex flex-wrap justify-center gap-3" role="tablist" aria-label="Filtrer les mentors par catégorie">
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

        <!-- Grille des mentors -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($mentors as $index => $mentor)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $name = $mentor['name'] ?? 'Mentor';
                    $role = $mentor['role'] ?? 'Expert';
                    $image = $mentor['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&h=200&fit=crop';
                    $bio = $mentor['bio'] ?? 'Description du mentor à venir.';
                    $expertise = $mentor['expertise'] ?? [];
                    $category = $mentor['category'] ?? 'all';
                    $linkedin = $mentor['linkedin'] ?? '#';
                @endphp

                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $category }}'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="group bg-white rounded-2xl p-8 border border-[#004A7A]/5 hover:border-[#FE961C]/30 hover:shadow-xl hover:shadow-[#FE961C]/5 hover:-translate-y-1 transition-all duration-500 flex flex-col"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 400) }}"
                    role="article"
                    aria-label="Profil du mentor : {{ $name }}"
                >
                    <!-- En-tête : Photo et Infos -->
                    <div class="flex items-center space-x-4 mb-6">
                        <img 
                            src="{{ $image }}" 
                            alt="Photo de {{ $name }}, {{ $role }} chez UTC-SHINE" 
                            class="w-16 h-16 rounded-full object-cover border-2 border-[#004A7A]/10 group-hover:border-[#FE961C] transition-colors duration-300"
                            loading="lazy"
                            decoding="async"
                        >
                        <div>
                            <h3 class="text-lg font-display font-bold text-[#004A7A] group-hover:text-[#FE961C] transition-colors duration-300 leading-tight">
                                {{ $name }}
                            </h3>
                            <p class="text-sm text-[#004A7A]/60 font-sans mt-1 font-medium">
                                {{ $role }}
                            </p>
                        </div>
                    </div>

                    <!-- Bio -->
                    <p class="text-[#004A7A]/70 text-sm leading-relaxed mb-6 line-clamp-3 font-sans flex-grow">
                        {{ $bio }}
                    </p>

                    <!-- Tags d'expertise (Contraste AAA) -->
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach($expertise as $skill)
                            <span class="px-2.5 py-1 bg-[#FE961C]/10 text-[#004A7A] text-xs font-bold uppercase tracking-wider rounded-md border border-[#FE961C]/20">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Footer : Lien LinkedIn -->
                    <div class="pt-6 border-t border-[#004A7A]/5 flex justify-end mt-auto">
                        <a 
                            href="{{ $linkedin }}" 
                            target="_blank" 
                            rel="noopener noreferrer"
                            class="inline-flex items-center text-sm font-display font-bold text-[#004A7A] hover:text-[#FE961C] transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                        >
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            Voir le profil
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>