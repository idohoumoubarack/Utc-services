@props(['categories', 'levels', 'formats'])

<div
    x-data="{ open: false }"
    class="lg:hidden fixed bottom-0 left-0 right-0 z-40"
>
    <!-- Bouton flottant pour ouvrir les filtres (Premium avec glow) -->
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50">
        <button
            @click="open = true"
            class="bg-academy-primary text-white px-6 py-3.5 rounded-full shadow-lg shadow-academy-primary/30 flex items-center space-x-2 font-display font-bold text-sm hover:bg-academy-primary-dark hover:shadow-[0_0_20px_rgba(46,62,80,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
            aria-label="Ouvrir les filtres de formation"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            <span>Filtres</span>
        </button>
    </div>

    <!-- Backdrop (Verrouillage visuel) -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-academy-primary/60 backdrop-blur-sm z-40"
        @click="open = false"
        style="display: none;"
        aria-hidden="true"
    ></div>

    <!-- Drawer (Sheet mobile premium) -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 bg-surface rounded-t-3xl z-50 max-h-[85vh] overflow-y-auto shadow-2xl shadow-academy-primary/20 border-t border-border"
        style="display: none;"
        @keydown.escape.window="open = false"
        role="dialog"
        aria-modal="true"
        aria-labelledby="filters-title"
    >
        <!-- Handle + Bouton fermer -->
        <div class="sticky top-0 bg-surface pt-4 pb-3 px-6 border-b border-border flex items-center justify-between z-10">
            <div class="w-12 h-1.5 bg-border rounded-full mx-auto"></div>
            <button 
                @click="open = false" 
                class="absolute right-4 top-4 w-9 h-9 rounded-full bg-background border border-border flex items-center justify-center hover:bg-academy-primary hover:text-white hover:border-academy-primary transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent"
                aria-label="Fermer les filtres"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 space-y-6">
            <h3 id="filters-title" class="font-display font-bold text-academy-primary text-xl tracking-tight">Filtrer les formations</h3>

            <!-- Catégories -->
            <div>
                <h4 class="font-display font-bold text-academy-primary text-sm uppercase tracking-wider mb-3 flex items-center">
                    <span class="w-1 h-4 bg-academy-accent rounded-full mr-2"></span>
                    Catégorie
                </h4>
                <div class="space-y-2.5">
                    @foreach($categories as $key => $label)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" value="{{ $key }}" class="w-4 h-4 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 transition-colors">
                            <span class="ml-3 text-sm text-text font-sans group-hover:text-academy-primary transition-colors">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Niveau -->
            <div>
                <h4 class="font-display font-bold text-academy-primary text-sm uppercase tracking-wider mb-3 flex items-center">
                    <span class="w-1 h-4 bg-academy-accent rounded-full mr-2"></span>
                    Niveau
                </h4>
                <div class="space-y-2.5">
                    @foreach($levels as $key => $label)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" value="{{ $key }}" class="w-4 h-4 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 transition-colors">
                            <span class="ml-3 text-sm text-text font-sans group-hover:text-academy-primary transition-colors">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Format -->
            <div>
                <h4 class="font-display font-bold text-academy-primary text-sm uppercase tracking-wider mb-3 flex items-center">
                    <span class="w-1 h-4 bg-academy-accent rounded-full mr-2"></span>
                    Format
                </h4>
                <div class="space-y-2.5">
                    @foreach($formats as $key => $label)
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" value="{{ $key }}" class="w-4 h-4 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 transition-colors">
                            <span class="ml-3 text-sm text-text font-sans group-hover:text-academy-primary transition-colors">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex flex-col gap-3 pt-4 border-t border-border">
                <button 
                    @click="open = false"
                    class="w-full bg-academy-accent text-academy-primary py-3.5 rounded-xl font-display font-bold hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                >
                    Appliquer les filtres
                </button>
                <button 
                    @click="open = false"
                    class="w-full bg-background text-text-muted border border-border py-3.5 rounded-xl font-display font-bold hover:bg-academy-primary hover:text-white hover:border-academy-primary transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                >
                    Réinitialiser
                </button>
            </div>
        </div>
    </div>
</div>