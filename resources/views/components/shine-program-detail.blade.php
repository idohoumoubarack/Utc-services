@props(['program', 'index'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks élégants pour éviter les erreurs
    $id = $program['id'] ?? 'program-' . $index;
    $title = $program['title'] ?? 'Programme';
    $subtitle = $program['subtitle'] ?? 'Description du programme à venir.';
    $duration = $program['duration'] ?? '—';
    $target = $program['target'] ?? '—';
    $format = $program['format'] ?? '—';
    $description = $program['description'] ?? 'Description détaillée à venir.';
    $modules = $program['modules'] ?? [];
    $benefits = $program['benefits'] ?? [];
    
    // Détermination des classes selon l'index (alternance visuelle subtile)
    $bgClass = $index % 2 === 0 ? 'bg-white' : 'bg-[#F8FAFC]';
    $accentPosition = $index % 2 === 0 ? 'left-0' : 'right-0';
@endphp

<section id="{{ $id }}" class="py-24 {{ $bgClass }} relative overflow-hidden">
    <!-- Élément décoratif subtil (Glow d'ambiance) -->
    <div class="absolute top-1/2 {{ $accentPosition }} w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -translate-y-1/2 pointer-events-none"></div>
    
    <!-- Ligne décorative verticale (Style Premium) -->
    <div class="absolute top-0 {{ $accentPosition }} w-1 h-full bg-gradient-to-b from-transparent via-[#FE961C]/20 to-transparent pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-20">

            <!-- Colonne Gauche : Infos Clés (Sticky) -->
            <div class="lg:col-span-4" data-aos="fade-right" data-aos-duration="800">
                <div class="lg:sticky lg:top-32 space-y-8">
                    
                    <!-- En-tête du programme -->
                    <div>
                        <!-- Badge avec contraste AAA -->
                        <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-[#FE961C]/20">
                            Programme 0{{ $index + 1 }}
                        </span>
                        
                        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#004A7A] mt-2 mb-4 leading-[1.1] tracking-tight">
                            {{ $title }}
                        </h2>
                        
                        <p class="text-lg text-[#004A7A]/70 font-sans leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    </div>

                    <!-- Métadonnées du programme -->
                    <div class="space-y-5 pt-8 border-t border-[#004A7A]/10">
                        <!-- Durée -->
                        <div class="flex items-start space-x-4 group/meta">
                            <div class="w-10 h-10 rounded-xl bg-[#FE961C]/10 flex items-center justify-center flex-shrink-0 group-hover/meta:bg-[#FE961C] group-hover/meta:scale-110 transition-all duration-300">
                                <svg class="w-5 h-5 text-[#FE961C] group-hover/meta:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#004A7A]/50 uppercase tracking-wider mb-1">Durée</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $duration }}</div>
                            </div>
                        </div>
                        
                        <!-- Public Cible -->
                        <div class="flex items-start space-x-4 group/meta">
                            <div class="w-10 h-10 rounded-xl bg-[#FE961C]/10 flex items-center justify-center flex-shrink-0 group-hover/meta:bg-[#FE961C] group-hover/meta:scale-110 transition-all duration-300">
                                <svg class="w-5 h-5 text-[#FE961C] group-hover/meta:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#004A7A]/50 uppercase tracking-wider mb-1">Public Cible</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $target }}</div>
                            </div>
                        </div>
                        
                        <!-- Format -->
                        <div class="flex items-start space-x-4 group/meta">
                            <div class="w-10 h-10 rounded-xl bg-[#FE961C]/10 flex items-center justify-center flex-shrink-0 group-hover/meta:bg-[#FE961C] group-hover/meta:scale-110 transition-all duration-300">
                                <svg class="w-5 h-5 text-[#FE961C] group-hover/meta:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-[#004A7A]/50 uppercase tracking-wider mb-1">Format</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $format }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Principal (Contraste AAA + Animation) -->
                    <a href="{{ route('shine.apply') }}" 
                       class="block w-full bg-[#FE961C] text-[#004A7A] px-6 py-4 rounded-xl font-display font-extrabold text-center hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-white group">
                        Postuler à ce programme
                        <svg class="w-5 h-5 inline-block ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Colonne Droite : Contenu Détaillé -->
            <div class="lg:col-span-8 space-y-12" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                
                <!-- Description -->
                <div>
                    <h3 class="text-xl font-display font-bold text-[#004A7A] mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Description du programme
                    </h3>
                    <p class="text-[#004A7A]/70 font-sans leading-relaxed text-lg">
                        {{ $description }}
                    </p>
                </div>

                <!-- Modules & Compétences clés -->
                <div>
                    <h3 class="text-xl font-display font-bold text-[#004A7A] mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        Modules & Compétences clés
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($modules as $module)
                            <div class="group/module flex items-start space-x-3 p-4 bg-white rounded-xl border border-[#004A7A]/5 hover:border-[#FE961C]/30 hover:shadow-md hover:shadow-[#FE961C]/5 hover:-translate-y-0.5 transition-all duration-300">
                                <div class="w-6 h-6 rounded-full bg-[#FE961C]/10 flex items-center justify-center flex-shrink-0 mt-0.5 group-hover/module:bg-[#FE961C] transition-colors duration-300">
                                    <svg class="w-4 h-4 text-[#FE961C] group-hover/module:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <span class="text-[#004A7A] font-sans font-medium">{{ $module }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Avantages exclusifs -->
                <div>
                    <h3 class="text-xl font-display font-bold text-[#004A7A] mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                        Vos avantages exclusifs
                    </h3>
                    <ul class="space-y-3">
                        @foreach($benefits as $benefit)
                            <li class="flex items-center space-x-3 text-[#004A7A]/70 font-sans group/benefit">
                                <div class="w-6 h-6 rounded-full bg-[#FE961C]/10 flex items-center justify-center flex-shrink-0 group-hover/benefit:bg-[#FE961C] transition-colors duration-300">
                                    <svg class="w-4 h-4 text-[#FE961C] group-hover/benefit:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="group-hover/benefit:text-[#004A7A] transition-colors duration-300">{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>