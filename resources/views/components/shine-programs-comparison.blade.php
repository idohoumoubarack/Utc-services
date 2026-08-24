<section class="py-24 bg-[#2D3E51] relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Comparaison</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-white mt-4 mb-6">
                Quel programme est fait pour vous ?
            </h2>
            <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                Comparez les caractéristiques de nos trois programmes pour choisir celui qui correspond à votre stade d'avancement.
            </p>
        </div>

        <div class="overflow-x-auto pb-4" data-aos="fade-up" data-aos-delay="100">
            <table class="w-full min-w-[800px] bg-white/5 backdrop-blur-sm rounded-2xl overflow-hidden border border-white/10">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="p-6 text-left text-white font-display font-bold text-lg w-1/4">Caractéristiques</th>
                        <th class="p-6 text-center text-[#FDD500] font-display font-bold text-lg w-1/4">Idéation</th>
                        <th class="p-6 text-center text-[#FDD500] font-display font-bold text-lg w-1/4 bg-[#FDD500]/10">Incubation</th>
                        <th class="p-6 text-center text-[#FDD500] font-display font-bold text-lg w-1/4">Accélération</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300">
                    @php
                        $features = [
                            'Durée du programme' => ['3 Mois', '6 Mois', '3 Mois'],
                            'Public cible' => ['Étudiants / Idées', 'Diplômés / MVP', 'Startups lancées'],
                            'Mentorat 1:1' => ['Hebdomadaire', 'Bi-hebdomadaire', 'Sur mesure'],
                            'Accès Coworking' => ['Partiel', 'Illimité', 'Bureau dédié'],
                            'Accès Réseau Investisseurs' => [false, true, true],
                            'Présentation Demo Day' => [false, true, true],
                            'Support Juridique & Fiscal' => [false, 'Basique', 'Premium'],
                        ];
                    @endphp

                    @foreach($features as $feature => $values)
                        <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                            <td class="p-6 font-medium text-white">{{ $feature }}</td>
                            @foreach($values as $index => $value)
                                <td class="p-6 text-center {{ $index === 1 ? 'bg-[#FDD500]/5' : '' }}">
                                    @if(is_bool($value))
                                        @if($value)
                                            <svg class="w-6 h-6 text-[#FDD500] mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        @else
                                            <svg class="w-6 h-6 text-gray-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        @endif
                                    @else
                                        <span class="font-medium {{ $index === 1 ? 'text-white' : '' }}">{{ $value }}</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
