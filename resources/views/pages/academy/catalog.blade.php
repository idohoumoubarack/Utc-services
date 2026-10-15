@extends('layouts.academy')

@section('academy-content')

    {{-- Hero compact de la page --}}
    <section class="bg-background pt-32 pb-12 lg:pt-40 lg:pb-16 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl" data-aos="fade-up">
                <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                    Catalogue
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-academy-primary leading-[1.1] mb-4 tracking-tight">
                    Trouvez la formation <br>qui vous correspond.
                </h1>
                <p class="text-lg text-text-muted font-sans leading-relaxed max-w-2xl">
                    Des programmes intensifs conçus par des professionnels pour vous rendre opérationnel rapidement. Présentiel à Parakou ou à distance.
                </p>
            </div>
        </div>
    </section>

    {{-- Barre de recherche et tri (Sticky) --}}
    <section class="bg-surface/95 backdrop-blur-md border-b border-border sticky top-20 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <form action="{{ route('academy.catalog') }}" method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                {{-- Champs cachés pour conserver les filtres actifs --}}
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('level')) <input type="hidden" name="level" value="{{ request('level') }}"> @endif
                @if(request('format')) <input type="hidden" name="format" value="{{ request('format') }}"> @endif

                <!-- Recherche -->
                <div class="relative flex-grow max-w-md">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Rechercher une formation..."
                        class="w-full pl-12 pr-4 py-3 bg-background border border-border rounded-xl text-sm text-text placeholder-text-muted/60 focus:outline-none focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 transition-all duration-300"
                    >
                </div>

                <!-- Compteur + Tri -->
                <div class="flex items-center justify-between md:justify-end gap-4">
                    <span class="text-sm text-text-muted font-sans">
                        <span class="font-bold text-academy-primary">{{ $programs->total() }}</span> formation(s)
                    </span>
                    @include('components.sort-dropdown')
                </div>
            </form>
        </div>
    </section>

    {{-- Contenu principal : Sidebar + Grille --}}
    <section class="py-12 bg-background min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-8">

                {{-- Sidebar Desktop --}}
                @include('components.catalog-filters', ['categories' => $categories, 'levels' => $levels, 'formats' => $formats])

                {{-- Grille de formations --}}
                <div class="lg:col-span-9">
                    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">

                        @forelse($programs as $program)
                            @php
                                // Mapping dynamique des couleurs (Palette Academy + Contraste AAA)
                                $categoryColor = match($program->category) {
                                    'formation' => 'bg-academy-primary text-white',
                                    'passerelle' => 'bg-academy-accent text-academy-primary', // Contraste AAA garanti
                                    'camp' => 'bg-academy-primary-light text-white',
                                    default => 'bg-border text-academy-primary',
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
                            {{-- État vide élégant (Règle 7 : UX) --}}
                            <div class="col-span-full text-center py-16 bg-surface rounded-3xl border-2 border-dashed border-border">
                                <div class="w-20 h-20 bg-academy-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-10 h-10 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-display font-bold text-academy-primary mb-2">Aucune formation trouvée</h3>
                                <p class="text-text-muted font-sans mb-6 max-w-md mx-auto">Essayez de modifier vos critères de recherche ou de filtrage pour découvrir d'autres opportunités.</p>
                                <a href="{{ route('academy.catalog') }}" class="inline-block bg-academy-accent text-academy-primary px-6 py-3 rounded-xl font-display font-bold hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300">
                                    Réinitialiser les filtres
                                </a>
                            </div>
                        @endforelse

                    </div>

                    {{-- Pagination --}}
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
    <section class="py-20 bg-academy-primary relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-academy-accent/15 via-transparent to-transparent pointer-events-none"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
        
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6 leading-tight tracking-tight">
                Vous ne trouvez pas votre bonheur ?
            </h2>
            <p class="text-xl text-white/80 font-sans mb-10 max-w-2xl mx-auto leading-relaxed">
                Contactez-nous pour une formation sur mesure adaptée à vos besoins spécifiques.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('contact') }}" class="bg-academy-accent text-academy-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary group">
                    Demander une formation sur mesure
                    <svg class="w-5 h-5 ml-2 inline-block transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
                <a href="https://wa.me/2290155990498" target="_blank" rel="noopener noreferrer" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-white/20 hover:border-white/40 transition-all duration-300 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    Discuter sur WhatsApp
                </a>
            </div>
        </div>
    </section>

@endsection