@props([
    'image',
    'category',
    'categoryColor' => 'bg-accent text-primary',
    'title',
    'description',
    'duration',
    'level',
    'format',
    'price',
    'students' => null,
    'rating' => null,
    'slug' => '#'
])

<article class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-accent/40 hover:shadow-card transition-all duration-500 flex flex-col" data-aos="fade-up">

    <!-- Image avec badge catégorie -->
    <div class="relative overflow-hidden aspect-[16/10] bg-gray-100">
        <img
            src="{{ $image }}"
            alt="{{ $title }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
            loading="lazy"
        >
        <div class="absolute top-4 left-4">
            <span class="px-3 py-1.5 {{ $categoryColor }} text-xs font-bold uppercase tracking-wider rounded-full shadow-sm backdrop-blur-sm">
                {{ $category }}
            </span>
        </div>
        @if($rating)
            <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-full flex items-center space-x-1 shadow-sm">
                <svg class="w-3.5 h-3.5 text-accent" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                <span class="text-xs font-bold text-primary">{{ $rating }}</span>
            </div>
        @endif
    </div>

    <!-- Contenu -->
    <div class="p-6 flex flex-col flex-grow">
        <h3 class="text-xl font-display font-bold text-primary mb-2 group-hover:text-accent transition-colors line-clamp-2 leading-tight">
            <a href="{{ $slug }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded">
                {{ $title }}
            </a>
        </h3>

        <p class="text-sm text-gray-600 mb-5 line-clamp-2 flex-grow leading-relaxed">
            {{ $description }}
        </p>

        <!-- Métadonnées -->
        <div class="flex flex-wrap gap-2 mb-5">
            <span class="inline-flex items-center px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded-md border border-gray-100">
                <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $duration }}
            </span>
            <span class="inline-flex items-center px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded-md border border-gray-100">
                <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                {{ $level }}
            </span>
            <span class="inline-flex items-center px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded-md border border-gray-100">
                <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                {{ $format }}
            </span>
        </div>

        <!-- Footer : Prix + CTA -->
        <div class="flex items-center justify-between pt-5 border-t border-gray-100">
            <div>
                <div class="text-xs text-gray-500 mb-0.5">À partir de</div>
                <div class="text-lg font-display font-extrabold text-primary">{{ $price }}</div>
            </div>
            <a href="{{ $slug }}" class="bg-primary text-white px-4 py-2.5 rounded-lg font-bold text-sm hover:bg-accent hover:text-primary transition-all duration-300 flex items-center group/btn">
                Détails
                <svg class="w-4 h-4 ml-1.5 transform group-hover/btn:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</article>
