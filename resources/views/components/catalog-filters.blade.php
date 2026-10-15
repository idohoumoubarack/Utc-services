@props(['categories', 'levels', 'formats'])

<aside class="hidden lg:block lg:col-span-3">
    <div class="sticky top-32 space-y-6" x-data="{
        openCategories: true,
        openLevels: true,
        openFormats: true,
        filters: { categories: [], levels: [], formats: [] }
    }">

        <!-- Carte des filtres -->
        <div class="bg-surface rounded-2xl border border-border shadow-sm p-6 transition-shadow duration-300 hover:shadow-md">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-display font-bold text-academy-primary text-lg tracking-tight">Filtres</h3>
                <a href="{{ route('academy.catalog') }}" class="text-xs text-text-muted hover:text-academy-accent font-semibold transition-colors duration-300 flex items-center group">
                    Réinitialiser
                    <svg class="w-3 h-3 ml-1 transform group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>

            <!-- Catégories -->
            <div class="border-b border-border pb-5 mb-5">
                <button @click="openCategories = !openCategories" class="flex items-center justify-between w-full text-left group">
                    <span class="font-display font-bold text-academy-primary text-sm uppercase tracking-wider group-hover:text-academy-accent transition-colors duration-300">Catégorie</span>
                    <svg class="w-4 h-4 text-text-muted/60 transition-transform duration-300" :class="{ 'rotate-180': openCategories }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openCategories" x-collapse class="mt-4 space-y-2.5">
                    @foreach($categories as $key => $label)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" value="{{ $key }}" x-model="filters.categories" class="w-4 h-4 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 transition-colors duration-200">
                            <span class="ml-3 text-sm text-text font-sans group-hover:text-academy-primary transition-colors duration-300">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Niveau -->
            <div class="border-b border-border pb-5 mb-5">
                <button @click="openLevels = !openLevels" class="flex items-center justify-between w-full text-left group">
                    <span class="font-display font-bold text-academy-primary text-sm uppercase tracking-wider group-hover:text-academy-accent transition-colors duration-300">Niveau</span>
                    <svg class="w-4 h-4 text-text-muted/60 transition-transform duration-300" :class="{ 'rotate-180': openLevels }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openLevels" x-collapse class="mt-4 space-y-2.5">
                    @foreach($levels as $key => $label)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" value="{{ $key }}" x-model="filters.levels" class="w-4 h-4 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 transition-colors duration-200">
                            <span class="ml-3 text-sm text-text font-sans group-hover:text-academy-primary transition-colors duration-300">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Format -->
            <div>
                <button @click="openFormats = !openFormats" class="flex items-center justify-between w-full text-left group">
                    <span class="font-display font-bold text-academy-primary text-sm uppercase tracking-wider group-hover:text-academy-accent transition-colors duration-300">Format</span>
                    <svg class="w-4 h-4 text-text-muted/60 transition-transform duration-300" :class="{ 'rotate-180': openFormats }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="openFormats" x-collapse class="mt-4 space-y-2.5">
                    @foreach($formats as $key => $label)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" value="{{ $key }}" x-model="filters.formats" class="w-4 h-4 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 transition-colors duration-200">
                            <span class="ml-3 text-sm text-text font-sans group-hover:text-academy-primary transition-colors duration-300">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- CTA latéral (Premium) -->
        <div class="bg-academy-primary rounded-2xl p-6 text-white relative overflow-hidden group">
            <!-- Élément décoratif subtil -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-academy-accent/10 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none group-hover:bg-academy-accent/20 transition-all duration-500"></div>
            
            <div class="relative z-10">
                <h4 class="font-display font-bold text-lg mb-2 tracking-tight">Besoin d'aide ?</h4>
                <p class="text-sm text-white/70 font-sans mb-5 leading-relaxed">Nos conseillers vous accompagnent dans le choix de votre formation idéale.</p>
                <a href="https://wa.me/2290155990498" target="_blank" rel="noopener noreferrer" class="inline-flex items-center bg-academy-accent text-academy-primary px-4 py-3 rounded-xl font-display font-bold text-sm hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    Discuter sur WhatsApp
                </a>
            </div>
        </div>
    </div>
</aside>