@extends('layouts.academy')

@section('academy-content')

    {{-- Hero compact de la page --}}
    <section class="bg-white pt-32 pb-12 lg:pt-40 lg:pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="inline-block py-1 px-3 rounded-full bg-accent/10 text-primary text-xs font-bold uppercase tracking-wider mb-4">
                    Catalogue
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-primary leading-tight mb-4">
                    Trouvez la formation <br>qui vous correspond.
                </h1>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Des programmes intensifs conçus par des professionnels pour vous rendre opérationnel rapidement. Présentiel à Parakou ou à distance.
                </p>
            </div>
        </div>
    </section>

    {{-- Barre de recherche et tri --}}
    <section class="bg-white border-b border-gray-100 sticky top-20 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <form action="{{ route('academy.catalog') }}" method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                {{-- Champs cachés pour conserver les filtres actifs lors de la recherche --}}
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('level')) <input type="hidden" name="level" value="{{ request('level') }}"> @endif
                @if(request('format')) <input type="hidden" name="format" value="{{ request('format') }}"> @endif

                <!-- Recherche -->
                <div class="relative flex-grow max-w-md">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Rechercher une formation..."
                        class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all"
                    >
                </div>

                <!-- Compteur + Tri -->
                <div class="flex items-center justify-between md:justify-end gap-4">
                    <span class="text-sm text-gray-600 font-medium">
                        <span class="font-bold text-primary">{{ $programs->total() }}</span> formation(s) disponible(s)
                    </span>
                    @include('components.sort-dropdown')
                </div>
            </form>
        </div>
    </section>

    {{-- Contenu principal : Sidebar + Grille --}}
    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-8">

                {{-- Sidebar Desktop --}}
                @include('components.catalog-filters', ['categories' => $categories, 'levels' => $levels, 'formats' => $formats])

                {{-- Grille de formations --}}
                <div class="lg:col-span-9">
                    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">

                        @forelse($programs as $program)
                            @php
                                // Mapping dynamique des couleurs par catégorie
                                $categoryColor = match($program->category) {
                                    'formation' => 'bg-blue-500 text-white',
                                    'passerelle' => 'bg-green-500 text-white',
                                    'camp' => 'bg-purple-500 text-white',
                                    default => 'bg-gray-600 text-white',
                                };
                            @endphp

                            <x-course-card
                                :image="$program->cover_image_url"
                                :category="$program->category_label"
                                :categoryColor="$categoryColor"
                                :title="$program->title"
                                :description="Str::limit($program->description, 100)"
                                :duration="$program->duration"
                                :level="$program->level_label"
                                :format="$program->format_label"
                                :price="$program->formatted_price"
                                rating="4.9"
                                :slug="route('academy.catalog.show', $program->slug)"
                            />
                        @empty
                            {{-- État vide élégant (Règle 7) --}}
                            <div class="col-span-full text-center py-16 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-display font-bold text-primary mb-2">Aucune formation trouvée</h3>
                                <p class="text-gray-600 mb-6">Essayez de modifier vos critères de recherche ou de filtrage.</p>
                                <a href="{{ route('academy.catalog') }}" class="inline-block bg-primary text-white px-6 py-3 rounded-xl font-bold hover:bg-primary-dark transition-all">
                                    Réinitialiser les filtres
                                </a>
                            </div>
                        @endforelse

                    </div>

                    {{-- Pagination (si nécessaire à l'avenir) --}}
                    @if($programs->hasPages())
                        <div class="text-center mt-12">
                            {{ $programs->links() }}
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    {{-- Drawer Mobile --}}
    @include('components.catalog-filters-mobile', ['categories' => $categories, 'levels' => $levels, 'formats' => $formats])

    {{-- CTA Final --}}
    <section class="py-20 bg-primary relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-accent/20 via-transparent to-transparent"></div>
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6">
                Vous ne trouvez pas votre bonheur ?
            </h2>
            <p class="text-xl text-gray-300 mb-10">
                Contactez-nous pour une formation sur mesure adaptée à vos besoins spécifiques.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('contact') }}" class="bg-accent text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-accent-dark hover:shadow-glow transition-all duration-300">
                    Demander une formation sur mesure
                </a>
                <a href="https://wa.me/2290155990498" target="_blank" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300">
                    Discuter sur WhatsApp
                </a>
            </div>
        </div>
    </section>

@endsection
