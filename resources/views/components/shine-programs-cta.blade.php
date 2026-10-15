<section class="py-24 bg-white relative overflow-hidden">
    <!-- Motif décoratif : Gradient radial + Grille subtile (Cohérence avec l'écosystème Shine) -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-[#FE961C]/10 via-transparent to-transparent pointer-events-none"></div>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(0,74,122,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(0,74,122,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-aos="zoom-in" data-aos-duration="800">

        <!-- Titre Principal avec mise en valeur -->
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-[#004A7A] mb-6 leading-[1.1] tracking-tight drop-shadow-sm">
            Prêt à faire briller <br class="hidden md:block" />
            <span class="text-[#FE961C]">votre projet ?</span>
        </h2>

        <!-- Sous-titre -->
        <p class="text-xl text-[#004A7A]/70 font-sans mb-10 max-w-2xl mx-auto leading-relaxed">
            Les places pour la prochaine cohorte sont limitées. Ne laissez pas votre idée rester dans l'ombre.
        </p>

        <!-- Boutons d'action -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">

            {{-- Bouton Principal : Contraste AAA (Orange vif + Texte Bleu profond) --}}
            <a href="{{ route('shine.apply') }}"
               class="bg-[#FE961C] text-[#004A7A] px-10 py-5 rounded-xl font-display font-extrabold text-lg hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-white group">
                Remplir ma candidature
                <svg class="w-5 h-5 ml-2 inline-block transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>

            {{-- Bouton Secondaire : Bleu profond Shine --}}
            <a href="https://wa.me/2290155990498"
               target="_blank"
               rel="noopener noreferrer"
               class="bg-[#004A7A] text-white px-10 py-5 rounded-xl font-display font-bold text-lg hover:bg-[#003A60] hover:shadow-lg hover:shadow-[#004A7A]/20 transition-all duration-300 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#004A7A] focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                Discuter avec un mentor
            </a>
        </div>
    </div>
</section>
