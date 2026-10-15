<section class="py-16 bg-surface border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- 
            Amélioration UX (Règle 7) : 
            Lignes horizontales sur mobile (divide-y), lignes verticales sur desktop (md:divide-x).
            Ajout de px-4 pour que le texte ne touche jamais les lignes de séparation.
        --}}
        <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-border">
            @foreach($metrics as $index => $metric)
                <div class="py-6 md:py-0 px-4 text-center" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mb-2 tracking-tight">
                        {{ $metric['value'] }}
                    </div>
                    <div class="text-sm text-text-muted font-sans font-medium">
                        {{ $metric['label'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>