@props(['featuredStartup' => null])

@php
    // Fallback élégant (Règle 7 : UX) si aucune startup à la une n'est définie en BDD
    $data = $featuredStartup ?? [
        'name' => 'PayCampus',
        'founder' => 'Marc Agbangla',
        'quote' => "Étudiant en dernière année de licence, j'avais une idée pour faciliter les paiements entre étudiants. UTC-SHINE m'a aidé à structurer mon business model, à coder mon MVP et à trouver mes 100 premiers utilisateurs. Aujourd'hui, nous traitons plus de 1000 transactions par mois.",
        'cohort' => '2024',
        'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=800&q=80',
        'metrics' => [
            ['label' => 'Transactions/mois', 'value' => '1000+'],
            ['label' => 'Employés', 'value' => '5'],
            ['label' => 'FCFA Levés', 'value' => '2M']
        ]
    ];
@endphp

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- Image avec effet décoratif -->
            <div class="relative order-2 lg:order-1" data-aos="fade-right">
                <div class="absolute inset-0 bg-[#FDD500]/20 rounded-3xl transform -rotate-3"></div>
                <img
                    src="{{ $data['image'] }}"
                    alt="Fondateur de {{ $data['name'] }}"
                    class="relative rounded-3xl shadow-xl w-full h-[500px] object-cover"
                    loading="lazy"
                >
            </div>

            <!-- Contenu textuel -->
            <div class="order-1 lg:order-2" data-aos="fade-left">
                <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Success Story</span>
                <h2 class="text-4xl md:text-5xl font-display font-extrabold text-[#2D3E51] mt-4 mb-6 leading-tight">
                    "J'ai lancé {{ $data['name'] }} à 23 ans grâce à UTC-SHINE."
                </h2>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    "{{ $data['quote'] }}"
                </p>

                <!-- Profil du fondateur -->
                <div class="flex items-center space-x-4 mb-8">
                    <img
                        src="{{ $data['image'] }}"
                        alt="{{ $data['founder'] }}"
                        class="w-14 h-14 rounded-full object-cover border-2 border-[#FDD500]"
                    >
                    <div>
                        <div class="font-display font-bold text-[#2D3E51] text-lg">{{ $data['founder'] }}</div>
                        <div class="text-sm text-gray-500">Fondateur de {{ $data['name'] }} • Cohorte {{ $data['cohort'] }}</div>
                    </div>
                </div>

                <!-- Grille de métriques dynamique -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-200">
                    @foreach($data['metrics'] as $metric)
                        <div>
                            <div class="text-2xl font-display font-extrabold text-[#FDD500]">{{ $metric['value'] }}</div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider">{{ $metric['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
