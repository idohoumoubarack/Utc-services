@props(['icon', 'title', 'content', 'link' => null])

<div class="bg-white p-8 rounded-2xl shadow-card border border-gray-100 hover:border-accent/50 hover:shadow-xl transition-all duration-500 group" data-aos="fade-up">
    <div class="w-14 h-14 bg-primary/5 rounded-xl flex items-center justify-center mb-6 group-hover:bg-accent transition-colors duration-500">
        <svg class="w-7 h-7 text-primary group-hover:text-primary-dark transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
        </svg>
    </div>

    <h3 class="text-xl font-display font-bold text-primary mb-3">{{ $title }}</h3>
    <p class="text-gray-600 mb-4 leading-relaxed">{{ $content }}</p>

    @if($link)
        <a href="{{ $link['url'] }}" target="{{ $link['external'] ? '_blank' : '_self' }}" class="inline-flex items-center text-accent font-bold hover:text-accent-dark transition-colors">
            {{ $link['text'] }}
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    @endif
</div>
