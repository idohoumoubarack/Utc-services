<div class="relative" x-data="{ open: false, selected: 'popular' }">
    <button
        @click="open = !open"
        @click.outside="open = false"
        class="flex items-center space-x-2 bg-white border border-gray-200 px-4 py-2.5 rounded-lg text-sm font-semibold text-primary hover:border-accent transition-colors"
    >
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
        </svg>
        <span x-text="selected === 'popular' ? 'Plus populaires' : (selected === 'new' ? 'Plus récentes' : (selected === 'duration' ? 'Durée croissante' : 'Prix croissant'))"></span>
        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-30"
        style="display: none;"
    >
        <div class="p-2">
            <button @click="selected = 'popular'; open = false" class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors flex items-center justify-between" :class="{ 'bg-accent/10 text-primary font-bold': selected === 'popular', 'text-gray-700': selected !== 'popular' }">
                <span>Plus populaires</span>
                <svg x-show="selected === 'popular'" class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </button>
            <button @click="selected = 'new'; open = false" class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors flex items-center justify-between" :class="{ 'bg-accent/10 text-primary font-bold': selected === 'new', 'text-gray-700': selected !== 'new' }">
                <span>Plus récentes</span>
                <svg x-show="selected === 'new'" class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </button>
            <button @click="selected = 'duration'; open = false" class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors flex items-center justify-between" :class="{ 'bg-accent/10 text-primary font-bold': selected === 'duration', 'text-gray-700': selected !== 'duration' }">
                <span>Durée croissante</span>
                <svg x-show="selected === 'duration'" class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </button>
            <button @click="selected = 'price'; open = false" class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-gray-50 transition-colors flex items-center justify-between" :class="{ 'bg-accent/10 text-primary font-bold': selected === 'price', 'text-gray-700': selected !== 'price' }">
                <span>Prix croissant</span>
                <svg x-show="selected === 'price'" class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </button>
        </div>
    </div>
</div>
