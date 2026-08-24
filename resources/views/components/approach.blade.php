<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Notre approche</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-[#2D3E51] mt-4 mb-6">Notre processus de travail</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Une méthodologie agile et éprouvée pour garantir le succès et la qualité de vos projets.</p>
        </div>

        <div class="relative">
            <!-- Ligne de connexion (Desktop) -->
            <div class="hidden lg:block absolute top-12 left-0 right-0 h-0.5 bg-gray-200"></div>
            <!-- Ligne de connexion (Mobile) -->
            <div class="lg:hidden absolute top-0 bottom-0 left-8 w-0.5 bg-gray-200"></div>

            <div class="grid lg:grid-cols-4 gap-12 relative">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Consultation', 'desc' => 'Analyse approfondie de vos besoins, objectifs et contraintes techniques.'],
                        ['num' => '02', 'title' => 'Planification', 'desc' => 'Élaboration d\'une stratégie sur mesure et d\'une feuille de route claire.'],
                        ['num' => '03', 'title' => 'Réalisation', 'desc' => 'Exécution avec expertise, rigueur et points de contrôle réguliers.'],
                        ['num' => '04', 'title' => 'Livraison', 'desc' => 'Remise finale, formation et suivi post-projet pour garantir votre succès.']
                    ];
                @endphp

                @foreach($steps as $index => $step)
                    <div class="relative" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                        <!-- Point sur la timeline -->
                        <div class="absolute top-0 left-8 lg:top-5 lg:left-1/2 lg:-translate-x-1/2 w-16 h-16 bg-white border-4 border-[#FDD500] rounded-full flex items-center justify-center z-10 shadow-lg">
                            <span class="text-xl font-extrabold text-[#2D3E51]">{{ $step['num'] }}</span>
                        </div>
                    
                        <!-- Contenu de l'étape -->
                        <div class="lg:pt-24 pt-20 lg:text-center px-4 lg:px-0">
                            <h3 class="text-xl font-bold text-[#2D3E51] mb-3">{{ $step['title'] }}</h3>
                            <p class="text-gray-600 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
