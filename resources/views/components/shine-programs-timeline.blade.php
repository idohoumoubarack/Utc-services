<section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8 relative">
            <!-- Ligne de connexion (Desktop) -->
            <div class="hidden md:block absolute top-8 left-[16%] right-[16%] h-0.5 bg-gray-200 -z-10"></div>

            @php
                $steps = [
                    ['num' => '01', 'title' => 'Idéation', 'desc' => 'Valider le concept'],
                    ['num' => '02', 'title' => 'Incubation', 'desc' => 'Lancer le produit'],
                    ['num' => '03', 'title' => 'Accélération', 'desc' => 'Passer à l\'échelle']
                ];
            @endphp

            @foreach($steps as $index => $step)
                <div class="flex flex-col items-center text-center" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-16 h-16 bg-[#2D3E51] text-[#FDD500] rounded-full flex items-center justify-center font-display font-bold text-xl mb-4 border-4 border-white shadow-lg">
                        {{ $step['num'] }}
                    </div>
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-1">{{ $step['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
