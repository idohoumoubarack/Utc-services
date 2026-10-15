@props([
    'image',
    'category',
    'title',
    'description',
    'tags',
    'filter',
    'delay' => 0
])

<div x-show="filter === 'all' || filter === '{{ $filter }}'"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     class="group bg-surface rounded-2xl overflow-hidden border border-border hover:border-services-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-500 cursor-pointer"
     data-aos="fade-up"
     data-aos-delay="{{ $delay }}">

    <!-- Image -->
    <div class="relative overflow-hidden aspect-[4/3] bg-background">
        <img src="{{ $image }}" 
             alt="Projet : {{ $title }}" 
             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out"
             loading="lazy">
        <!-- Overlay subtil au survol -->
        <div class="absolute inset-0 bg-services-primary/0 group-hover:bg-services-primary/10 transition-colors duration-500"></div>
    </div>

    <!-- Contenu -->
    <div class="p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-services-accent uppercase tracking-wider">{{ $category }}</span>
            <svg class="w-5 h-5 text-text-muted group-hover:text-services-primary group-hover:translate-x-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </div>

        <h3 class="text-xl font-display font-bold text-services-primary mb-2 group-hover:text-services-accent transition-colors duration-300">
            {{ $title }}
        </h3>
        
        <p class="text-sm text-text-muted font-sans mb-5 line-clamp-2 leading-relaxed">
            {{ $description }}
        </p>

        <!-- Tags Technologies -->
        <div class="flex flex-wrap gap-2">
            @foreach($tags as $tag)
                <span class="px-2.5 py-1 bg-background text-text text-xs font-medium rounded-md border border-border transition-colors duration-300 group-hover:border-services-accent/30 group-hover:text-services-primary">
                    {{ $tag }}
                </span>
            @endforeach
        </div>
    </div>
</div>