<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Objectifs</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4">
                Ce que vous allez apprendre
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
            @foreach($outcomes as $outcome)
                @php
                    // ✅ SÉCURITÉ : Extrait la chaîne de caractères si $outcome est un tableau
                    $outcomeText = is_array($outcome)
                        ? ($outcome['item'] ?? implode(', ', $outcome))
                        : $outcome;
                @endphp

                <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-gray-50 transition-colors" data-aos="fade-up">
                    <div class="flex-shrink-0 w-10 h-10 bg-accent/10 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-accent-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-primary font-semibold leading-relaxed">{{ $outcomeText }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
