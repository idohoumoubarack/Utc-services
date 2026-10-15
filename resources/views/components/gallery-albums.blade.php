@props(['albums', 'categories'])

<section class="py-24 bg-background relative overflow-hidden" x-data="{ activeCategory: 'all' }">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -ml-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Nos Albums
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight leading-tight">
                Explorez nos moments forts
            </h2>
            <p class="text-lg text-text-muted font-sans max-w-2xl mx-auto leading-relaxed">
                Chaque album raconte une histoire : celle de nos apprenants, de nos mentors et de notre communauté.
            </p>
        </div>

        <!-- Filtres par catégorie -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up" data-aos-delay="100">
            @foreach($categories as $key => $label)
                <button
                    @click="activeCategory = '{{ $key }}'"
                    :class="activeCategory === '{{ $key }}' 
                        ? 'bg-academy-primary text-white shadow-lg shadow-academy-primary/20' 
                        : 'bg-surface text-text-muted hover:bg-academy-primary/5 hover:text-academy-primary border border-border'"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                    :aria-pressed="activeCategory === '{{ $key }}'"
                    aria-label="Filtrer par : {{ $label }}"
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
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="group relative block bg-surface rounded-2xl overflow-hidden border border-border hover:border-academy-accent/50 hover:shadow-2xl hover:shadow-academy-primary/5 hover:-translate-y-1 transition-all duration-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 400) }}"
                    aria-label="Album : {{ $album['title'] }}"
                >
                    <!-- Image de couverture -->
                    <div class="relative aspect-[4/3] overflow-hidden bg-background">
                        <img
                            src="{{ $album['cover'] }}"
                            alt="Couverture de l'album : {{ $album['title'] }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
                            loading="lazy"
                            decoding="async"
                        >

                        <!-- Overlay gradient (Renforcé au hover) -->
                        <div class="absolute inset-0 bg-gradient-to-t from-academy-primary/90 via-academy-primary/40 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500"></div>

                        <!-- Badge année (Glassmorphism Premium) -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center px-3 py-1.5 bg-surface/95 backdrop-blur-md text-academy-primary text-xs font-bold uppercase tracking-wider rounded-full shadow-sm border border-border">
                                {{ $album['year'] }}
                            </span>
                        </div>

                        <!-- Compteur de médias -->
                        <div class="absolute top-4 right-4 flex items-center space-x-2 bg-academy-primary/80 backdrop-blur-sm text-white px-3 py-1.5 rounded-full text-xs font-bold border border-white/10">
                            <svg class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $album['mediaCount'] }}</span>
                            @if($album['videoCount'] > 0)
                                <span class="w-px h-3 bg-white/30"></span>
                                <svg class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ $album['videoCount'] }}</span>
                            @endif
                        </div>

                        <!-- Icône play au hover (Premium avec glow) -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="w-16 h-16 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_30px_rgba(252,215,11,0.5)] transform scale-50 group-hover:scale-100 transition-transform duration-500 ease-out">
                                <svg class="w-7 h-7 text-academy-primary ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6">
                        <h3 class="text-xl font-display font-bold text-academy-primary mb-2 group-hover:text-academy-accent transition-colors duration-300 line-clamp-1 tracking-tight">
                            {{ $album['title'] }}
                        </h3>
                        <p class="text-sm text-text-muted font-sans line-clamp-2 leading-relaxed">
                            {{ $album['description'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>