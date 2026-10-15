<section class="py-24 bg-surface relative overflow-hidden">
    <!-- Élément décoratif subtil en arrière-plan -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-services-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="max-w-3xl mb-16" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Pourquoi UTC-SERVICES
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-services-primary mt-4 mb-6 leading-tight tracking-tight">
                Un partenaire de confiance pour votre transformation.
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                Depuis plus de 8 ans, nous accompagnons les entreprises béninoises dans leur montée en compétence numérique. Notre expertise technique et notre connaissance du marché local font la différence.
            </p>
        </div>

        {{-- Les 4 Piliers --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
            @php
                $pillars = [
                    ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064', 'title' => 'Ancrage Local', 'desc' => 'Basés à Parakou, nous comprenons les réalités et les enjeux spécifiques des entreprises du Borgou et du Bénin.'],
                    ['icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'title' => 'Experts Certifiés', 'desc' => 'Nos consultants et formateurs sont des professionnels actifs, certifiés et rompus aux exigences du monde de l\'entreprise.'],
                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Approche Sur Mesure', 'desc' => 'Chaque entreprise est unique. Nous concevons des solutions adaptées à vos processus, votre culture et vos objectifs.'],
                    ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'ROI Mesurable', 'desc' => 'Nous nous engageons sur des résultats concrets et mesurables. Chaque action est alignée sur vos objectifs business.']
                ];
            @endphp

            @foreach($pillars as $index => $pillar)
                <div class="group" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    
                    {{-- Icône avec effet Glow au hover --}}
                    <div class="w-14 h-14 bg-services-accent rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:shadow-[0_0_25px_rgba(31,200,200,0.4)] transition-all duration-500">
                        <svg class="w-7 h-7 text-services-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $pillar['icon'] }}"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-display font-bold text-services-primary mb-3 group-hover:text-services-secondary transition-colors duration-300">
                        {{ $pillar['title'] }}
                    </h3>
                    
                    <p class="text-text-muted font-sans leading-relaxed">
                        {{ $pillar['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>