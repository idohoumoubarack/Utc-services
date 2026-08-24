@props(['categories', 'articles'])

<section class="py-24 bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ activeCategory: 'all' }">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8 mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51]">Dernières publications</h2>

            <!-- Filtres -->
            <div class="flex flex-wrap gap-2">
                @foreach($categories as $key => $label)
                    <button
                        @click="activeCategory = '{{ $key }}'"
                        :class="{ 'bg-[#2D3E51] text-white': activeCategory === '{{ $key }}', 'bg-white text-gray-600 hover:bg-gray-100': activeCategory !== '{{ $key }}' }"
                        class="px-4 py-2 rounded-lg text-sm font-bold transition-all duration-300 border border-transparent"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grille -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $index => $article)
                <a
                    href="{{ route('shine.article.show', $article['slug'] ?? 'article-non-trouve') }}"
                    x-show="activeCategory === 'all' || activeCategory === '{{ $article['category'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#FDD500] hover:shadow-xl hover:-translate-y-1 transition-all duration-500 flex flex-col focus:outline-none focus:ring-2 focus:ring-[#FDD500] focus:ring-offset-2"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 50 }}"
                    aria-label="Lire l'article : {{ $article['title'] }}"
                >
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
                        <div class="absolute top-4 left-4">
                            <span class="bg-white/95 backdrop-blur-sm text-[#2D3E51] px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider shadow-sm">
                                {{ $categories[$article['category']] ?? ucfirst($article['category']) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="text-xl font-display font-bold text-[#2D3E51] mb-3 group-hover:text-[#FDD500] transition-colors leading-tight line-clamp-2">
                            {{ $article['title'] }}
                        </h3>

                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow line-clamp-3">
                            {{ $article['excerpt'] }}
                        </p>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100 text-xs text-gray-500">
                            <span class="font-medium">{{ $article['author'] }}</span>
                            <div class="flex items-center space-x-3">
                                <span>{{ $article['date'] }}</span>
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                <span>{{ $article['readTime'] }}</span>
                            </div>
                        </div>

                        {{-- ✅ NOUVEAU : Bouton CTA explicite --}}
                        <div class="mt-5 flex items-center text-[#2D3E51] font-bold text-sm group-hover:text-[#FDD500] transition-colors">
                            <span>Lire l'article</span>
                            <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                {{-- ✅ ÉTAT VIDE (Règle 7 : UX) --}}
                <div class="col-span-full text-center py-16 bg-white rounded-3xl border-2 border-dashed border-gray-200" data-aos="fade-up">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-display font-bold text-[#2D3E51] mb-2">Aucun article trouvé</h3>
                    <p class="text-gray-600 mb-6">Essayez de sélectionner une autre catégorie ou revenez plus tard.</p>
                    <button @click="activeCategory = 'all'" class="inline-block bg-[#2D3E51] text-white px-6 py-3 rounded-xl font-bold hover:bg-[#2D3E51]/90 transition-all">
                        Voir tous les articles
                    </button>
                </div>
            @endforelse
        </div>
    </div>
</section>
