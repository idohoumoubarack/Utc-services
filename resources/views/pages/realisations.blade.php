@extends('layouts.app')

@section('content')
    {{-- 1. En-tête de page (Déjà mis à jour avec la nouvelle charte) --}}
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
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ filter: 'all' }">

            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mb-8 tracking-tight">
                    Tous nos projets
                </h2>

                {{-- Filtres --}}
                <div class="inline-flex flex-wrap justify-center gap-3 p-2 bg-surface rounded-2xl shadow-sm border border-border">
                    <button @click="filter = 'all'"
                            :class="{ 'bg-services-primary text-white shadow-md': filter === 'all', 'text-text-muted hover:bg-background': filter !== 'all' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        Tous les projets
                    </button>
                    <button @click="filter = 'services'"
                            :class="{ 'bg-services-primary text-white shadow-md': filter === 'services', 'text-text-muted hover:bg-background': filter !== 'services' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        UTC-SERVICES
                    </button>
                    <button @click="filter = 'academy'"
                            :class="{ 'bg-services-primary text-white shadow-md': filter === 'academy', 'text-text-muted hover:bg-background': filter !== 'academy' }"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                        UTC-ACADEMY
                    </button>
                    <button @click="filter = 'shine'"
                            :class="{ 'bg-services-primary text-white shadow-md': filter === 'shine', 'text-text-muted hover:bg-background': filter !== 'shine' }"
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
                    {{-- Fallback UX (Règle 7) --}}
                    <div class="col-span-full text-center py-16 bg-surface rounded-2xl border-2 border-dashed border-border">
                        <p class="text-text-muted font-medium">Aucun projet n'est actuellement présenté.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. Call to Action Final --}}
    <section class="py-24 bg-services-primary relative overflow-hidden">
        <!-- Dégradé radial de profondeur -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-services-accent/20 via-transparent to-transparent"></div>
        <!-- Grille décorative subtile -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6 tracking-tight">
                Votre projet sera le prochain ?
            </h2>
            <p class="text-xl text-white/80 font-sans mb-10 max-w-2xl mx-auto leading-relaxed">
                Que vous soyez une entreprise, une startup en incubation ou un futur développeur, nous avons l'expertise pour vous faire briller.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                {{-- Bouton Principal : Turquoise avec texte Bleu Foncé (Contraste AAA) --}}
                <a href="{{ route('contact') }}" class="bg-services-accent text-services-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-services-accent-light hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-services-primary">
                    Démarrer un projet
                </a>
                
                {{-- Bouton Secondaire : Outline Blanc --}}
                <a href="{{ route('prestations') }}" class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-white/10 hover:border-white/60 transition-all duration-300 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-white/50">
                    Voir nos prestations
                </a>
            </div>
        </div>
    </section>
@endsection