@props(['featured'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Success Story</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mt-4">Le projet qui inspire</h2>
        </div>

        <div class="bg-gray-50 rounded-3xl overflow-hidden border border-gray-100 shadow-sm" data-aos="fade-up">
            <div class="grid lg:grid-cols-2">
                <div class="relative h-64 lg:h-auto">
                    <img src="{{ $featured['image'] }}" alt="{{ $featured['name'] }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute top-6 left-6">
                        <span class="bg-[#FDD500] text-[#2D3E51] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg">{{ $featured['sector'] }}</span>
                    </div>
                </div>

                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    <h3 class="text-3xl font-display font-extrabold text-[#2D3E51] mb-2">{{ $featured['name'] }}</h3>
                    <p class="text-[#FDD500] font-semibold mb-6">Fondé par {{ $featured['founder'] }}</p>

                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        {{ $featured['description'] }}
                    </p>

                    <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-200">
                        @foreach($featured['metrics'] as $metric)
                            <div>
                                <div class="text-2xl lg:text-3xl font-display font-extrabold text-[#2D3E51]">{{ $metric['value'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">{{ $metric['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
