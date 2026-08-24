@props(['solutions'])

<section id="solutions" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Nos Solutions</span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-[#2D3E51] mt-4 mb-6">
                Trois expertises au service de votre croissance
            </h2>
            <p class="text-lg text-gray-600">
                Des solutions modulables et complémentaires pour répondre à tous vos enjeux de transformation digitale.
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            @foreach($solutions as $index => $solution)
                <div class="bg-white rounded-3xl p-8 border border-gray-100 hover:border-[#FDD500]/50 hover:shadow-xl hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-14 h-14 bg-[#2D3E51] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $solution['icon'] }}"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-display font-bold text-[#2D3E51] mb-4">{{ $solution['title'] }}</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">{{ $solution['desc'] }}</p>

                    <ul class="space-y-3 pt-6 border-t border-gray-100">
                        @foreach($solution['features'] as $feature)
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-[#FDD500] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-gray-700 text-sm">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>