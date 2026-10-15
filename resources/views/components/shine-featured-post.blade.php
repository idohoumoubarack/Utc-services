@props(['featured'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks élégants pour éviter les erreurs
    $title = $featured['title'] ?? 'Article à la une';
    $category = $featured['category'] ?? 'Guide';
    $excerpt = $featured['excerpt'] ?? 'Extrait de l\'article à venir.';
    $image = $featured['image'] ?? 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=1200&q=80';
    $author = $featured['author'] ?? 'UTC-SHINE';
    $date = $featured['date'] ?? '—';
    $readTime = $featured['readTime'] ?? '—';
    $slug = $featured['slug'] ?? 'article-non-trouve';
@endphp

<section class="py-24 bg-white relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -ml-32 -translate-y-1/2 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-[#004A7A]/5 rounded-full blur-[100px] -mr-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Badge "À la une" avec contraste AAA -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-flex items-center bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border border-[#FE961C]/20">
                <svg class="w-3.5 h-3.5 mr-1.5 text-[#FE961C]" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                À la une
            </span>
        </div>

        <!-- Article principal -->
        <article 
            class="group grid lg:grid-cols-2 gap-8 lg:gap-12 items-center bg-[#F8FAFC] rounded-3xl overflow-hidden border border-[#004A7A]/5 hover:border-[#FE961C]/30 hover:shadow-2xl hover:shadow-[#FE961C]/10 transition-all duration-500" 
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <!-- Colonne Image -->
            <div class="relative h-80 lg:h-[500px] overflow-hidden">
                <img 
                    src="{{ $image }}" 
                    alt="Illustration de l'article : {{ $title }} - UTC-SHINE" 
                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                    loading="lazy"
                    decoding="async"
                >
                
                <!-- Overlay dégradé subtil -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#004A7A]/20 via-transparent to-transparent"></div>
                
                <!-- Badge catégorie (Contraste AAA) -->
                <div class="absolute top-6 left-6">
                    <span class="inline-flex items-center bg-[#FE961C] text-[#004A7A] px-3 py-1.5 rounded-full text-xs font-display font-extrabold uppercase tracking-wider shadow-lg shadow-[#FE961C]/30 backdrop-blur-sm">
                        {{ $category }}
                    </span>
                </div>
            </div>

            <!-- Colonne Contenu -->
            <div class="p-8 lg:p-12 flex flex-col justify-center">
                
                <!-- Titre -->
                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#004A7A] mb-6 leading-[1.1] tracking-tight group-hover:text-[#FE961C] transition-colors duration-300">
                    {{ $title }}
                </h2>

                <!-- Extrait -->
                <p class="text-lg text-[#004A7A]/70 font-sans leading-relaxed mb-8">
                    {{ $excerpt }}
                </p>

                <!-- Footer : Auteur + Lien -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pt-6 border-t border-[#004A7A]/10 gap-4">
                    <!-- Auteur -->
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-[#004A7A] rounded-full flex items-center justify-center text-[#FE961C] font-display font-bold text-sm shadow-md shadow-[#004A7A]/20">
                            {{ strtoupper(substr($author, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-sm font-display font-bold text-[#004A7A]">{{ $author }}</div>
                            <div class="text-xs text-[#004A7A]/60 font-sans font-medium">{{ $date }} • {{ $readTime }} de lecture</div>
                        </div>
                    </div>
                    
                    <!-- Lien "Lire le guide" -->
                    <a href="{{ route('shine.article.show', $slug) }}" 
                       class="inline-flex items-center text-sm font-display font-bold text-[#FE961C] hover:text-[#e58515] transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded group/link">
                        Lire le guide
                        <svg class="w-4 h-4 ml-2 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </article>
    </div>
</section>