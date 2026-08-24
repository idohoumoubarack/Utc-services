@extends('layouts.app')

@section('content')
    {{-- 1. En-tête de page --}}
    <x-page-header
        title="Nos Réalisations"
        subtitle="Découvrez comment nous transformons les idées en produits numériques concrets. Des projets développés par notre pôle Services, incubés par Shine, ou créés par nos apprenants de l'Academy."
    />

    {{-- 2. Projet à la Une (Étude de cas) - Dynamique --}}
    @if($featured)
        <x-featured-project
            :title="$featured['title']"
            :description="$featured['description']"
            :client="$featured['client']"
            :result="$featured['result']"
            :image="$featured['image']"
        />
    @endif

    {{-- 3. Grille Filtrable des projets --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ filter: 'all' }">

            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mb-8">
                    Tous nos projets
                </h2>

                {{-- Filtres --}}
                <div class="inline-flex flex-wrap justify-center gap-3 p-2 bg-white rounded-2xl shadow-sm border border-gray-100">
                    <button @click="filter = 'all'"
                            :class="{ 'bg-primary text-white shadow-md': filter === 'all', 'text-gray-600 hover:bg-gray-50': filter !== 'all' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        Tous les projets
                    </button>
                    <button @click="filter = 'services'"
                            :class="{ 'bg-primary text-white shadow-md': filter === 'services', 'text-gray-600 hover:bg-gray-50': filter !== 'services' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        UTC-SERVICES
                    </button>
                    <button @click="filter = 'academy'"
                            :class="{ 'bg-primary text-white shadow-md': filter === 'academy', 'text-gray-600 hover:bg-gray-50': filter !== 'academy' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        UTC-ACADEMY
                    </button>
                    <button @click="filter = 'shine'"
                            :class="{ 'bg-primary text-white shadow-md': filter === 'shine', 'text-gray-600 hover:bg-gray-50': filter !== 'shine' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        UTC-SHINE
                    </button>
                </div>
            </div>

            {{-- Grille Dynamique --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $index => $project)
                    <x-project-card
                        :filter="$project['filter']"
                        :category="$project['category']"
                        :title="$project['title']"
                        :description="$project['description']"
                        :tags="$project['tags']"
                        :image="$project['image']"
                        :delay="$index * 100"
                    />
                @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                        <p class="text-gray-500 font-medium">Aucun projet n'est actuellement présenté.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. Call to Action Final --}}
    <section class="py-24 bg-primary relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-accent/20 via-transparent to-transparent"></div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6">
                Votre projet sera le prochain ?
            </h2>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
                Que vous soyez une entreprise, une startup en incubation ou un futur développeur, nous avons l'expertise pour vous faire briller.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('contact') }}" class="bg-accent text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-accent-dark hover:shadow-glow transition-all duration-300">
                    Démarrer un projet
                </a>
                <a href="{{ route('prestations') }}" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300">
                    Voir nos prestations
                </a>
            </div>
        </div>
    </section>
@endsection
