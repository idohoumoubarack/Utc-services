<div class="relative" x-data="{ open: false, selected: 'popular' }">
    <button
        @click="open = !open"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        class="flex items-center space-x-2 bg-surface border border-border px-4 py-2.5 rounded-xl text-sm font-semibold text-academy-primary hover:border-academy-accent hover:text-academy-accent transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background"
        :aria-expanded="open"
        aria-haspopup="true"
        aria-label="Trier les formations"
    >
        <svg class="w-4 h-4 text-text-muted/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
        </svg>
        <span x-text="selected === 'popular' ? 'Plus populaires' : (selected === 'new' ? 'Plus récentes' : (selected === 'duration' ? 'Durée croissante' : 'Prix croissant'))"></span>
        <svg class="w-4 h-4 text-text-muted/60 transition-transform duration-300" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        class="absolute right-0 mt-2 w-56 bg-surface rounded-xl shadow-xl shadow-academy-primary/10 border border-border overflow-hidden z-30"
        style="display: none;"
        role="menu"
        aria-orientation="vertical"
    >
        <div class="p-2">
            <button 
                @click="selected = 'popular'; open = false" 
                class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition-all duration-200 flex items-center justify-between group" 
                :class="selected === 'popular' ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-text hover:bg-academy-primary/5 hover:text-academy-primary'"
                role="menuitem"
            >
                <span>Plus populaires</span>
                <svg x-show="selected === 'popular'" class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </button>
            
            <button 
                @click="selected = 'new'; open = false" 
                class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition-all duration-200 flex items-center justify-between group" 
                :class="selected === 'new' ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-text hover:bg-academy-primary/5 hover:text-academy-primary'"
                role="menuitem"
            >
                <span>Plus récentes</span>
                <svg x-show="selected === 'new'" class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </button>
            
            <button 
                @click="selected = 'duration'; open = false" 
                class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition-all duration-200 flex items-center justify-between group" 
                :class="selected === 'duration' ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-text hover:bg-academy-primary/5 hover:text-academy-primary'"
                role="menuitem"
            >
                <span>Durée croissante</span>
                <svg x-show="selected === 'duration'" class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </button>
            
            <button 
                @click="selected = 'price'; open = false" 
                class="w-full text-left px-3 py-2.5 rounded-lg text-sm transition-all duration-200 flex items-center justify-between group" 
                :class="selected === 'price' ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-text hover:bg-academy-primary/5 hover:text-academy-primary'"
                role="menuitem"
            >
                <span>Prix croissant</span>
                <svg x-show="selected === 'price'" class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </button>
        </div>
    </div>
</div>