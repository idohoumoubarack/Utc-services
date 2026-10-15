<section class="py-16 md:py-20 bg-academy-primary relative overflow-hidden">
    <!-- Grille décorative subtile (Style Linear/Vercel) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <!-- Glow d'ambiance central -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid md:grid-cols-4 gap-8 md:gap-12">

            {{-- 1. Apprenants formés --}}
            <div class="text-center group" data-aos="fade-up" data-aos-delay="0">
                <div class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-academy-accent mb-3 tracking-tight group-hover:scale-105 transition-transform duration-500 drop-shadow-[0_0_15px_rgba(252,215,11,0.3)]">
                    {{ number_format($stats['students_count'] ?? 0, 0, ',', ' ') }}<span class="text-academy-accent/60">+</span>
                </div>
                <div class="text-white/70 text-sm font-sans font-medium uppercase tracking-wider">Apprenants formés</div>
            </div>

            {{-- 2. Taux d'insertion --}}
            <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-academy-accent mb-3 tracking-tight group-hover:scale-105 transition-transform duration-500 drop-shadow-[0_0_15px_rgba(252,215,11,0.3)]">
                    {{ $stats['success_rate'] ?? 0 }}<span class="text-academy-accent/60">%</span>
                </div>
                <div class="text-white/70 text-sm font-sans font-medium uppercase tracking-wider">Taux d'insertion</div>
            </div>

            {{-- 3. Entreprises partenaires --}}
            <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-academy-accent mb-3 tracking-tight group-hover:scale-105 transition-transform duration-500 drop-shadow-[0_0_15px_rgba(252,215,11,0.3)]">
                    {{ $stats['partners_count'] ?? 50 }}<span class="text-academy-accent/60">+</span>
                </div>
                <div class="text-white/70 text-sm font-sans font-medium uppercase tracking-wider">Entreprises partenaires</div>
            </div>

            {{-- 4. Mentors experts --}}
            <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-academy-accent mb-3 tracking-tight group-hover:scale-105 transition-transform duration-500 drop-shadow-[0_0_15px_rgba(252,215,11,0.3)]">
                    {{ $stats['mentors_count'] ?? 0 }}
                </div>
                <div class="text-white/70 text-sm font-sans font-medium uppercase tracking-wider">Mentors experts</div>
            </div>

        </div>
    </div>
</section>