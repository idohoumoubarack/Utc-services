@props(['question', 'answer'])

<div class="border-b border-gray-100 last:border-0" x-data="{ open: false }">
    <button
        @click="open = !open"
        class="w-full flex items-center justify-between py-6 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 rounded-lg transition-all"
        :aria-expanded="open"
    >
        <span class="text-lg font-display font-bold text-primary pr-8" :class="{ 'text-accent-dark': open }">
            {{ $question }}
        </span>
        <span class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center transition-transform duration-300" :class="{ 'rotate-180 bg-accent/20': open }">
            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </span>
    </button>
    <div
        x-show="open"
        x-collapse
        class="pb-6 text-gray-600 leading-relaxed pr-12"
        style="display: none;"
    >
        {!! $answer !!}
    </div>
</div>
