@props(['categories', 'mentors'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ activeCategory: 'all' }">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-8">Rencontrez notre réseau</h2>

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
            @foreach($mentors as $index => $mentor)
                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $mentor['category'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group bg-white rounded-2xl p-8 border border-gray-100 hover:border-[#FDD500] hover:shadow-xl hover:-translate-y-1 transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 100 }}"
                >
                    <!-- En-tête : Photo et Infos -->
                    <div class="flex items-center space-x-4 mb-6">
                        <img src="{{ $mentor['image'] }}" alt="{{ $mentor['name'] }}" class="w-16 h-16 rounded-full object-cover border-2 border-gray-100 group-hover:border-[#FDD500] transition-colors">
                        <div>
                            <h3 class="text-lg font-display font-bold text-[#2D3E51] group-hover:text-[#FDD500] transition-colors leading-tight">{{ $mentor['name'] }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $mentor['role'] }}</p>
                        </div>
                    </div>

                    <!-- Bio -->
                    <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">
                        {{ $mentor['bio'] }}
                    </p>

                    <!-- Tags d'expertise -->
                    <div class="flex flex-wrap gap-2 mb-6">
                        @foreach($mentor['expertise'] as $skill)
                            <span class="px-2.5 py-1 bg-gray-50 text-gray-600 text-xs font-medium rounded-md border border-gray-100">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Footer : Lien LinkedIn -->
                    <div class="pt-6 border-t border-gray-100 flex justify-end">
                        <a href="{{ $mentor['linkedin'] }}" target="_blank" class="inline-flex items-center text-sm font-bold text-[#2D3E51] hover:text-[#FDD500] transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            Voir le profil
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
