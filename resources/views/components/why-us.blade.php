<section class="py-24 bg-[#2D3E51] relative overflow-hidden">
    <!-- Grille décorative en arrière-plan -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Nos avantages</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mt-4">
                Pourquoi choisir UTC-SERVICES ?
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $reasons = [
                    ['icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'title' => 'Excellence', 'desc' => 'Standards de qualité internationaux appliqués à chaque ligne de code et chaque formation.'],
                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Rapidité', 'desc' => 'Livraison dans les délais impartis sans jamais compromettre la qualité finale.'],
                    ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'title' => 'Expertise', 'desc' => 'Une équipe de professionnels qualifiés, passionnés et constamment en veille technologique.']
                ];
            @endphp

            @foreach($reasons as $index => $reason)
                <div class="bg-white/5 backdrop-blur-lg p-8 rounded-2xl border border-white/10 hover:bg-white/10 hover:border-[#FDD500]/50 transition-all duration-500"
                     data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-14 h-14 bg-[#FDD500] rounded-xl flex items-center justify-center mb-6 shadow-lg shadow-[#FDD500]/20">
                        <svg class="w-7 h-7 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $reason['icon'] }}"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">{{ $reason['title'] }}</h3>
                    <p class="text-gray-400 leading-relaxed">{{ $reason['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
