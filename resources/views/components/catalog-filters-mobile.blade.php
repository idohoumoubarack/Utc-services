@props(['categories', 'levels', 'formats'])

<div
    x-data="{ open: false }"
    class="lg:hidden fixed bottom-0 left-0 right-0 z-40"
>
    <!-- Bouton flottant pour ouvrir les filtres -->
    <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50">
        <button
            @click="open = true"
            class="bg-primary text-white px-6 py-3 rounded-full shadow-lg shadow-primary/30 flex items-center space-x-2 font-bold text-sm hover:bg-primary-dark transition-colors"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            <span>Filtres</span>
        </button>
    </div>

    <!-- Backdrop -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-primary/60 backdrop-blur-sm z-40"
        @click="open = false"
        style="display: none;"
    ></div>

    <!-- Drawer -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="fixed bottom-0 left-0 right-0 bg-white rounded-t-3xl z-50 max-h-[85vh] overflow-y-auto"
        style="display: none;"
        @keydown.escape.window="open = false"
    >
        <!-- Handle -->
        <div class="sticky top-0 bg-white pt-4 pb-3 px-6 border-b border-gray-100 flex items-center justify-between">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto"></div>
            <button @click="open = false" class="absolute right-4 top-4 w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 space-y-6">
            <h3 class="font-display font-bold text-primary text-xl">Filtrer les formations</h3>

            <!-- Catégories -->
            <div>
                <h4 class="font-bold text-primary text-sm uppercase tracking-wider mb-3">Catégorie</h4>
                <div class="space-y-2.5">
                    @foreach($categories as $key => $label)
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" value="{{ $key }}" class="w-4 h-4 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0">
                            <span class="ml-3 text-sm text-gray-700">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Niveau -->
            <div>
                <h4 class="font-bold text-primary text-sm uppercase tracking-wider mb-3">Niveau</h4>
                <div class="space-y-2.5">
                    @foreach($levels as $key => $label)
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" value="{{ $key }}" class="w-4 h-4 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0">
                            <span class="ml-3 text-sm text-gray-700">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Format -->
            <div>
                <h4 class="font-bold text-primary text-sm uppercase tracking-wider mb-3">Format</h4>
                <div class="space-y-2.5">
                    @foreach($formats as $key => $label)
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" value="{{ $key }}" class="w-4 h-4 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0">
                            <span class="ml-3 text-sm text-gray-700">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <button class="w-full bg-primary text-white py-3.5 rounded-xl font-bold hover:bg-primary-dark transition-colors">
                Appliquer les filtres
            </button>
        </div>
    </div>
</div>
