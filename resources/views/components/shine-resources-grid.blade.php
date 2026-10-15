@props(['categories', 'articles'])

<section class="py-24 bg-[#F8FAFC] border-t border-[#004A7A]/5 relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/3 right-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -mr-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-[#004A7A]/5 rounded-full blur-[100px] -ml-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" x-data="{ activeCategory: 'all' }">
        
        <!-- En-tête de section avec filtres -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8 mb-12" data-aos="fade-up">
            
            <!-- Titre avec badge -->
            <div>
                <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3 border border-[#FE961C]/20">
                    Blog & Ressources
                </span>
                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#004A7A] tracking-tight leading-tight">
                    Dernières <span class="text-[#FE961C]">publications</span>
                </h2>
            </div>

            <!-- Filtres avec accessibilité WCAG -->
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filtrer les articles par catégorie">
                @foreach($categories as $key => $label)
                    <button
                        @click="activeCategory = '{{ $key }}'"
                        :class="activeCategory === '{{ $key }}' 
                            ? 'bg-[#004A7A] text-white shadow-md shadow-[#004A7A]/20' 
                            : 'bg-white text-[#004A7A]/70 hover:bg-[#004A7A]/5 hover:text-[#004A7A] border border-[#004A7A]/10'"
                        class="px-4 py-2 rounded-lg text-sm font-display font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2"
                        :aria-pressed="activeCategory === '{{ $key }}' ? 'true' : 'false'"
                        role="tab"
                        aria-label="Filtrer par : {{ $label }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grille des articles -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $index => $article)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $title = $article['title'] ?? 'Article sans titre';
                    $slug = $article['slug'] ?? 'article-non-trouve';
                    $category = $article['category'] ?? 'all';
                    $excerpt = $article['excerpt'] ?? 'Extrait à venir.';
                    $image = $article['image'] ?? 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=800&q=80';
                    $author = $article['author'] ?? 'UTC-SHINE';
                    $date = $article['date'] ?? '—';
                    $readTime = $article['readTime'] ?? '—';
                    $categoryLabel = $categories[$category] ?? ucfirst($category);
                @endphp

                <a
                    href="{{ route('shine.article.show', $slug) }}"
                    x-show="activeCategory === 'all' || activeCategory === '{{ $category }}'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="group bg-white rounded-2xl overflow-hidden border border-[#004A7A]/5 hover:border-[#FE961C]/30 hover:shadow-xl hover:shadow-[#FE961C]/5 hover:-translate-y-1 transition-all duration-500 flex flex-col focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 400) }}"
                    aria-label="Lire l'article : {{ $title }}"
                >
                    <!-- Image avec badge catégorie -->
                    <div class="relative h-48 overflow-hidden bg-[#F8FAFC]">
                        <img 
                            src="{{ $image }}" 
                            alt="Illustration de l'article : {{ $title }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                            loading="lazy"
                            decoding="async"
                        >
                        
                        <!-- Overlay dégradé subtil -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#004A7A]/20 via-transparent to-transparent"></div>
                        
                        <!-- Badge catégorie -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/95 backdrop-blur-md text-[#004A7A] px-2.5 py-1 rounded-md text-xs font-display font-bold uppercase tracking-wider shadow-md border border-white/50">
                                {{ $categoryLabel }}
                            </span>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6 flex flex-col flex-grow">
                        
                        <!-- Titre -->
                        <h3 class="text-xl font-display font-bold text-[#004A7A] mb-3 group-hover:text-[#FE961C] transition-colors duration-300 leading-tight line-clamp-2 tracking-tight">
                            {{ $title }}
                        </h3>

                        <!-- Extrait -->
                        <p class="text-[#004A7A]/70 font-sans text-sm leading-relaxed mb-6 flex-grow line-clamp-3">
                            {{ $excerpt }}
                        </p>

                        <!-- Footer : Auteur + Date -->
                        <div class="flex items-center justify-between pt-4 border-t border-[#004A7A]/5 text-xs text-[#004A7A]/60 font-sans font-medium">
                            <span class="flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ $author }}
                            </span>
                            <div class="flex items-center space-x-3">
                                <span class="flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $date }}
                                </span>
                                <span class="w-1 h-1 bg-[#004A7A]/30 rounded-full"></span>
                                <span>{{ $readTime }}</span>
                            </div>
                        </div>

                        <!-- CTA "Lire l'article" -->
                        <div class="mt-5 flex items-center text-[#FE961C] font-display font-bold text-sm group-hover:gap-2 transition-all duration-300">
                            <span>Lire l'article</span>
                            <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                {{-- ✅ ÉTAT VIDE (Règle 7 : UX) --}}
                <div class="col-span-full text-center py-16 bg-white rounded-3xl border-2 border-dashed border-[#004A7A]/20 shadow-sm" data-aos="fade-up">
                    <div class="w-20 h-20 bg-[#FE961C]/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-display font-bold text-[#004A7A] mb-2">Aucun article trouvé</h3>
                    <p class="text-[#004A7A]/70 font-sans mb-6 max-w-md mx-auto">Essayez de sélectionner une autre catégorie ou revenez plus tard pour découvrir de nouveaux contenus.</p>
                    <button 
                        @click="activeCategory = 'all'" 
                        class="inline-flex items-center bg-[#FE961C] text-[#004A7A] px-6 py-3 rounded-xl font-display font-extrabold hover:bg-[#e58515] hover:shadow-[0_0_20px_rgba(254,150,28,0.3)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 group"
                    >
                        Voir tous les articles
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </button>
                </div>
            @endforelse
        </div>
    </div>
</section>