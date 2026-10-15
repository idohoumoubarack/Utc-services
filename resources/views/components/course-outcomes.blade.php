@props(['outcomes'])

<section id="outcomes" class="py-20 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl mx-auto text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                Objectifs Pédagogiques
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 tracking-tight leading-tight">
                Ce que vous allez maîtriser
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-5 max-w-5xl mx-auto">
            @foreach($outcomes as $index => $outcome)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Extrait la chaîne de caractères si $outcome est un tableau
                    $outcomeText = is_array($outcome)
                        ? ($outcome['item'] ?? implode(', ', $outcome))
                        : $outcome;
                @endphp

                <div
                    class="group flex items-start space-x-4 p-5 rounded-xl bg-surface border border-border hover:border-academy-accent/50 hover:shadow-lg hover:shadow-academy-primary/5 hover:-translate-y-0.5 transition-all duration-300"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 50, 300) }}"
                >
                    <!-- Icône avec effet de scale au hover -->
                    <div class="flex-shrink-0 w-10 h-10 bg-academy-accent rounded-full flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <!-- Texte -->
                    <div class="pt-1">
                        <p class="text-text font-sans font-medium leading-relaxed group-hover:text-academy-primary transition-colors duration-300">
                            {{ $outcomeText }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

