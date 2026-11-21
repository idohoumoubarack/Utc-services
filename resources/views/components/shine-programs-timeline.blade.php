<section class="py-20 bg-white border-y border-[#004A7A]/5 relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute inset-0 bg-[linear-gradient(90deg,transparent_0%,rgba(254,150,28,0.03)_50%,transparent_100%)] pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Titre de section (optionnel mais recommandé pour le SEO) -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-[#FE961C]/20">
                Notre méthodologie
            </span>
            <h2 class="text-2xl md:text-3xl font-display font-extrabold text-[#004A7A] tracking-tight">
                De l'idée au <span class="text-[#FE961C]">marché</span> en 3 étapes
            </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8 relative">
            <!-- Ligne de connexion (Desktop) - Dégradé élégant -->
            <div class="hidden md:block absolute top-8 left-[16%] right-[16%] h-0.5 bg-gradient-to-r from-[#004A7A]/20 via-[#FE961C]/40 to-[#004A7A]/20 -z-10"></div>

            @php
                // ✅ SÉCURITÉ (Règle 17) : Structuration des données pour une boucle DRY
                $steps = [
                    [
                        'num' => '01',
                        'title' => 'Idéation',
                        'desc' => 'Valider le concept',
                        'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'
                    ],
                    [
                        'num' => '02',
                        'title' => 'Incubation',
                        'desc' => 'Concevoir, développer et tester le produit',
                        'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'
                    ],
                    [
                        'num' => '03',
                        'title' => 'Lancement',
                        'desc' => "Lancer sur le marché et trouver ses premiers clients",
                        'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'
                    ]
                ];
            @endphp

            @foreach($steps as $index => $step)
                @php
                    // ✅ SÉCURITÉ : Fallbacks pour éviter les erreurs
                    $num = $step['num'] ?? '0' . ($index + 1);
                    $title = $step['title'] ?? 'Étape';
                    $desc = $step['desc'] ?? 'Description';
                    $icon = $step['icon'] ?? 'M13 10V3L4 14h7v7l9-11h-7z';
                @endphp

                <div 
                    class="group flex flex-col items-center text-center relative" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 150, 300) }}"
                >
                    <!-- Cercle numéroté avec micro-interaction premium -->
                    <div class="relative mb-5">
                        <!-- Halo qui apparaît au hover -->
                        <div class="absolute inset-0 bg-[#FE961C]/20 rounded-full blur-xl scale-75 opacity-0 group-hover:opacity-100 group-hover:scale-110 transition-all duration-500"></div>
                        
                        <!-- Cercle principal -->
                        <div class="relative w-16 h-16 bg-[#004A7A] text-[#FE961C] rounded-full flex items-center justify-center font-display font-extrabold text-xl mb-0 border-4 border-white shadow-lg shadow-[#004A7A]/20 group-hover:scale-110 group-hover:shadow-[#004A7A]/30 transition-all duration-500 ease-out">
                            {{ $num }}
                        </div>
                        
                        <!-- Icône contextuelle qui apparaît au hover -->
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-[#FE961C] rounded-full flex items-center justify-center shadow-md opacity-0 group-hover:opacity-100 group-hover:translate-y-0 -translate-y-1 transition-all duration-300">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $icon }}"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Titre -->
                    <h3 class="text-lg font-display font-bold text-[#004A7A] mb-1 tracking-tight group-hover:text-[#FE961C] transition-colors duration-300">
                        {{ $title }}
                    </h3>
                    
                    <!-- Description -->
                    <p class="text-sm text-[#004A7A]/60 font-sans font-medium">
                        {{ $desc }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>