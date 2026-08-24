@props(['pastEvents'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Retours en images</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mt-4 mb-6">Ils ont fait vibrer la communauté</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Découvrez l'énergie de nos précédents événements et les projets qui y sont nés.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($pastEvents as $index => $event)
                <div class="group relative rounded-2xl overflow-hidden h-80 cursor-pointer" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2D3E51] via-[#2D3E51]/50 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                    
                    <!-- Contenu -->
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <span class="inline-block px-2.5 py-1 bg-[#FDD500] text-[#2D3E51] text-xs font-bold uppercase tracking-wider rounded-md mb-3">
                            {{ $event['type'] }}
                        </span>
                        <h3 class="text-xl font-display font-bold mb-2">{{ $event['title'] }}</h3>
                        <div class="flex items-center text-sm text-gray-300">
                            <svg class="w-4 h-4 mr-1.5 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            {{ $event['metric'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>