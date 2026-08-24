@props(['albums', 'categories'])

<section class="py-24 bg-gray-50" x-data="{ activeCategory: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Nos Albums</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Explorez nos moments forts
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Chaque album raconte une histoire : celle de nos apprenants, de nos mentors et de notre communauté.
            </p>
        </div>

        <!-- Filtres par catégorie -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up" data-aos-delay="100">
            @foreach($categories as $key => $label)
                <button
                    @click="activeCategory = '{{ $key }}'"
                    :class="{ 'bg-primary text-white shadow-lg shadow-primary/20': activeCategory === '{{ $key }}', 'bg-white text-gray-600 hover:bg-gray-100': activeCategory !== '{{ $key }}' }"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Grille d'albums -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($albums as $index => $album)
                <a
                    href="{{ route('academy.gallery.album', $album['slug']) }}"
                    x-show="activeCategory === 'all' || activeCategory === '{{ $album['category'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group relative block bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-accent/40 hover:shadow-2xl transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 100 }}"
                >
                    <!-- Image de couverture -->
                    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
                        <img
                            src="{{ $album['cover'] }}"
                            alt="{{ $album['title'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
                            loading="lazy"
                        >

                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/40 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>

                        <!-- Badge année -->
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1.5 bg-white/95 backdrop-blur-sm text-primary text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">
                                {{ $album['year'] }}
                            </span>
                        </div>

                        <!-- Compteur de médias -->
                        <div class="absolute top-4 right-4 flex items-center space-x-2 bg-primary/80 backdrop-blur-sm text-white px-3 py-1.5 rounded-full text-xs font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $album['mediaCount'] }}</span>
                            @if($album['videoCount'] > 0)
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ $album['videoCount'] }}</span>
                            @endif
                        </div>

                        <!-- Icône play au hover -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center shadow-2xl transform scale-50 group-hover:scale-100 transition-transform duration-500">
                                <svg class="w-7 h-7 text-primary ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6">
                        <h3 class="text-xl font-display font-bold text-primary mb-2 group-hover:text-accent transition-colors line-clamp-1">
                            {{ $album['title'] }}
                        </h3>
                        <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                            {{ $album['description'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
