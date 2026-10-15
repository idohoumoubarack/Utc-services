@props(['years', 'defaultYear'])

<nav 
    class="sticky top-20 z-40 bg-surface/95 backdrop-blur-md border-b border-border shadow-sm"
    x-data="{ 
        activeYear: '{{ $defaultYear }}',
        init() {
            // Synchronisation avec le state parent (page principale)
            this.$watch('activeYear', (value) => {
                window.dispatchEvent(new CustomEvent('year-changed', { detail: { year: value } }));
            });
        }
    }"
    role="tablist"
    aria-label="Sélection de la promotion"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-center space-x-2 py-4 overflow-x-auto no-scrollbar gap-2">
            @foreach($years as $year)
                @php
                    $isActive = "activeYear === '{$year}'";
                @endphp
                
                <button
                    @click="activeYear = '{{ $year }}'"
                    :class="{{ $isActive }} 
                        ? 'bg-academy-primary text-white shadow-lg shadow-academy-primary/20 border-academy-primary' 
                        : 'bg-background text-text-muted border-border hover:bg-academy-primary/5 hover:text-academy-primary hover:border-academy-accent/30'"
                    class="group relative px-6 py-2.5 rounded-xl text-sm font-display font-bold transition-all duration-300 whitespace-nowrap border focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
                    :aria-selected="{{ $isActive }} ? 'true' : 'false'"
                    role="tab"
                    tabindex="0"
                    aria-label="Voir la promotion {{ $year }}"
                >
                    <!-- Texte -->
                    <span class="relative z-10">Promotion {{ $year }}</span>
                    
                    <!-- Indicateur actif (point lumineux doré) -->
                    <span 
                        x-show="{{ $isActive }}"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-0"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="absolute top-1 right-1.5 w-1.5 h-1.5 bg-academy-accent rounded-full shadow-[0_0_8px_rgba(252,215,11,0.8)]"
                        aria-hidden="true"
                    ></span>
                </button>
            @endforeach
        </div>
    </div>
</nav>

{{-- Styles pour masquer la scrollbar tout en conservant le scroll --}}
<style>
    .no-scrollbar::-webkit-scrollbar { 
        display: none; 
    }
    .no-scrollbar { 
        -ms-overflow-style: none; 
        scrollbar-width: none; 
    }
</style>