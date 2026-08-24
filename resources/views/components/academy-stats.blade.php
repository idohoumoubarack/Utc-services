<section class="py-16 bg-primary relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:30px_30px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid md:grid-cols-4 gap-8 text-center divide-x divide-white/10">

            {{-- 1. Apprenants formés --}}
            <div data-aos="fade-up" data-aos-delay="0">
                <div class="text-4xl md:text-5xl font-display font-extrabold text-accent mb-2">
                    {{ number_format($stats['students_count'] ?? 0, 0, ',', ' ') }}+
                </div>
                <div class="text-gray-300 text-sm font-medium uppercase tracking-wider">Apprenants formés</div>
            </div>

            {{-- 2. Taux d'insertion --}}
            <div data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl md:text-5xl font-display font-extrabold text-accent mb-2">
                    {{ $stats['success_rate'] ?? 0 }}%
                </div>
                <div class="text-gray-300 text-sm font-medium uppercase tracking-wider">Taux d'insertion</div>
            </div>

            {{-- 3. Entreprises partenaires --}}
            <div data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl md:text-5xl font-display font-extrabold text-accent mb-2">
                    {{ $stats['partners_count'] ?? 50 }}+
                </div>
                <div class="text-gray-300 text-sm font-medium uppercase tracking-wider">Entreprises partenaires</div>
            </div>

            {{-- 4. Mentors experts --}}
            <div data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl md:text-5xl font-display font-extrabold text-accent mb-2">
                    {{ $stats['mentors_count'] ?? 0 }}
                </div>
                <div class="text-gray-300 text-sm font-medium uppercase tracking-wider">Mentors experts</div>
            </div>

        </div>
    </div>
</section>
