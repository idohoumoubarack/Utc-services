@props(['featured'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks élégants pour éviter les erreurs
    $name = $featured['name'] ?? 'Startup';
    $founder = $featured['founder'] ?? 'Fondateur inconnu';
    $sector = $featured['sector'] ?? 'Tech';
    $description = $featured['description'] ?? 'Description à venir.';
    $image = $featured['image'] ?? 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=1200&q=80';
    $metrics = $featured['metrics'] ?? [];
@endphp

<section class="py-24 bg-white relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -ml-32 -translate-y-1/2 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-[#004A7A]/5 rounded-full blur-[100px] -mr-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-16" data-aos="fade-up">
            <!-- Badge avec contraste AAA -->
            <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                Success Story
            </span>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-[#004A7A] mt-4 tracking-tight leading-tight">
                Le projet qui <span class="text-[#FE961C]">inspire</span>
            </h2>
        </div>

        <!-- Carte principale -->
        <div 
            class="group bg-white rounded-3xl overflow-hidden border border-[#004A7A]/5 shadow-xl shadow-[#004A7A]/5 hover:shadow-2xl hover:shadow-[#FE961C]/10 hover:border-[#FE961C]/20 transition-all duration-500" 
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <div class="grid lg:grid-cols-2">
                
                <!-- Colonne Image -->
                <div class="relative h-64 lg:h-auto overflow-hidden">
                    <img 
                        src="{{ $image }}" 
                        alt="Photo de la startup {{ $name }}, fondée par {{ $founder }} - Success Story UTC-SHINE" 
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                        loading="lazy"
                        decoding="async"
                    >
                    
                    <!-- Overlay dégradé subtil -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#004A7A]/30 via-transparent to-transparent"></div>
                    
                    <!-- Badge secteur (Contraste AAA) -->
                    <div class="absolute top-6 left-6">
                        <span class="inline-flex items-center bg-[#FE961C] text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-display font-extrabold uppercase tracking-wider shadow-lg shadow-[#FE961C]/30 backdrop-blur-sm">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            {{ $sector }}
                        </span>
                    </div>
                    
                    <!-- Badge flottant "Success Story" -->
                    <div class="absolute bottom-6 right-6 bg-white/95 backdrop-blur-md px-4 py-2 rounded-xl shadow-xl border border-white/20 flex items-center space-x-2">
                        <div class="w-2 h-2 bg-[#FE961C] rounded-full animate-pulse"></div>
                        <span class="text-xs font-display font-bold text-[#004A7A] uppercase tracking-wider">Incubé UTC-SHINE</span>
                    </div>
                </div>

                <!-- Colonne Contenu -->
                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    
                    <!-- En-tête -->
                    <div class="mb-6">
                        <h3 class="text-3xl md:text-4xl font-display font-extrabold text-[#004A7A] mb-3 tracking-tight leading-tight">
                            {{ $name }}
                        </h3>
                        <p class="text-[#FE961C] font-display font-bold text-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Fondé par {{ $founder }}
                        </p>
                    </div>

                    <!-- Description -->
                    <p class="text-[#004A7A]/70 font-sans text-lg leading-relaxed mb-8">
                        {{ $description }}
                    </p>

                    <!-- Métriques -->
                    @if(count($metrics) > 0)
                        <div class="grid grid-cols-3 gap-6 pt-8 border-t border-[#004A7A]/10">
                            @foreach($metrics as $metric)
                                @php
                                    $value = $metric['value'] ?? '—';
                                    $label = $metric['label'] ?? 'Métrique';
                                @endphp
                                <div class="group/metric">
                                    <div class="text-2xl lg:text-3xl font-display font-extrabold text-[#004A7A] tracking-tight transition-transform duration-300 group-hover/metric:scale-105 origin-left">
                                        {{ $value }}
                                    </div>
                                    <div class="text-xs text-[#004A7A]/60 font-sans uppercase tracking-wider font-medium mt-1">
                                        {{ $label }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- CTA (optionnel) -->
                    <div class="mt-8 pt-6 border-t border-[#004A7A]/5 flex items-center justify-between">
                        <a href="#" 
                           class="inline-flex items-center text-[#004A7A] font-display font-bold hover:text-[#FE961C] transition-colors duration-300 group/link focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded">
                            Voir le profil complet
                            <svg class="w-4 h-4 ml-2 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        
                        <!-- Bouton de partage -->
                        <div class="flex items-center space-x-2">
                            <button class="w-9 h-9 rounded-full bg-[#004A7A]/5 flex items-center justify-center text-[#004A7A] hover:bg-[#FE961C] hover:text-white transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="Partager sur LinkedIn">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </button>
                            <button class="w-9 h-9 rounded-full bg-[#004A7A]/5 flex items-center justify-center text-[#004A7A] hover:bg-[#FE961C] hover:text-white transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="Partager sur Twitter">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>