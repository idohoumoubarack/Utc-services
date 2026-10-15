@props(['methodology'])

<section class="py-24 bg-services-primary relative overflow-hidden">
    <!-- Grille subtile premium (Style Vercel/Linear) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Glow d'ambiance central -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-services-accent/5 rounded-full blur-[120px] pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Notre Méthodologie
            </span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-white mt-4 mb-6 tracking-tight">
                Une approche éprouvée en 5 étapes
            </h2>
            <p class="text-lg text-white/80 font-sans">
                Un processus structuré et transparent pour garantir le succès de votre projet de transformation.
            </p>
        </div>

        <div class="relative max-w-6xl mx-auto">
            <!-- Ligne de connexion avec dégradé aux extrémités (Premium) -->
            <div class="hidden lg:block absolute top-12 left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
            
            <div class="grid md:grid-cols-5 gap-8 lg:gap-4">
                @foreach($methodology as $index => $step)
                    <div class="group relative text-center" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        
                        {{-- Cercle de l'étape avec effet Glow au hover --}}
                        <div class="relative inline-flex items-center justify-center w-24 h-24 bg-services-primary-dark border-2 border-services-accent rounded-full mb-6 group-hover:scale-110 group-hover:shadow-[0_0_25px_rgba(31,200,200,0.4)] transition-all duration-500 z-10">
                            <span class="text-3xl font-display font-extrabold text-services-accent group-hover:text-white transition-colors duration-500">
                                {{ $step['step'] }}
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-display font-bold text-white mb-2 group-hover:text-services-accent transition-colors duration-300">
                            {{ $step['title'] }}
                        </h3>
                        
                        {{-- Description avec largeur max pour rester lisible sur 5 colonnes --}}
                        <p class="text-sm text-white/60 font-sans leading-relaxed max-w-[200px] mx-auto">
                            {{ $step['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>