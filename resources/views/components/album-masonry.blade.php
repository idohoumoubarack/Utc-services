@props(['album', 'media'])

{{-- ✅ CORRECTION BUG CRITIQUE : Un seul x-data englobant pour synchroniser filtres et grille --}}
<section class="py-24 bg-background relative overflow-hidden" x-data="{ activeFilter: 'all' }">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header de l'album -->
        <div class="mb-12" data-aos="fade-up">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm font-sans text-text-muted mb-6" aria-label="Fil d'Ariane">
                <a href="{{ route('academy.gallery') }}" class="hover:text-academy-accent transition-colors duration-300">Galerie</a>
                <svg class="w-4 h-4 text-text-muted/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-academy-primary font-semibold">{{ $album['title'] }}</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider rounded-full mb-4 border border-academy-accent/20">
                        {{ $album['year'] }}
                    </span>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mb-4 tracking-tight leading-tight">
                        {{ $album['title'] }}
                    </h1>
                    <p class="text-lg text-text-muted font-sans max-w-2xl leading-relaxed">
                        {{ $album['description'] }}
                    </p>
                </div>

                <!-- Compteurs de médias -->
                <div class="flex items-center space-x-6 text-sm flex-shrink-0">
                    <div class="flex items-center space-x-2 text-text-muted font-sans">
                        <div class="w-8 h-8 bg-academy-accent/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="font-bold text-academy-primary">{{ $album['mediaCount'] }}</span>
                        <span>photos</span>
                    </div>
                    <div class="flex items-center space-x-2 text-text-muted font-sans">
                        <div class="w-8 h-8 bg-academy-accent/10 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="font-bold text-academy-primary">{{ $album['videoCount'] }}</span>
                        <span>vidéos</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres type de média (Unifiés avec la grille) -->
        <div class="flex items-center space-x-3 mb-8" data-aos="fade-up" data-aos-delay="100">
            <button 
                @click="activeFilter = 'all'" 
                :class="activeFilter === 'all' ? 'bg-academy-primary text-white shadow-md' : 'bg-surface text-text-muted hover:bg-academy-primary/5 hover:text-academy-primary border border-border'"
                class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                aria-label="Afficher tous les médias"
                :aria-pressed="activeFilter === 'all'">
                Tous
            </button>
            <button 
                @click="activeFilter = 'image'" 
                :class="activeFilter === 'image' ? 'bg-academy-primary text-white shadow-md' : 'bg-surface text-text-muted hover:bg-academy-primary/5 hover:text-academy-primary border border-border'"
                class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                aria-label="Afficher uniquement les photos"
                :aria-pressed="activeFilter === 'image'">
                Photos
            </button>
            <button 
                @click="activeFilter = 'video'" 
                :class="activeFilter === 'video' ? 'bg-academy-primary text-white shadow-md' : 'bg-surface text-text-muted hover:bg-academy-primary/5 hover:text-academy-primary border border-border'"
                class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
                aria-label="Afficher uniquement les vidéos"
                :aria-pressed="activeFilter === 'video'">
                Vidéos
            </button>
        </div>

        <!-- Masonry Grid -->
        @if(count($media) > 0)
            <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4">
                @foreach($media as $index => $item)
                    <div
                        x-show="activeFilter === 'all' || activeFilter === '{{ $item['type'] }}'"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="break-inside-avoid group relative rounded-2xl overflow-hidden cursor-pointer bg-surface border border-border hover:border-academy-accent/50 hover:shadow-xl transition-all duration-500"
                        data-aos="fade-up"
                        data-aos-delay="{{ min($index * 50, 400) }}"
                        @click="$dispatch('open-lightbox', { src: '{{ $item['src'] }}', alt: '{{ $item['alt'] }}', type: '{{ $item['type'] }}', index: {{ $index }} })"
                        role="button"
                        tabindex="0"
                        :aria-label="'Ouvrir : ' + '{{ $item['alt'] }}'"
                        @keydown.enter="$dispatch('open-lightbox', { src: '{{ $item['src'] }}', alt: '{{ $item['alt'] }}', type: '{{ $item['type'] }}', index: {{ $index }} })"
                    >
                        <img
                            src="{{ $item['src'] }}"
                            alt="{{ $item['alt'] }} - UTC-ACADEMY"
                            class="w-full h-auto object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
                            loading="lazy"
                            decoding="async"
                        >

                        <!-- Overlay au hover (Gradient élégant) -->
                        <div class="absolute inset-0 bg-gradient-to-t from-academy-primary/90 via-academy-primary/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-5">
                                <p class="text-white font-display font-bold text-sm leading-tight drop-shadow-sm">{{ $item['alt'] }}</p>
                                <div class="mt-2 flex items-center text-white/80 text-xs font-sans">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>Cliquer pour agrandir</span>
                                </div>
                            </div>
                        </div>

                        <!-- Badge vidéo (Premium avec glow) -->
                        @if($item['type'] === 'video')
                            <div class="absolute top-4 right-4 w-11 h-11 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_20px_rgba(252,215,11,0.4)] group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-5 h-5 text-academy-primary ml-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            {{-- État vide élégant (Règle 7 : UX) --}}
            <div class="text-center py-20 bg-surface rounded-3xl border-2 border-dashed border-border" data-aos="fade-up">
                <div class="w-20 h-20 bg-academy-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-display font-bold text-academy-primary mb-2">Aucun média dans cet album</h3>
                <p class="text-text-muted font-sans mb-6 max-w-md mx-auto">Les photos et vidéos de cet album seront bientôt disponibles.</p>
                <a href="{{ route('academy.gallery') }}" class="inline-block bg-academy-accent text-academy-primary px-6 py-3 rounded-xl font-display font-bold hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300">
                    Retour à la galerie
                </a>
            </div>
        @endif
    </div>
</section>