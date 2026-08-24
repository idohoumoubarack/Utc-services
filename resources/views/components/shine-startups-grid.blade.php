@props(['categories', 'startups'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ activeCategory: 'all' }">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-8">Notre portefeuille</h2>

            <!-- Filtres -->
            <div class="flex flex-wrap justify-center gap-3">
                @foreach($categories as $key => $label)
                    <button
                        @click="activeCategory = '{{ $key }}'"
                        :class="{ 'bg-[#2D3E51] text-white shadow-lg': activeCategory === '{{ $key }}', 'bg-white text-gray-600 hover:bg-gray-100': activeCategory !== '{{ $key }}' }"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grille -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($startups as $index => $startup)
                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $startup['sector'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#FDD500] hover:shadow-xl hover:-translate-y-1 transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 100 }}"
                >
                    <div class="relative h-48 overflow-hidden bg-gray-100">
                        <img src="{{ $startup['image'] }}" alt="{{ $startup['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
                        <div class="absolute top-4 right-4">
                            <span class="bg-white/90 backdrop-blur-sm text-[#2D3E51] px-3 py-1 rounded-full text-xs font-bold shadow-sm">{{ $startup['stage'] }}</span>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-display font-bold text-[#2D3E51] group-hover:text-[#FDD500] transition-colors">{{ $startup['name'] }}</h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-4">par {{ $startup['founder'] }}</p>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">{{ $startup['description'] }}</p>

                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-sm font-bold text-[#2D3E51]">{{ $startup['metric'] }}</span>
                            <a href="#" class="text-sm font-bold text-[#FDD500] hover:text-[#E5C200] flex items-center transition-colors">
                                Voir le profil
                                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
