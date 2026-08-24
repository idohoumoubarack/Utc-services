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
   class="group block h-full bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
   x-show="filter === 'all' || filter === '{{ $filter }}'"
   x-transition:enter="transition ease-out duration-300"
   x-transition:enter-start="opacity-0 scale-95"
   x-transition:enter-end="opacity-100 scale-100"
   data-aos="fade-up"
   data-aos-delay="{{ $delay }}"
   aria-label="Lire l'article : {{ $title }}">

    <div class="relative h-56 overflow-hidden bg-gray-100">
        <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
        <div class="absolute top-4 left-4">
            <span class="bg-white/95 backdrop-blur-sm text-primary px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm">
                {{ $category }}
            </span>
        </div>
    </div>

    <div class="p-6 flex flex-col flex-grow">
        <h3 class="text-xl font-display font-bold text-primary mb-3 group-hover:text-accent-dark transition-colors leading-tight line-clamp-2">
            {{ $title }}
        </h3>

        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow line-clamp-3">
            {{ $excerpt }}
        </p>

        <div class="flex items-center justify-between pt-4 border-t border-gray-100 text-xs text-gray-500">
            <span>{{ $date }}</span>
            <div class="flex items-center space-x-2">
                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                <span>{{ $readTime }}</span>
            </div>
        </div>
    </div>
</a>
