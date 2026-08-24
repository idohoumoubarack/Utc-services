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
        @click="open = false"
        class="absolute top-6 right-6 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300 z-10"
        aria-label="Fermer"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    <!-- Navigation précédente -->
    <button
        @click="if(currentIndex > 0) { currentIndex--; currentSrc = media[currentIndex].src; currentAlt = media[currentIndex].alt; currentType = media[currentIndex].type; }"
        :class="{ 'opacity-30 cursor-not-allowed': currentIndex === 0 }"
        class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300 z-10"
        aria-label="Précédent"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>

    <!-- Navigation suivante -->
    <button
        @click="if(currentIndex < media.length - 1) { currentIndex++; currentSrc = media[currentIndex].src; currentAlt = media[currentIndex].alt; currentType = media[currentIndex].type; }"
        :class="{ 'opacity-30 cursor-not-allowed': currentIndex === media.length - 1 }"
        class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-accent hover:text-primary transition-all duration-300 z-10"
        aria-label="Suivant"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <!-- Contenu média -->
    <div class="max-w-6xl w-full max-h-[85vh] flex items-center justify-center">
        <template x-if="currentType === 'image'">
            <img
                :src="currentSrc"
                :alt="currentAlt"
                class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
            >
        </template>
        <template x-if="currentType === 'video'">
            <div class="relative w-full aspect-video bg-black rounded-lg overflow-hidden">
                <img :src="currentSrc" :alt="currentAlt" class="w-full h-full object-cover opacity-50">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center shadow-2xl">
                        <svg class="w-10 h-10 text-primary ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Compteur et légende -->
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-center">
        <p class="text-white text-sm font-semibold mb-2" x-text="currentAlt"></p>
        <p class="text-white/60 text-xs">
            <span x-text="currentIndex + 1"></span> / <span x-text="media.length"></span>
        </p>
    </div>
</div>
