<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <span class="text-accent font-bold text-sm uppercase tracking-widest">La Méthode UTC</span>
                <h2 class="text-4xl md:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                    Nous ne faisons pas que théoriser. <br>Nous construisons.
                </h2>
                <p class="text-lg text-gray-600 mb-10 leading-relaxed">
                    Oubliez les cours magistraux ennuyeux. À l'UTC-ACADEMY, vous apprenez en réalisant de vrais projets pour de vrais clients, encadré par des mentors qui travaillent dans l'industrie.
                </p>

                <div class="space-y-6">
                    @php
                        $steps = [
                            ['title' => 'Apprentissage Ciblé', 'desc' => 'Des modules courts et intenses pour maîtriser les concepts clés.'],
                            ['title' => 'Projets Réels', 'desc' => 'Application immédiate sur des cas pratiques et des projets de groupe.'],
                            ['title' => 'Mentorat 1:1', 'desc' => 'Suivi personnalisé hebdomadaire pour débloquer et progresser.'],
                            ['title' => 'Certification & Carrière', 'desc' => 'Préparation aux entretiens et mise en relation avec notre réseau.']
                        ];
                    @endphp

                    @foreach($steps as $index => $step)
                        <div class="flex">
                            <div class="flex-shrink-0 mr-4">
                                <div class="w-10 h-10 rounded-full bg-accent/20 flex items-center justify-center text-accent-dark font-bold text-lg">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div>
                                <h4 class="text-xl font-display font-bold text-primary mb-1">{{ $step['title'] }}</h4>
                                <p class="text-gray-600">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="relative" data-aos="fade-left">
                <div class="absolute inset-0 bg-accent/20 rounded-3xl transform rotate-3"></div>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=80" alt="Étudiants UTC Academy en collaboration" class="relative rounded-3xl shadow-card w-full h-[600px] object-cover">

                <!-- Badge flottant -->
                <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl flex items-center space-x-4 animate-bounce" style="animation-duration: 3s;">
                    <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div>
                        <div class="font-bold text-primary text-lg">100% Pratique</div>
                        <div class="text-sm text-gray-500">Garantie compétences</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
