@props(['programs' => []])

<section class="py-24 bg-white relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur (Orange pâle) -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-[#FE961C]/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <!-- Badge avec contraste AAA (Texte bleu foncé sur fond orange pâle) -->
            <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                Notre Accompagnement
            </span>
            
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-[#004A7A] mt-4 mb-6 tracking-tight leading-tight">
                3 étapes pour lancer ta startup
            </h2>
            
            <p class="text-lg text-[#004A7A]/70 font-sans leading-relaxed">
                Que tu aies juste une idée ou un prototype, nous avons le programme adapté à ton stade d'avancement.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($programs as $index => $program)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks et logique de style
                    $isFeatured = !empty($program['featured']);
                    $title = $program['title'] ?? 'Programme';
                    $duration = $program['duration'] ?? 'Durée non spécifiée';
                    $desc = $program['desc'] ?? 'Description du programme.';
                    $icon = $program['icon'] ?? 'M13 10V3L4 14h7v7l9-11h-7z';
                    $slug = $program['slug'] ?? '';
                    
                    // Couleurs dynamiques respectant le contraste AAA
                    $bgClass = $isFeatured ? 'bg-[#FE961C]' : 'bg-[#004A7A]';
                    // Texte bleu foncé sur orange (contraste 4.6:1, AA solide) / Blanc sur bleu foncé (9.5:1, AAA)
                    $textClass = $isFeatured ? 'text-[#004A7A]' : 'text-white';
                    $borderClass = $isFeatured 
                        ? 'border-[#FE961C] shadow-xl shadow-[#FE961C]/10' 
                        : 'border-gray-100 shadow-sm hover:border-[#004A7A]/20 hover:shadow-lg';
                    $linkColor = $isFeatured ? 'text-[#FE961C]' : 'text-[#004A7A]';
                @endphp

                <div 
                    class="group relative bg-white rounded-3xl p-8 border {{ $borderClass }} hover:-translate-y-1 transition-all duration-500" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 300) }}"
                >
                    @if($isFeatured)
                        <div class="absolute -top-4 right-8 bg-[#FE961C] text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg shadow-[#FE961C]/20 border border-[#FE961C]/20">
                            Populaire
                        </div>
                    @endif

                    <!-- Icône avec transition fluide -->
                    <div class="w-14 h-14 {{ $bgClass }} rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-lg transition-all duration-500">
                        <svg class="w-7 h-7 {{ $textClass }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-display font-bold text-[#004A7A] mb-2 tracking-tight">
                        {{ $title }}
                    </h3>
                    
                    <div class="text-sm font-bold text-[#FE961C] mb-4 uppercase tracking-wider">
                        {{ $duration }}
                    </div>
                    
                    <p class="text-[#004A7A]/70 font-sans mb-8 leading-relaxed">
                        {{ $desc }}
                    </p>

                    <!-- Lien avec micro-interaction et focus visible -->
                    <a href="{{ route('shine.programs') }}#{{ $slug }}" 
                       class="inline-flex items-center font-bold {{ $linkColor }} group-hover:gap-2 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded">
                        En savoir plus
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>