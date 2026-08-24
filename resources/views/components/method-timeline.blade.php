@props(['timeline'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Votre parcours</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                De l'inscription à l'emploi
            </h2>
            <p class="text-lg text-gray-600">
                Un accompagnement structuré sur 6 mois, conçu pour vous rendre opérationnel rapidement.
            </p>
        </div>

        <div class="relative max-w-4xl mx-auto">
            <!-- Ligne verticale (desktop) -->
            <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-0.5 bg-gray-200 -translate-x-1/2"></div>
            <!-- Ligne verticale (mobile) -->
            <div class="lg:hidden absolute left-8 top-0 bottom-0 w-0.5 bg-gray-200"></div>

            <div class="space-y-12 lg:space-y-24">
                @foreach($timeline as $index => $step)
                    <div class="relative" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <!-- Point sur la timeline -->
                        <div class="absolute left-8 lg:left-1/2 lg:-translate-x-1/2 w-16 h-16 bg-white border-4 border-accent rounded-full flex items-center justify-center z-10 shadow-lg">
                            <svg class="w-7 h-7 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/>
                            </svg>
                        </div>

                        <!-- Contenu -->
                        <div class="lg:grid lg:grid-cols-2 lg:gap-16 {{ $index % 2 === 0 ? 'lg:pr-1/2' : 'lg:pl-1/2' }}">
                            <div class="{{ $index % 2 === 0 ? 'lg:text-right lg:pr-16' : 'lg:pl-16' }} pl-24 lg:pl-0 pt-4 lg:pt-0">
                                <div class="inline-block px-3 py-1 bg-accent/10 text-accent-dark text-xs font-bold uppercase tracking-wider rounded-full mb-3">
                                    {{ $step['week'] }}
                                </div>
                                <h3 class="text-2xl font-display font-bold text-primary mb-3">
                                    {{ $step['title'] }}
                                </h3>
                                <p class="text-gray-600 leading-relaxed">
                                    {{ $step['description'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
