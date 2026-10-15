@props([
    'filter',
    'category',
    'title',
    'excerpt',
    'date',
    'readTime',
    'image',
    'slug',
    'delay' => 0
])

<a href="{{ route('blog.show', $slug) }}" 
   class="group block h-full bg-surface rounded-2xl overflow-hidden border border-border hover:border-services-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-500 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2"
   x-show="filter === 'all' || filter === '{{ $filter }}'"
   x-transition:enter="transition ease-out duration-300"
   x-transition:enter-start="opacity-0 scale-95"
   x-transition:enter-end="opacity-100 scale-100"
   data-aos="fade-up"
   data-aos-delay="{{ $delay }}"
   aria-label="Lire l'article : {{ $title }}">

    {{-- Image --}}
    <div class="relative h-56 overflow-hidden bg-background">
        <img src="{{ $image }}" 
             alt="Article : {{ $title }}" 
             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" 
             loading="lazy">
        
        {{-- Badge Catégorie (Style Glassmorphism) --}}
        <div class="absolute top-4 left-4">
            <span class="bg-surface/95 backdrop-blur-sm text-services-primary px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm border border-border">
                {{ $category }}
            </span>
        </div>
    </div>

    {{-- Contenu --}}
    <div class="p-6 flex flex-col flex-grow">
        <h3 class="text-xl font-display font-bold text-services-primary mb-3 group-hover:text-services-accent transition-colors duration-300 leading-tight line-clamp-2">
            {{ $title }}
        </h3>

        <p class="text-text-muted text-sm leading-relaxed mb-6 flex-grow line-clamp-3">
            {{ $excerpt }}
        </p>

        {{-- Méta-données (Date & Temps de lecture) --}}
        <div class="flex items-center justify-between pt-4 border-t border-border text-xs text-text-muted font-sans">
            <span>{{ $date }}</span>
            <div class="flex items-center space-x-2">
                <span class="w-1 h-1 bg-text-muted rounded-full"></span>
                <span>{{ $readTime }}</span>
            </div>
        </div>
    </div>
</a>