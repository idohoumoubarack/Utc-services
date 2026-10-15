@props(['solutions'])

<section id="solutions" class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 right-0 w-[500px] h-[500px] bg-services-accent/5 rounded-full blur-[100px] -mr-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Nos Solutions
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-services-primary mt-4 mb-6 tracking-tight">
                Trois expertises au service de votre croissance
            </h2>
            <p class="text-lg text-text-muted font-sans">
                Des solutions modulables et complémentaires pour répondre à tous vos enjeux de transformation digitale.
            </p>
        </div>

        {{-- Grille des solutions --}}
        <div class="grid lg:grid-cols-3 gap-8">
            @foreach($solutions as $index => $solution)
                <div class="group bg-surface rounded-3xl p-8 border border-border hover:border-services-accent/50 hover:shadow-xl hover:-translate-y-2 transition-all duration-500" 
                     data-aos="fade-up" 
                     data-aos-delay="{{ $index * 100 }}">
                    
                    {{-- Icône avec effet Glow au hover --}}
                    <div class="w-14 h-14 bg-services-accent rounded-2xl flex items-center justify-center mb-6 group-hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-shadow duration-500">
                        <svg class="w-7 h-7 text-services-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $solution['icon'] }}"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-display font-bold text-services-primary mb-4 group-hover:text-services-secondary transition-colors duration-300">
                        {{ $solution['title'] }}
                    </h3>
                    
                    <p class="text-text-muted font-sans mb-6 leading-relaxed">
                        {{ $solution['desc'] }}
                    </p>

                    {{-- Liste des fonctionnalités --}}
                    <ul class="space-y-3 pt-6 border-t border-border">
                        @foreach($solution['features'] as $feature)
                            <li class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-services-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-text font-sans text-sm">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>