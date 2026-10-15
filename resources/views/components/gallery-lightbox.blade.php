<div
   x-data="{
        open: false,
        currentSrc: '',
        currentAlt: '',
        currentType: 'image',
        currentIndex: 0,
        media: @json($media)
    }"
    @open-lightbox.window="
        open = true;
        currentSrc = $event.detail.src;
        currentAlt = $event.detail.alt;
        currentType = $event.detail.type;
        currentIndex = $event.detail.index;
    "
    @keydown.escape.window="open = false"
    @keydown.arrow-left.window="if(open && currentIndex > 0) { currentIndex--; currentSrc = media[currentIndex].src; currentAlt = media[currentIndex].alt; currentType = media[currentIndex].type; }"
    @keydown.arrow-right.window="if(open && currentIndex < media.length - 1) { currentIndex++; currentSrc = media[currentIndex].src; currentAlt = media[currentIndex].alt; currentType = media[currentIndex].type; }"
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[100] bg-primary/95 backdrop-blur-lg flex items-center justify-center p-4"
    style="display: none;"
    x-cloak
>
    <!-- Bouton fermer -->
    <button
        @click="closeLightbox()"
        class="absolute top-6 right-6 w-12 h-12 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-academy-accent hover:text-academy-primary hover:border-academy-accent transition-all duration-300 z-10 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary"
        aria-label="Fermer la visionneuse"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Navigation précédente -->
    <button
        @click="goToPrevious()"
        :class="{ 'opacity-30 cursor-not-allowed pointer-events-none': currentIndex === 0 }"
        class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-academy-accent hover:text-academy-primary hover:border-academy-accent transition-all duration-300 z-10 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary"
        aria-label="Média précédent"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>

    <!-- Navigation suivante -->
    <button
        @click="goToNext()"
        :class="{ 'opacity-30 cursor-not-allowed pointer-events-none': currentIndex === media.length - 1 }"
        class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full flex items-center justify-center text-white hover:bg-academy-accent hover:text-academy-primary hover:border-academy-accent transition-all duration-300 z-10 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary"
        aria-label="Média suivant"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <!-- Contenu média -->
    <div class="max-w-6xl w-full max-h-[85vh] flex items-center justify-center" @click.self="closeLightbox()">
        <template x-if="currentType === 'image'">
            <img
                :src="currentSrc"
                :alt="currentAlt"
                class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl shadow-black/50"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                loading="lazy"
                decoding="async"
            >
        </template>
        <template x-if="currentType === 'video'">
            <div class="relative w-full aspect-video bg-black rounded-2xl overflow-hidden shadow-2xl shadow-black/50">
                <img :src="currentSrc" :alt="currentAlt" class="w-full h-full object-cover opacity-50">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-20 h-20 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_30px_rgba(252,215,11,0.5)] hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-academy-primary ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Compteur et légende (Améliorés) -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-center max-w-2xl px-4">
        <!-- Badge type de média -->
        <div class="flex items-center justify-center space-x-2 mb-3">
            <template x-if="currentType === 'image'">
                <div class="inline-flex items-center space-x-1.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-3 py-1">
                    <svg class="w-3.5 h-3.5 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Photo</span>
                </div>
            </template>
            <template x-if="currentType === 'video'">
                <div class="inline-flex items-center space-x-1.5 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-3 py-1">
                    <svg class="w-3.5 h-3.5 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-white text-xs font-bold uppercase tracking-wider">Vidéo</span>
                </div>
            </template>
        </div>
        
        <!-- Légende -->
        <p class="text-white font-display font-bold text-sm mb-2 drop-shadow-sm" x-text="currentAlt"></p>
        
        <!-- Compteur -->
        <p class="text-white/70 text-xs font-sans font-medium">
            <span class="text-academy-accent font-bold" x-text="currentIndex + 1"></span>
            <span class="mx-1">/</span>
            <span x-text="media.length"></span>
        </p>
    </div>
</div>