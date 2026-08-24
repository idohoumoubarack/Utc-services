@props(['programs'])

<section id="programmes" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Nos Ateliers</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Apprendre en s'amusant
            </h2>
            <p class="text-lg text-gray-600">
                Des parcours adaptés à chaque tranche d'âge pour éveiller la curiosité et développer la logique numérique.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($programs as $index => $program)
                <div class="group bg-white rounded-3xl p-8 border border-gray-100 hover:border-accent/30 hover:shadow-xl hover:-translate-y-2 transition-all duration-500 relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <!-- Badge âge -->
                    <div class="absolute top-6 right-6">
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-extrabold uppercase tracking-wider rounded-full">
                            {{ $program['age'] }}
                        </span>
                    </div>

                    <div class="w-16 h-16 {{ $program['color'] }} rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $program['icon'] }}"/>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-display font-bold text-primary mb-4 group-hover:text-accent transition-colors">
                        {{ $program['title'] }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        {{ $program['desc'] }}
                    </p>

                    <a href="{{ route('contact') }}" class="inline-flex items-center text-primary font-bold group-hover:text-accent transition-colors">
                        Réserver une place
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
