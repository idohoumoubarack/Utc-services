<section class="py-24 bg-[#004A7A] relative overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Glow effects (Orange vif pour la cohérence Shine) -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#FE961C]/10 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <!-- Badge avec contraste AAA -->
            <span class="inline-block bg-[#FE961C]/10 text-[#FE961C] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                Pourquoi UTC-SHINE ?
            </span>
            
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-white mt-4 mb-6 tracking-tight leading-tight">
                Plus qu'un incubateur, <br class="hidden md:block" />
                <span class="text-[#FE961C]">un tremplin.</span>
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $features = [
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Mentorat 1:1', 'desc' => 'Accompagnement hebdomadaire par des entrepreneurs qui ont réussi.'],
                    ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'title' => 'Espace de Coworking', 'desc' => 'Un bureau équipé à Parakou pour travailler et rencontrer d\'autres fondateurs.'],
                    ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Accès au Financement', 'desc' => 'Mise en relation avec des business angels et préparation aux levées de fonds.'],
                    ['icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9', 'title' => 'Réseau Local & International', 'desc' => 'Intègre un écosystème de partenaires au Bénin et à l\'étranger.']
                ];
            @endphp

            @foreach($features as $index => $feature)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $title = $feature['title'] ?? 'Feature';
                    $desc = $feature['desc'] ?? 'Description de la fonctionnalité.';
                    $icon = $feature['icon'] ?? 'M13 10V3L4 14h7v7l9-11h-7z';
                @endphp

                <div 
                    class="group bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 hover:border-[#FE961C]/50 hover:-translate-y-1 transition-all duration-500" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 300) }}"
                >
                    <!-- Icône avec glow au hover -->
                    <div class="w-14 h-14 bg-[#FE961C] rounded-xl flex items-center justify-center mb-6 shadow-[0_0_15px_rgba(254,150,28,0.2)] group-hover:scale-110 group-hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-500">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-display font-bold text-white mb-3 tracking-tight group-hover:text-[#FE961C] transition-colors duration-300">
                        {{ $title }}
                    </h3>
                    
                    <p class="text-white/70 font-sans leading-relaxed text-sm">
                        {{ $desc }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>