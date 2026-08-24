<section class="py-24 bg-[#1A2530] relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Pourquoi UTC-SHINE ?</span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-white mt-4 mb-6">
                Plus qu'un incubateur, un tremplin.
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $features = [
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Mentorat 1:1', 'desc' => 'Accompagnement hebdomadaire par des entrepreneurs qui ont réussi.'],
                    ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'title' => 'Espace de Coworking', 'desc' => 'Un bureau équipé à Parakou pour travailler et rencontrer d\'autres fondateurs.'],
                    ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Accès au Financement', 'desc' => 'Mise en relation avec des business angels et préparation aux levées de fonds.'],
                    ['icon' => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9', 'title' => 'Réseau Local & International', 'desc' => 'Intègre un écosystème de partenaires au Bénin et à l\'étranger.']
                ];
            @endphp

            @foreach($features as $index => $feature)
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 hover:border-[#FDD500]/50 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-12 h-12 bg-[#FDD500] rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"></path></svg>
                    </div>
                    <h3 class="text-xl font-display font-bold text-white mb-3">{{ $feature['title'] }}</h3>
                    <p class="text-gray-400 leading-relaxed text-sm">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
