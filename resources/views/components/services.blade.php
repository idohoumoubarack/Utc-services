@props(['homeServices' => []])

<section class="py-24 bg-background overflow-hidden relative">
    <!-- Élément décoratif d'arrière-plan subtil (Nouvelle palette) -->
    <div class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 bg-services-accent/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-32 -mb-32 w-96 h-96 bg-services-primary/5 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-primary text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Nos prestations
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-services-primary mt-4 mb-6 tracking-tight">
                Ce que nous offrons
            </h2>
            <p class="text-lg text-text-muted font-sans leading-relaxed">
                Des solutions complètes et sur mesure pour votre développement professionnel et entrepreneurial.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($homeServices as $index => $service)
                <div class="group bg-surface p-8 rounded-2xl shadow-sm border border-border hover:shadow-2xl hover:border-services-accent hover:-translate-y-2 transition-all duration-500"
                    data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    
                    <!-- Icône avec fond adaptatif -->
                    <div class="w-14 h-14 bg-services-primary/5 rounded-xl flex items-center justify-center mb-6 group-hover:bg-services-accent transition-colors duration-500">
                        <svg class="w-7 h-7 text-services-primary group-hover:text-services-primary transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service['icon'] }}"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-display font-bold text-services-primary mb-3 group-hover:text-services-secondary transition-colors">
                        {{ $service['title'] }}
                    </h3>
                    
                    <p class="text-text-muted font-sans mb-6 leading-relaxed line-clamp-3">
                        {{ $service['desc'] }}
                    </p>
                    
                    <a href="{{ route('services.show', $service['slug']) }}" class="inline-flex items-center text-sm font-bold text-services-primary group-hover:text-services-accent transition-colors focus:outline-none focus:underline">
                        En savoir plus
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-surface rounded-2xl border-2 border-dashed border-border">
                    <p class="text-text-muted font-medium">Nos prestations seront bientôt affichées ici.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-16" data-aos="fade-up" data-aos-delay="400">
            <a href="{{ route('prestations') }}" class="inline-flex items-center space-x-2 bg-services-primary text-white px-8 py-4 rounded-xl font-display font-bold hover:bg-services-primary-dark hover:shadow-lg hover:shadow-services-primary/20 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-primary focus:ring-offset-2">
                <span>Voir toutes nos prestations</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>