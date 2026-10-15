@props([
    'title',
    'excerpt',
    'category',
    'date',
    'readTime',
    'image',
    'slug'
])

<section class="py-12 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('blog.show', $slug) }}" class="group block focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-background rounded-3xl">
            <div class="grid lg:grid-cols-2 gap-0 lg:gap-0 bg-surface rounded-3xl overflow-hidden border border-border hover:border-services-accent/40 hover:shadow-2xl hover:shadow-services-primary/5 transition-all duration-500">

                {{-- Image --}}
                <div class="relative aspect-[4/3] lg:aspect-auto lg:h-[500px] overflow-hidden bg-background">
                    <img src="{{ $image }}" 
                         alt="Article à la une : {{ $title }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                         loading="lazy">
                    
                    {{-- Badge Catégorie sur l'image (Style Premium avec Backdrop Blur) --}}
                    <div class="absolute top-6 left-6">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-surface/90 backdrop-blur-md text-services-primary text-xs font-bold uppercase tracking-wider border border-border shadow-sm">
                            {{ $category }}
                        </span>
                    </div>
                </div>

                {{-- Contenu --}}
                <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                    {{-- Méta-données --}}
                    <div class="flex items-center space-x-3 text-sm text-text-muted font-sans mb-6">
                        <span class="font-medium">{{ $date }}</span>
                        <span class="w-1 h-1 bg-text-muted rounded-full"></span>
                        <span>{{ $readTime }} de lecture</span>
                    </div>

                    {{-- Titre --}}
                    <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mb-6 leading-tight tracking-tight group-hover:text-services-secondary transition-colors duration-300">
                        {{ $title }}
                    </h2>

                    {{-- Extrait --}}
                    <p class="text-lg text-text-muted font-sans mb-8 leading-relaxed line-clamp-3">
                        {{ $excerpt }}
                    </p>

                    {{-- CTA --}}
                    <div class="inline-flex items-center text-services-primary font-display font-bold text-base group-hover:text-services-accent transition-colors duration-300">
                        <span>Lire l'article complet</span>
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </a>
    </div>
</section>