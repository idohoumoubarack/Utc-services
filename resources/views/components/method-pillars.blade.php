@props(['pillars'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Nos fondations</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Les 5 piliers de notre méthode
            </h2>
            <p class="text-lg text-gray-600">
                Une approche holistique qui combine technique, humain et professionnalisme pour garantir votre réussite.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($pillars as $index => $pillar)
                <div class="group bg-gray-50 rounded-2xl p-8 border border-gray-100 hover:border-accent/30 hover:shadow-card hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <!-- Numéro et icône -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 {{ $pillar['color'] }} rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-500">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $pillar['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="text-5xl font-display font-extrabold text-gray-200 group-hover:text-accent/20 transition-colors">0{{ $index + 1 }}</span>
                    </div>

                    <h3 class="text-2xl font-display font-bold text-primary mb-4 group-hover:text-accent transition-colors">
                        {{ $pillar['title'] }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $pillar['description'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
