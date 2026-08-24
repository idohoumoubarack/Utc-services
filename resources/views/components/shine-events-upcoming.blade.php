@props(['categories', 'upcomingEvents'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ activeCategory: 'all' }">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Agenda</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mt-4 mb-8">Prochains événements</h2>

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

        <!-- Grille des événements -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($upcomingEvents as $index => $event)
                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $event['type'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#FDD500] hover:shadow-xl hover:-translate-y-1 transition-all duration-500 flex flex-col"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 100 }}"
                >
                    <!-- Bloc Date -->
                    <div class="bg-[#2D3E51] p-6 text-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-[#FDD500]/5 group-hover:bg-[#FDD500]/10 transition-colors"></div>
                        <div class="relative z-10">
                            <div class="text-4xl font-display font-extrabold text-[#FDD500] leading-none mb-1">{{ $event['date'] }}</div>
                            <div class="text-sm font-bold text-white uppercase tracking-wider">{{ $event['month'] }}</div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6 flex flex-col flex-grow">
                        <span class="inline-block self-start px-2.5 py-1 bg-[#FDD500]/10 text-[#2D3E51] text-xs font-bold uppercase tracking-wider rounded-md mb-4">
                            {{ $categories[$event['type']] }}
                        </span>

                        <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-3 group-hover:text-[#FDD500] transition-colors leading-tight">
                            {{ $event['title'] }}
                        </h3>

                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow line-clamp-3">
                            {{ $event['description'] }}
                        </p>

                        <!-- Métadonnées -->
                        <div class="space-y-2 mb-6 text-xs text-gray-500">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $event['time'] }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $event['location'] }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                {{ $event['spots'] }} places restantes
                            </div>
                        </div>

                        <a href="#" class="block w-full bg-[#2D3E51] text-white text-center px-4 py-3 rounded-xl font-bold text-sm hover:bg-[#FDD500] hover:text-[#2D3E51] transition-all duration-300">
                            S'inscrire gratuitement
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
