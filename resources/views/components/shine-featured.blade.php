@props(['featuredStartup' => null])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallback élégant si aucune startup à la une n'est définie
    $data = $featuredStartup ?? [
        'name' => 'Kinnou Stock',
        'founder' => 'Zeïnabou OUSSENI',
        'quote' => "Apprenante en fin de parcours certifiant à l'Ecole des Métiers du Numérique, J'ai effectué un stage academique au sein de UTC SERVICES Parakou. Au terme de ce stage j'ai réalisé Kinnou Stock application mobile de gestion de stocks et des ventes pour les petits commerçants. Grâce à l'appuis de UTC-SHINE, j'ai amélioré mon pitch, consolidé mon projet entrepreunarial et même réussit à décrocher mon premier client.",
        'cohort' => '2024',
        'image' => '/images/temoin_shine.jpeg',
        'metrics' => [
            ['label' => 'Transactions/mois', 'value' => '1000+'],
            ['label' => 'Employés', 'value' => '5'],
            ['label' => 'FCFA Levés', 'value' => '2M']
        ]
    ];
@endphp

<section class="py-24 bg-white relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur (Orange pâle) -->
    <div class="absolute top-1/2 left-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -ml-32 -translate-y-1/2 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">

            <!-- Image avec effet décoratif -->
            <div class="relative order-2 lg:order-1 group" data-aos="fade-right" data-aos-duration="800">
                <!-- Forme décorative en arrière-plan (Orange) -->
                <div class="absolute inset-0 bg-[#FE961C]/10 rounded-3xl transform -rotate-3 scale-[1.02] transition-transform duration-500 group-hover:rotate-0"></div>
                
                <img
                    src="{{ $data['image'] }}"
                    alt="{{ $data['founder'] }}, fondateur de {{ $data['name'] }} - Success Story UTC-SHINE"
                    class="relative rounded-3xl shadow-2xl shadow-[#004A7A]/10 w-full h-[400px] lg:h-[500px] object-cover border border-white/20 group-hover:scale-[1.01] transition-transform duration-500"
                    loading="lazy"
                    decoding="async"
                >
            </div>

            <!-- Contenu textuel -->
            <div class="order-1 lg:order-2" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                <!-- Badge (Contraste AAA) -->
                <span class="inline-block bg-[#FE961C]/10 text-[#004A7A] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6 border border-[#FE961C]/20">
                    Success Story
                </span>
                
                <h2 class="text-4xl md:text-5xl font-display font-extrabold text-[#004A7A] mt-4 mb-6 leading-[1.1] tracking-tight">
                    "J'ai lancé <span class="text-[#FE961C]">{{ $data['name'] }}</span> grâce à <span class="text-[#FE961C]">UTC-SHINE</span>."
                </h2>
                
                <!-- Guillemet décoratif -->
                <div class="relative">
                    <svg class="absolute -top-6 -left-4 w-16 h-16 text-[#FE961C]/10 pointer-events-none select-none" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/>
                    </svg>
                    
                    <p class="relative z-10 text-lg text-[#004A7A]/70 font-sans mb-8 leading-relaxed italic">
                        "{{ $data['quote'] }}"
                    </p>
                </div>

                <!-- Profil du fondateur -->
                <div class="flex items-center space-x-4 mb-10 p-4 bg-[#F8FAFC] rounded-2xl border border-[#004A7A]/5">
                    <img
                        src="{{ $data['image'] }}"
                        alt="{{ $data['founder'] }}"
                        class="w-14 h-14 rounded-full object-cover border-2 border-[#FE961C] shadow-sm"
                        loading="lazy"
                        decoding="async"
                    >
                    <div>
                        <div class="font-display font-bold text-[#004A7A] text-lg leading-tight">{{ $data['founder'] }}</div>
                        <div class="text-sm text-[#004A7A]/60 font-sans font-medium">Fondateur de {{ $data['name'] }} • Cohorte {{ $data['cohort'] }}</div>
                    </div>
                </div>

                <!-- Grille de métriques dynamique
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-[#004A7A]/10">
                    @foreach($data['metrics'] as $metric)
                        @php
                            $value = $metric['value'] ?? '—';
                            $label = $metric['label'] ?? 'Métrique';
                        @endphp
                        <div class="group/metric">
                            <div class="text-2xl lg:text-3xl font-display font-extrabold text-[#FE961C] tracking-tight transition-transform duration-300 group-hover/metric:scale-105 origin-left">
                                {{ $value }}
                            </div>
                            <div class="text-xs text-[#004A7A]/60 font-sans uppercase tracking-wider font-medium mt-1">
                                {{ $label }}
                            </div>
                        </div>
                    @endforeach
                </div> -->
            </div>

        </div>
    </div>
</section>