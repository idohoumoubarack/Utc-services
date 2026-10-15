@props(['stats' => []])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks élégants si les données ne sont pas passées
    $defaults = [
        'mentors' => 25,
        'years' => 150,
        'startups' => 40,
        'countries' => 12,
    ];
    $data = array_merge($defaults, $stats);

    // Structuration des données pour une boucle propre et maintenable
    $items = [
        [
            'value' => $data['mentors'],
            'suffix' => '+',
            'label' => 'Mentors Experts',
            'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'
        ],
        [
            'value' => $data['years'],
            'suffix' => '+',
            'label' => "Années d'expérience",
            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
        ],
        [
            'value' => $data['startups'],
            'suffix' => '+',
            'label' => 'Startups accompagnées',
            'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'
        ],
        [
            'value' => $data['countries'],
            'suffix' => '',
            'label' => 'Pays couverts',
            'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
        ],
    ];
@endphp

<section class="py-16 bg-white border-y border-[#004A7A]/5 relative overflow-hidden">
    <!-- Ligne décorative subtile en arrière-plan (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(90deg,transparent_0%,rgba(254,150,28,0.03)_50%,transparent_100%)] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Utilisation de gap et border-r au lieu de divide-x pour un meilleur contrôle responsive -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
            
            @foreach($items as $index => $item)
                <div 
                    class="relative group text-center md:border-r md:border-[#004A7A]/10 last:border-r-0 py-2"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 300) }}"
                >
                    <!-- Icône avec micro-interaction premium -->
                    <div class="flex justify-center mb-4">
                        <div class="w-12 h-12 rounded-full bg-[#FE961C]/10 flex items-center justify-center group-hover:bg-[#FE961C] group-hover:scale-110 transition-all duration-300 ease-out">
                            <svg class="w-6 h-6 text-[#FE961C] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Chiffre avec suffixe coloré -->
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-[#004A7A] mb-1 tracking-tight">
                        {{ $item['value'] }}<span class="text-[#FE961C]">{{ $item['suffix'] }}</span>
                    </div>
                    
                    <!-- Label -->
                    <div class="text-xs md:text-sm font-semibold text-[#004A7A]/60 uppercase tracking-wider">
                        {{ $item['label'] }}
                    </div>
                </div>
            @endforeach
            
        </div>
    </div>
</section>