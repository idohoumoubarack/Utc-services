@props(['caseStudy'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Étude de cas</span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-[#2D3E51] mt-4">
                Résultats concrets
            </h2>
        </div>

        <div class="bg-gray-50 rounded-3xl overflow-hidden border border-gray-100" data-aos="fade-up">
            <div class="grid lg:grid-cols-2">
                <!-- Image -->
                <div class="relative h-64 lg:h-auto">
                    <img src="{{ $caseStudy['image'] }}" alt="{{ $caseStudy['client'] }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute top-6 left-6">
                        <span class="bg-[#FDD500] text-[#2D3E51] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg">{{ $caseStudy['sector'] }}</span>
                    </div>
                </div>
                
                <!-- Contenu -->
                <div class="p-8 lg:p-12">
                    <h3 class="text-2xl font-display font-bold text-[#2D3E51] mb-6">{{ $caseStudy['client'] }}</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div>
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Défi</div>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $caseStudy['challenge'] }}</p>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Solution</div>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $caseStudy['solution'] }}</p>
                        </div>
                    </div>

                    <!-- Résultats chiffrés -->
                    <div class="grid grid-cols-2 gap-4 py-6 border-t border-gray-200">
                        @foreach($caseStudy['results'] as $result)
                            <div>
                                <div class="text-2xl font-display font-extrabold text-[#2D3E51]">{{ $result['metric'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">{{ $result['label'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Témoignage -->
                    <div class="pt-6 border-t border-gray-200">
                        <svg class="w-8 h-8 text-[#FDD500] mb-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017Z"/>
                        </svg>
                        <p class="text-gray-700 italic leading-relaxed mb-4">"{{ $caseStudy['quote'] }}"</p>
                        <div class="text-sm font-bold text-[#2D3E51]">— {{ $caseStudy['author'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>