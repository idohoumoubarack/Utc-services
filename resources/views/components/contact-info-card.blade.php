@props(['icon', 'title', 'content', 'link' => null])

<div class="bg-surface p-8 rounded-3xl border border-border shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-500 group" data-aos="fade-up">
    
    {{-- Icône avec effet Glow et Scale au hover (Style Premium) --}}
    <div class="w-14 h-14 bg-services-accent rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-all duration-500">
        <svg class="w-7 h-7 text-services-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
        </svg>
    </div>

    {{-- Typographie hiérarchisée --}}
    <h3 class="text-xl font-display font-bold text-services-primary mb-3 tracking-tight">
        {{ $title }}
    </h3>
    
    <p class="text-text-muted font-sans mb-6 leading-relaxed">
        {!! $content !!}
    </p>

    {{-- Lien d'action avec micro-interaction et sécurité --}}
    @if($link)
        <a href="{{ $link['url'] }}" 
           target="{{ $link['external'] ? '_blank' : '_self' }}"
           {{ $link['external'] ? 'rel="noopener noreferrer"' : '' }}
           class="inline-flex items-center text-services-secondary font-bold hover:text-services-accent transition-colors duration-300 group/link focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-surface rounded-md">
            {{ $link['text'] }}
            <svg class="w-4 h-4 ml-1.5 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </a>
    @endif
</div>