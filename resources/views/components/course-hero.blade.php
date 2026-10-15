@props(['course'])

@php
    // Défense en profondeur (Règle 17) : fallbacks pour éviter les erreurs
    $title = $course->title ?? 'Formation';
    $subtitle = $course->subtitle ?? null;
    $categoryLabel = $course->category_label ?? 'Formation';
    $duration = $course->duration ?? '—';
    $levelLabel = $course->level_label ?? '—';
    $formatLabel = $course->format_label ?? '—';
    $price = $course->formatted_price ?? '—';
    $registrationsCount = $course->registrations_count ?? 0;
    $rating = $course->rating ?? 4.9;
    $reviewsCount = $course->reviews_count ?? 0;
    $nextSession = $course->next_session ?? null;
    $slug = $course->slug ?? '#';
@endphp

<section class="relative pt-32 pb-16 lg:pt-40 lg:pb-20 bg-academy-primary overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

    <!-- Glow d'ambiance doré -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-academy-accent/10 rounded-full blur-[150px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Breadcrumb -->
        <nav class="flex items-center space-x-2 text-sm font-sans text-white/60 mb-6" aria-label="Fil d'Ariane" data-aos="fade-down">
            <a href="{{ route('academy.index') }}" class="hover:text-academy-accent transition-colors duration-300">Accueil</a>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('academy.catalog') }}" class="hover:text-academy-accent transition-colors duration-300">Formations</a>
            <svg class="w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-white font-semibold truncate max-w-xs">{{ $title }}</span>
        </nav>

        <div class="grid lg:grid-cols-3 gap-12 lg:gap-16 items-start">

            <!-- Contenu principal -->
            <div class="lg:col-span-2" data-aos="fade-up" data-aos-duration="800">

                <!-- Badge Catégorie -->
                <div class="inline-flex items-center space-x-2 bg-academy-accent/10 backdrop-blur-md border border-academy-accent/20 rounded-full px-4 py-1.5 mb-6">
                    <span class="w-2 h-2 bg-academy-accent rounded-full animate-pulse"></span>
                    <span class="text-sm font-bold text-academy-accent uppercase tracking-wider">{{ $categoryLabel }}</span>
                </div>

                <!-- Titre -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.05] mb-6 tracking-tight drop-shadow-sm">
                    {{ $title }}
                </h1>

                <!-- Sous-titre -->
                @if($subtitle)
                    <p class="text-xl text-white/80 font-sans mb-8 leading-relaxed max-w-2xl">
                        {{ $subtitle }}
                    </p>
                @endif

                <!-- Méta-données clés (Pills) -->
                <div class="flex flex-wrap gap-3 mb-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-md border border-white/10 rounded-xl px-4 py-2.5 hover:bg-white/10 hover:border-white/20 transition-all duration-300">
                        <svg class="w-5 h-5 text-academy-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-white font-medium font-sans text-sm">{{ $duration }}</span>
                    </div>
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-md border border-white/10 rounded-xl px-4 py-2.5 hover:bg-white/10 hover:border-white/20 transition-all duration-300">
                        <svg class="w-5 h-5 text-academy-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span class="text-white font-medium font-sans text-sm">{{ $levelLabel }}</span>
                    </div>
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-md border border-white/10 rounded-xl px-4 py-2.5 hover:bg-white/10 hover:border-white/20 transition-all duration-300">
                        <svg class="w-5 h-5 text-academy-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-white font-medium font-sans text-sm">{{ $formatLabel }}</span>
                    </div>
                </div>

                <!-- Stats sociales (Note + Avis) -->
                <div class="flex flex-wrap items-center gap-6 text-sm" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center space-x-2">
                        <div class="flex text-academy-accent">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4" :class="{{ $i < floor($rating) ? 'fill-current' : 'fill-white/20' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-white font-bold font-display">{{ number_format($rating, 1) }}</span>
                        <span class="text-white/60 font-sans">({{ $reviewsCount }} avis)</span>
                    </div>

                    @if($registrationsCount > 0)
                        <div class="flex items-center space-x-2">
                            <div class="flex -space-x-2">
                                @for($i = 0; $i < min(3, $registrationsCount); $i++)
                                    <div class="w-7 h-7 rounded-full bg-academy-accent/20 border-2 border-academy-primary flex items-center justify-center text-academy-accent text-[10px] font-bold">
                                        {{ chr(65 + $i) }}
                                    </div>
                                @endfor
                            </div>
                            <span class="text-white/70 font-sans">
                                <span class="text-white font-bold">{{ $registrationsCount }}</span> inscrits
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar CTA (Sticky & Conversion Optimisée) -->
            <div class="lg:col-span-1" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
                <div class="bg-surface rounded-2xl p-6 lg:p-8 shadow-2xl shadow-academy-primary/30 border border-border sticky top-24">

                    <!-- Prix -->
                    <div class="text-center mb-6 pb-6 border-b border-border">
                        <span class="text-sm text-text-muted uppercase tracking-wider font-semibold font-sans">Investissement</span>
                        <div class="text-4xl font-display font-extrabold text-academy-primary mt-2 tracking-tight">{{ $price }}</div>
                        @if($nextSession)
                            <div class="text-sm font-bold text-academy-primary mt-3 bg-academy-accent/10 inline-block px-3 py-1.5 rounded-full border border-academy-accent/20">
                                <svg class="w-3.5 h-3.5 inline-block mr-1 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Prochaine session : {{ $nextSession }}
                            </div>
                        @endif
                    </div>

                    <!-- Bouton Principal (Contraste AAA) -->
                    <a href="{{ route('academy.passerelle.register', ['program' => $course->id ?? null]) }}"
                       class="block w-full bg-academy-accent text-academy-primary text-center px-6 py-4 rounded-xl font-display font-bold text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-300 mb-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface group">
                        Postuler maintenant
                        <svg class="w-5 h-5 inline-block ml-1.5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>

                    <!-- Bouton Secondaire -->
                    <a href="https://wa.me/2290155990498"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="block w-full bg-background text-text border border-border text-center px-6 py-3 rounded-xl font-display font-bold text-sm hover:bg-academy-primary hover:text-white hover:border-academy-primary transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                        <svg class="w-4 h-4 inline-block mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/>
                        </svg>
                        Parler à un conseiller
                    </a>

                    <!-- Preuve sociale -->
                    @if($registrationsCount > 0)
                        <div class="mt-6 pt-6 border-t border-border text-center">
                            <p class="text-sm text-text-muted font-sans mb-3">
                                <span class="font-bold text-academy-primary">{{ $registrationsCount }}</span> personnes déjà inscrites
                            </p>
                            <div class="flex justify-center -space-x-2">
                                @for($i = 0; $i < min(4, $registrationsCount); $i++)
                                    <div class="w-8 h-8 rounded-full bg-academy-primary border-2 border-surface flex items-center justify-center text-xs font-bold text-academy-accent shadow-sm">
                                        {{ chr(65 + $i) }}
                                    </div>
                                @endfor
                                @if($registrationsCount > 4)
                                    <div class="w-8 h-8 rounded-full bg-border border-2 border-surface flex items-center justify-center text-xs font-bold text-text-muted">
                                        +{{ $registrationsCount - 4 }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
