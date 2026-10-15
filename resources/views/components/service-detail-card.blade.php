@props([
    'title',
    'description',
    'features',
    'icon',
    'delay' => 0,
    'slug' => null
])

@php
    // Défense en profondeur (Règle 17) : s'assurer que features est bien un tableau
    $featuresArray = is_array($features) ? $features : [];
@endphp

{{-- Si un slug est fourni, on rend TOUTE la carte cliquable (Règle 7 : UX) --}}
@if($slug)
    <a href="{{ route('services.show', $slug) }}" 
       class="group block h-full bg-surface rounded-2xl p-8 border border-border hover:border-services-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-500 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2"
       data-aos="fade-up"
       data-aos-delay="{{ $delay }}"
       aria-label="En savoir plus sur : {{ $title }}">
@else
    <div class="group block h-full bg-surface rounded-2xl p-8 border border-border hover:border-services-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-500"
         data-aos="fade-up"
         data-aos-delay="{{ $delay }}">
@endif

        {{-- Icône --}}
        <div class="w-14 h-14 bg-services-primary/5 rounded-xl flex items-center justify-center mb-6 group-hover:bg-services-accent transition-colors duration-500">
            {{-- Note Accessibilité (Règle 9) : L'icône reste bleu foncé (services-primary) même au survol pour garantir un contraste AAA sur le fond turquoise --}}
            <svg class="w-7 h-7 text-services-primary transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
            </svg>
        </div>

        {{-- Titre & Description --}}
        <h3 class="text-xl font-display font-bold text-services-primary mb-3 group-hover:text-services-secondary transition-colors duration-300">
            {{ $title }}
        </h3>
        <p class="text-text-muted font-sans text-sm leading-relaxed mb-6">
            {{ $description }}
        </p>

        {{-- Liste des features --}}
        <ul class="space-y-3">
            @foreach($featuresArray as $feature)
                @php
                    // Gère à la fois ['feature'] et [['item' => 'feature']]
                    $featureText = is_array($feature) ? ($feature['item'] ?? '') : $feature;
                @endphp
                @if($featureText)
                    <li class="flex items-start space-x-3 text-sm text-text font-sans">
                        <svg class="w-5 h-5 text-services-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ $featureText }}</span>
                    </li>
                @endif
            @endforeach
        </ul>

        {{-- Indicateur visuel de clic (si applicable) --}}
        @if($slug)
            <div class="mt-6 flex items-center text-services-primary font-display font-bold text-sm group-hover:text-services-accent transition-colors duration-300">
                <span>Découvrir ce service</span>
                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </div>
        @endif

@if($slug)
    </a>
@else
    </div>
@endif