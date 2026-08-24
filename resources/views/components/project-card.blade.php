@props(['image', 'category', 'title', 'description', 'tags', 'filter'])

<div x-show="filter === 'all' || filter === '{{ $filter }}'"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-accent/30 hover:shadow-card transition-all duration-500"
     data-aos="fade-up">

    <!-- Image -->
    <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
        <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
        <div class="absolute inset-0 bg-primary/0 group-hover:bg-primary/10 transition-colors duration-500"></div>
    </div>

    <!-- Contenu -->
    <div class="p-6">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-accent uppercase tracking-wider">{{ $category }}</span>
            <svg class="w-5 h-5 text-gray-400 group-hover:text-primary group-hover:translate-x-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
        </div>

        <h3 class="text-xl font-display font-bold text-primary mb-2 group-hover:text-accent transition-colors">{{ $title }}</h3>
        <p class="text-sm text-gray-600 mb-5 line-clamp-2">{{ $description }}</p>

        <!-- Tags Technologies -->
        <div class="flex flex-wrap gap-2">
            @foreach($tags as $tag)
                <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded-md border border-gray-100">
                    {{ $tag }}
                </span>
            @endforeach
        </div>
    </div>
</div>
