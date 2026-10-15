@props(['pastEvents'])

<section class="py-24 bg-white relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[700px] h-[700px] bg-[#FE961C]/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-16" data-aos="fade-up">
            <!-- Badge avec contraste AAA -->
            <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                Retours en images
            </span>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-[#004A7A] mt-4 mb-6 tracking-tight leading-tight">
                Ils ont fait vibrer <br class="hidden md:block" />
                <span class="text-[#FE961C]">la communauté</span>
            </h2>
            
            <p class="text-lg text-[#004A7A]/70 font-sans max-w-2xl mx-auto leading-relaxed">
                Découvrez l'énergie de nos précédents événements et les projets qui y sont nés.
            </p>
        </div>

        <!-- Grille des événements passés -->
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($pastEvents as $index => $event)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $title = $event['title'] ?? 'Événement passé';
                    $type = $event['type'] ?? 'Événement';
                    $image = $event['image'] ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80';
                    $metric = $event['metric'] ?? '—';
                @endphp

                <article 
                    class="group relative rounded-2xl overflow-hidden h-80 cursor-pointer shadow-lg shadow-[#004A7A]/5 hover:shadow-2xl hover:shadow-[#FE961C]/10 transition-shadow duration-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 400) }}"
                    role="article"
                    aria-label="Événement passé : {{ $title }}"
                    tabindex="0"
                >
                    <!-- Image avec zoom fluide -->
                    <img 
                        src="{{ $image }}" 
                        alt="Photo de l'événement {{ $title }} - UTC-SHINE" 
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
                        loading="lazy"
                        decoding="async"
                    >
                    
                    <!-- Overlay dégradé (Palette Shine) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#004A7A] via-[#004A7A]/60 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-500"></div>
                    
                    <!-- Contenu -->
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <!-- Badge type (Contraste AAA : Orange vif + Bleu profond) -->
                        <span class="inline-block px-2.5 py-1 bg-[#FE961C] text-[#004A7A] text-xs font-display font-extrabold uppercase tracking-wider rounded-md mb-3 shadow-md">
                            {{ $type }}
                        </span>
                        
                        <h3 class="text-xl font-display font-bold mb-2 tracking-tight leading-tight">
                            {{ $title }}
                        </h3>
                        
                        <!-- Métrique avec icône -->
                        <div class="flex items-center text-sm text-white/90 font-sans font-medium">
                            <svg class="w-4 h-4 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                            {{ $metric }}
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>