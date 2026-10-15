@extends('layouts.app')

@section('content')
    {{-- 1. En-tête de page (Déjà mis à jour avec la nouvelle charte) --}}
    <x-page-header
        title="Notre Blog"
        subtitle="Actualités, tutoriels techniques, retours d'expérience et réflexions sur l'écosystème numérique au Bénin et en Afrique."
    />

    {{-- 2. Article à la une (Dynamique) --}}
    @if($featured)
        <x-featured-post
            :title="$featured['title']"
            :excerpt="$featured['excerpt']"
            :category="$featured['category']"
            :date="$featured['date']"
            :readTime="$featured['readTime']"
            :image="$featured['image']"
            :slug="$featured['slug']"
        />
    @endif

    {{-- 3. Grille des articles avec filtrage --}}
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ filter: 'all' }">

            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mb-8 tracking-tight">
                    Dernières publications
                </h2>

                {{-- Filtres par catégorie --}}
                <div class="inline-flex flex-wrap justify-center gap-3 p-2 bg-surface rounded-2xl shadow-sm border border-border">
                    @foreach($categories as $key => $label)
                        <button @click="filter = '{{ $key }}'"
                                :class="{ 'bg-services-primary text-white shadow-md': filter === '{{ $key }}', 'text-text-muted hover:bg-background': filter !== '{{ $key }}' }"
                                class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-300">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Grille Dynamique --}}
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($articles as $article)
                    <x-blog-card
                        :filter="$article['filter']"
                        :category="$article['category']"
                        :title="$article['title']"
                        :excerpt="$article['excerpt']"
                        :date="$article['date']"
                        :readTime="$article['readTime']"
                        :image="$article['image']"
                        :slug="$article['slug']"
                        :delay="$article['delay']"
                    />
                @empty
                    {{-- Fallback UX (Règle 7) --}}
                    <div class="col-span-full text-center py-16 bg-surface rounded-2xl border-2 border-dashed border-border">
                        <p class="text-text-muted font-medium">Aucun article n'est actuellement publié. Revenez bientôt !</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. Newsletter --}}
    @include('components.newsletter-cta')
@endsection