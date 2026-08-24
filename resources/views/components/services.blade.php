@props(['homeServices' => []])

<section class="py-24 bg-[#FAFAFA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Nos prestations</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-[#2D3E51] mt-4 mb-6">
                Ce que nous offrons
            </h2>
            <p class="text-lg text-gray-600">
                Des solutions complètes et sur mesure pour votre développement professionnel et entrepreneurial.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($homeServices as $index => $service)
                <div class="group bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-2xl hover:border-[#FDD500] hover:-translate-y-2 transition-all duration-500"
                    data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-14 h-14 bg-[#2D3E51]/5 rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#FDD500] transition-colors duration-500">
                        <svg class="w-7 h-7 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service['icon'] }}"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#2D3E51] mb-3 group-hover:text-[#2D3E51] transition-colors">{{ $service['title'] }}</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">{{ $service['desc'] }}</p>
                    <a href="{{ route('services.show', $service['slug']) }}" class="inline-flex items-center text-sm font-bold text-[#2D3E51] group-hover:text-[#FDD500] transition-colors">
                        En savoir plus
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                    <p class="text-gray-500 font-medium">Nos prestations seront bientôt affichées ici.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-16" data-aos="fade-up" data-aos-delay="400">
            <a href="{{ route('prestations') }}" class="inline-flex items-center space-x-2 bg-[#2D3E51] text-white px-8 py-4 rounded-xl font-bold hover:bg-[#1A2530] hover:shadow-lg hover:shadow-[#2D3E51]/20 transition-all duration-300">
                <span>Voir toutes nos prestations</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</section>