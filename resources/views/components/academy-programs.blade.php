<section id="programmes" class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Nos Formations
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-6 tracking-tight">
                Choisissez votre voie vers l'excellence
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                Des programmes intensifs, conçus par des professionnels, pour vous rendre opérationnel dès la fin de la formation.
            </p>
        </div>

        @if($programs->isNotEmpty())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($programs as $index => $program)
                    @php
                        // Mapping dynamique des icônes et couleurs (Palette Academy + Contraste AAA)
                        $categoryConfig = match($program->category) {
                            'formation' => [
                                'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                                'bg' => 'bg-academy-primary',
                                'text' => 'text-white',
                            ],
                            'passerelle' => [
                                'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                                'bg' => 'bg-academy-accent',
                                'text' => 'text-academy-primary', // Contraste AAA garanti
                            ],
                            'camp' => [
                                'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064',
                                'bg' => 'bg-academy-primary-light',
                                'text' => 'text-white',
                            ],
                            default => [
                                'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                                'bg' => 'bg-border',
                                'text' => 'text-academy-primary',
                            ],
                        };
                    @endphp

                    <div class="bg-surface rounded-2xl p-8 border border-border hover:border-academy-accent/50 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 group" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-14 h-14 {{ $categoryConfig['bg'] }} rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(252,215,11,0.3)] transition-all duration-500">
                                <svg class="w-7 h-7 {{ $categoryConfig['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $categoryConfig['icon'] }}"></path>
                                </svg>
                            </div>
                            <span class="px-3 py-1 bg-academy-primary/5 text-academy-primary text-xs font-bold rounded-full border border-academy-primary/10">
                                {{ $program->level_label }}
                            </span>
                        </div>

                        <h3 class="text-2xl font-display font-bold text-academy-primary mb-3 group-hover:text-academy-accent transition-colors duration-300">
                            {{ $program->title }}
                        </h3>
                        <p class="text-text-muted font-sans mb-8 leading-relaxed line-clamp-3">
                            {{ Str::limit($program->description, 120) }}
                        </p>

                        <div class="flex items-center justify-between pt-6 border-t border-border">
                            <div class="flex items-center text-sm text-text-muted font-sans">
                                <svg class="w-4 h-4 mr-2 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $program->duration }}
                            </div>
                            <a href="{{ route('academy.catalog', $program->slug) }}" class="inline-flex items-center text-academy-primary font-display font-bold text-sm group-hover:text-academy-accent transition-colors duration-300 focus:outline-none focus:underline">
                                Programme
                                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- État vide élégant (Règle 7 : UX) --}}
            <div class="text-center py-16 bg-surface rounded-3xl border-2 border-dashed border-border" data-aos="fade-up">
                <div class="w-20 h-20 bg-academy-accent/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-xl font-display font-bold text-academy-primary mb-2">Aucune formation disponible pour le moment</h3>
                <p class="text-text-muted font-sans mb-6 max-w-md mx-auto">De nouvelles formations seront bientôt annoncées. Restez à l'écoute ou contactez-nous pour être informé en priorité !</p>
                <a href="{{ route('contact') }}" class="inline-block bg-academy-accent text-academy-primary px-6 py-3 rounded-xl font-display font-bold hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300">
                    Nous contacter
                </a>
            </div>
        @endif

        <div class="text-center mt-16" data-aos="fade-up">
            <a href="{{ route('academy.catalog') }}" class="inline-flex items-center bg-academy-accent text-academy-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-academy-accent focus:ring-offset-2 focus:ring-offset-background group">
                Voir tout le catalogue
                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>