<section class="py-24 bg-[#004A7A] relative overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Blobs d'ambiance -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#FE961C]/10 rounded-full blur-[120px] -ml-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -mr-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-16" data-aos="fade-up">
            <!-- Badge avec contraste AAA -->
            <span class="inline-block bg-[#FE961C]/10 text-[#FE961C] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20 backdrop-blur-sm">
                Comparaison
            </span>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-white mt-4 mb-6 tracking-tight leading-tight">
                Quel programme est fait <br class="hidden md:block" />
                <span class="text-[#FE961C]">pour vous ?</span>
            </h2>
            
            <p class="text-lg text-white/80 font-sans max-w-2xl mx-auto leading-relaxed">
                Comparez les caractéristiques de nos trois programmes pour choisir celui qui correspond à votre stade d'avancement.
            </p>
        </div>

        <!-- Tableau comparatif -->
        <div class="overflow-x-auto pb-4" data-aos="fade-up" data-aos-delay="100">
            <table 
                class="w-full min-w-[800px] bg-white/5 backdrop-blur-md rounded-2xl overflow-hidden border border-white/10 shadow-2xl shadow-[#004A7A]/20"
                role="table"
                aria-label="Comparaison des programmes UTC-SHINE"
            >
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="p-6 text-left text-white font-display font-bold text-lg w-1/4" scope="col">
                            Caractéristiques
                        </th>
                        <th class="p-6 text-center text-[#FE961C] font-display font-bold text-lg w-1/4" scope="col">
                            Idéation
                        </th>
                        <th class="p-6 text-center text-white font-display font-bold text-lg w-1/4 bg-[#FE961C]/10 relative" scope="col">
                            <!-- Badge "Recommandé" -->
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2">
                                <span class="inline-block bg-[#FE961C] text-[#004A7A] px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-lg shadow-[#FE961C]/30">
                                    Recommandé
                                </span>
                            </div>
                            Incubation
                        </th>
                        <th class="p-6 text-center text-[#FE961C] font-display font-bold text-lg w-1/4" scope="col">
                            Accélération
                        </th>
                    </tr>
                </thead>
                <tbody class="text-white/80 font-sans">
                    @php
                        // ✅ SÉCURITÉ (Règle 17) : Structuration des données
                        $features = [
                            'Durée du programme' => ['3 Mois', '6 Mois', '3 Mois'],
                            'Public cible' => ['Étudiants / Idées', 'Diplômés / MVP', 'Startups lancées'],
                            'Mentorat 1:1' => ['Hebdomadaire', 'Bi-hebdomadaire', 'Sur mesure'],
                            'Accès Coworking' => ['Partiel', 'Illimité', 'Bureau dédié'],
                            'Accès Réseau Investisseurs' => [false, true, true],
                            'Présentation Demo Day' => [false, true, true],
                            'Support Juridique & Fiscal' => [false, 'Basique', 'Premium'],
                        ];
                    @endphp

                    @foreach($features as $feature => $values)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors duration-300">
                            <td class="p-6 font-medium text-white">{{ $feature }}</td>
                            @foreach($values as $index => $value)
                                <td class="p-6 text-center {{ $index === 1 ? 'bg-[#FE961C]/5' : '' }}">
                                    @if(is_bool($value))
                                        @if($value)
                                            <!-- Checkmark orange -->
                                            <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#FE961C]/10 group/check">
                                                <svg class="w-5 h-5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                        @else
                                            <!-- Cross gris -->
                                            <div class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-white/5">
                                                <svg class="w-5 h-5 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    @else
                                        <span class="font-medium {{ $index === 1 ? 'text-white font-semibold' : 'text-white/80' }}">
                                            {{ $value }}
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- CTA sous le tableau -->
        <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="200">
            <p class="text-white/70 font-sans mb-6">Vous hésitez encore ? Notre équipe est là pour vous guider.</p>
            <a href="{{ route('shine.apply') }}" 
               class="inline-flex items-center bg-[#FE961C] text-[#004A7A] px-8 py-4 rounded-xl font-display font-extrabold text-lg hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#004A7A] group">
                Commencer maintenant
                <svg class="w-5 h-5 ml-2 inline-block transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>