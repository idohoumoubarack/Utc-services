@extends('layouts.app')

@section('content')
    {{-- 1. En-tête de page --}}
    <x-page-header
        title="Nos Prestations"
        subtitle="Des solutions numériques et éducatives sur mesure pour accélérer votre croissance et celle de vos équipes à Parakou et au-delà."
    />

    {{-- 2. Détail des services principaux (Dynamique) --}}
    <section class="py-24 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8">

                @forelse($services as $service)
                    <x-service-detail-card
                        :title="$service['title']"
                        :description="$service['description']"
                        :features="$service['features']"
                        :icon="$service['icon']"
                        :delay="$service['delay']"
                        :slug="$service['slug']"
                    />
                @empty
                    {{-- Fallback UX (Règle 7) --}}
                    <div class="col-span-full text-center py-16 bg-surface rounded-2xl border-2 border-dashed border-border">
                        <p class="text-text-muted font-medium">Aucune prestation n'est actuellement disponible.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

    {{-- 3. Pont vers les pôles secondaires --}}
    <x-poles-bridge />

    {{-- 4. Call to Action (CTA) Final --}}
    <section class="py-24 bg-services-primary relative overflow-hidden">
        <!-- Dégradé radial de profondeur (Style Premium) -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,_var(--tw-gradient-stops))] from-services-accent/20 via-transparent to-transparent"></div>
        <!-- Motif de points subtil -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-30"></div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6 tracking-tight">
                Vous avez un projet en tête ?
            </h2>
            <p class="text-xl text-white/80 font-sans mb-10 max-w-2xl mx-auto">
                Discutons de vos objectifs. Notre équipe à Parakou est prête à vous accompagner dès aujourd'hui.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                {{-- Bouton Principal : Turquoise avec texte Bleu Foncé (Contraste AAA) --}}
                <a href="{{ route('contact') }}" class="btn-services-primary inline-flex items-center justify-center px-8 py-4">
                    Prendre rendez-vous
                </a>
                
                {{-- Bouton Secondaire : Outline Blanc --}}
                <a href="https://wa.me/2290155990498" target="_blank" rel="noopener noreferrer" class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-white/10 hover:border-white/60 transition-all duration-300 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-white/50">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Nous écrire sur WhatsApp
                </a>
            </div>
        </div>              
    </section>
@endsection