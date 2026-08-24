@props(['album', 'media'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header de l'album -->
        <div class="mb-12" data-aos="fade-up">
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-6">
                <a href="{{ route('academy.gallery') }}" class="hover:text-accent transition-colors">Galerie</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-primary font-semibold">{{ $album['title'] }}</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div>
                    <span class="inline-block px-3 py-1 bg-accent/10 text-accent-dark text-xs font-bold uppercase tracking-wider rounded-full mb-4">
                        {{ $album['year'] }}
                    </span>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mb-4">
                        {{ $album['title'] }}
                    </h1>
                    <p class="text-lg text-gray-600 max-w-2xl">
                        {{ $album['description'] }}
                    </p>
                </div>

                <div class="flex items-center space-x-6 text-sm">
                    <div class="flex items-center space-x-2 text-gray-600">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="font-bold">{{ $album['mediaCount'] }} photos</span>
                    </div>
                    <div class="flex items-center space-x-2 text-gray-600">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="font-bold">{{ $album['videoCount'] }} vidéos</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres type de média -->
        <div class="flex items-center space-x-3 mb-8" x-data="{ activeFilter: 'all' }">
            <button @click="activeFilter = 'all'" :class="{ 'bg-primary text-white': activeFilter === 'all', 'bg-white text-gray-600': activeFilter !== 'all' }" class="px-4 py-2 rounded-lg text-sm font-bold transition-all">Tous</button>
            <button @click="activeFilter = 'image'" :class="{ 'bg-primary text-white': activeFilter === 'image', 'bg-white text-gray-600': activeFilter !== 'image' }" class="px-4 py-2 rounded-lg text-sm font-bold transition-all">Photos</button>
            <button @click="activeFilter = 'video'" :class="{ 'bg-primary text-white': activeFilter === 'video', 'bg-white text-gray-600': activeFilter !== 'video' }" class="px-4 py-2 rounded-lg text-sm font-bold transition-all">Vidéos</button>
        </div>

        <!-- Masonry Grid -->
        <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4" x-data="{ activeFilter: 'all' }">
            @foreach($media as $index => $item)
                <div
                    x-show="activeFilter === 'all' || activeFilter === '{{ $item['type'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="break-inside-avoid group relative rounded-xl overflow-hidden cursor-pointer"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 50 }}"
                    @click="$dispatch('open-lightbox', { src: '{{ $item['src'] }}', alt: '{{ $item['alt'] }}', type: '{{ $item['type'] }}', index: {{ $index }} })"
                >
                    <img
                        src="{{ $item['src'] }}"
                        alt="{{ $item['alt'] }}"
                        class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                        loading="lazy"
                    >

                    <!-- Overlay au hover -->
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <p class="text-white text-sm font-semibold">{{ $item['alt'] }}</p>
                        </div>
                    </div>

                    <!-- Badge vidéo -->
                    @if($item['type'] === 'video')
                        <div class="absolute top-4 right-4 w-10 h-10 bg-accent rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-5 h-5 text-primary ml-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
