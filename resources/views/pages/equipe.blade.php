@extends('layouts.app')

@section('content')
    {{-- 1. En-tête de page (Déjà mis à jour avec la nouvelle charte) --}}
    <x-page-header
        title="Notre Équipe"
        subtitle="Derrière UTC-SERVICES, il y a des experts passionnés, des pédagogues dévoués et des innovateurs qui construisent l'écosystème numérique de demain à Parakou."
    />

    {{-- 2. Philosophie de l'équipe --}}
    <section class="py-20 bg-surface overflow-hidden relative">
        <!-- Élément décoratif subtil -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-services-accent/5 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                        Notre ADN
                    </span>
                    <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mt-4 mb-6 tracking-tight">
                        L'expertise au service de la transmission
                    </h2>
                    <p class="text-text-muted font-sans mb-6 leading-relaxed text-lg">
                        Chez UTC-SERVICES, nous croyons que la technologie n'a de valeur que si elle est partagée. Notre équipe est composée de professionnels actifs dans le secteur numérique, ce qui garantit que nos formations et nos services sont alignés avec les exigences réelles du marché.
                    </p>
                    <p class="text-text-muted font-sans leading-relaxed text-lg">
                        De la direction technique à nos formateurs de l'UTC-ACADEMY, chaque membre incarne nos valeurs d'excellence, d'intégrité et d'innovation.
                    </p>
                </div>
                
                <div class="relative" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&q=80" alt="Collaboration équipe UTC" class="rounded-2xl shadow-xl w-full h-[400px] object-cover">
                    
                    <!-- Badge flottant (Nouvelle palette + Contraste AAA) -->
                    <div class="absolute -bottom-6 -left-6 bg-services-accent p-6 rounded-2xl shadow-[0_0_25px_rgba(31,200,200,0.3)] hidden md:block">
                        <div class="text-3xl font-display font-extrabold text-services-primary">100%</div>
                        <div class="text-sm font-bold text-services-primary/80 font-sans">Experts Certifiés</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Grille de l'équipe (Dynamique) --}}
    <section class="py-24 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                    Les visages de UTC
                </span>
                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mt-4 tracking-tight">
                    Rencontrez nos experts
                </h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($members as $member)
                    <x-team-card
                        :name="$member['name']"
                        :role="$member['role']"
                        :image="$member['image']"
                        :linkedin="$member['linkedin']"
                        :twitter="$member['twitter']"
                        :delay="$member['delay']"
                    />
                @empty
                    {{-- Fallback UX (Règle 7) --}}
                    <div class="col-span-full text-center py-16 bg-surface rounded-2xl border-2 border-dashed border-border">
                        <p class="text-text-muted font-medium">Notre équipe s'agrandit. Revenez bientôt pour découvrir nos nouveaux experts.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. Appel à candidature --}}
    @include('components.join-us-cta')
@endsection