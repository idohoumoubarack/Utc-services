@props(['safetyPoints'])

<section class="py-24 bg-academy-primary relative overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Blobs d'ambiance -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-academy-accent/10 rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -mr-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-accent text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20 backdrop-blur-sm">
                Votre tranquillité d'esprit
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-white mt-4 mb-6 tracking-tight leading-tight drop-shadow-sm">
                Un environnement sûr <br class="hidden md:block" />et <span class="text-academy-accent">bienveillant</span>
            </h2>
            <p class="text-lg text-white/80 font-sans leading-relaxed">
                Nous savons que confier votre enfant est une décision importante. Voici nos engagements pour garantir sa sécurité et son épanouissement.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($safetyPoints as $index => $point)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $title = $point['title'] ?? 'Engagement';
                    $desc = $point['desc'] ?? 'Description de notre engagement.';
                    $icon = $point['icon'] ?? 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z';
                @endphp

                <div 
                    class="group relative bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 hover:border-academy-accent/30 hover:shadow-xl hover:shadow-academy-accent/5 hover:-translate-y-1 transition-all duration-500" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 300) }}"
                >
                    <!-- Icône (Contraste AAA : Fond doré + Icône bleu ardoise) -->
                    <div class="w-14 h-14 bg-academy-accent rounded-xl flex items-center justify-center mb-6 shadow-[0_0_15px_rgba(252,215,11,0.2)] group-hover:scale-110 group-hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-500">
                        <svg class="w-7 h-7 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-display font-bold text-white mb-3 tracking-tight group-hover:text-academy-accent transition-colors duration-300">
                        {{ $title }}
                    </h3>
                    
                    <p class="text-white/70 font-sans leading-relaxed">
                        {{ $desc }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>