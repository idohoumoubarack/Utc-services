<section class="py-24 bg-[#004A7A] relative overflow-hidden">
    <!-- Motif décoratif : Gradient radial + Grille subtile (Cohérence avec le reste de l'écosystème Shine) -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-[#FE961C]/15 via-transparent to-transparent pointer-events-none"></div>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            
            <!-- Colonne Gauche : Appel au partenariat -->
            <div data-aos="fade-right" data-aos-duration="800">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-white mb-6 leading-[1.1] tracking-tight drop-shadow-sm">
                    Tu veux sponsoriser <br class="hidden md:block" />
                    <span class="text-[#FE961C]">nos événements ?</span>
                </h2>
                <p class="text-lg text-white/80 font-sans mb-8 leading-relaxed max-w-lg">
                    Rejoignez les entreprises qui soutiennent l'innovation à Parakou. Visibilité, recrutement de talents et accès exclusif aux meilleurs projets.
                </p>
                
                {{-- Bouton Principal (Contraste AAA + Animation) --}}
                <a href="mailto:partners@utc-services.bj" 
                   class="inline-flex items-center bg-[#FE961C] text-[#004A7A] px-8 py-4 rounded-xl font-display font-extrabold text-lg hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#004A7A] group">
                    Devenir partenaire
                    <svg class="w-5 h-5 ml-2 inline-block transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <!-- Colonne Droite : Newsletter (Glassmorphism) -->
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 md:p-10 shadow-2xl shadow-[#004A7A]/20" data-aos="fade-left" data-aos-duration="800" data-aos-delay="100">
                <h3 class="text-2xl font-display font-bold text-white mb-3 tracking-tight">Reçois l'agenda chaque mois</h3>
                <p class="text-white/70 font-sans mb-6 leading-relaxed">Inscris-toi à notre newsletter pour ne manquer aucun Workshop ou Pitch Night.</p>
                
                <form class="flex flex-col sm:flex-row gap-3" action="#" method="POST">
                    @csrf
                    <input 
                        type="email" 
                        name="email"
                        placeholder="ton@email.com" 
                        aria-label="Adresse email pour la newsletter"
                        class="flex-grow px-5 py-4 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/50 focus:outline-none focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/30 transition-all duration-300 font-sans"
                        required
                    >
                    <button 
                        type="submit" 
                        class="bg-[#FE961C] text-[#004A7A] px-6 py-4 rounded-xl font-display font-extrabold hover:bg-[#e58515] hover:shadow-[0_0_20px_rgba(254,150,28,0.3)] transition-all duration-300 whitespace-nowrap focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#004A7A]">
                        S'abonner
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>