<section class="py-24 bg-white relative overflow-hidden">
    <!-- Motif décoratif : Gradient radial subtil (Cohérence avec l'écosystème Shine) -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-[#FE961C]/10 via-transparent to-transparent pointer-events-none"></div>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(0,74,122,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(0,74,122,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-aos="zoom-in" data-aos-duration="800">
        
        <!-- Titre Principal avec mise en valeur -->
        <h2 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-[#004A7A] mb-6 leading-[1.1] tracking-tight drop-shadow-sm">
            Prêt à bénéficier de <br class="hidden md:block" />
            <span class="text-[#FE961C]">leur expérience ?</span>
        </h2>
        
        <!-- Sous-titre -->
        <p class="text-xl text-[#004A7A]/70 font-sans mb-10 max-w-2xl mx-auto leading-relaxed">
            Intègre la prochaine cohorte de l'UTC-SHINE et accède à ce réseau d'experts dédié à ta réussite.
        </p>

        <!-- Boutons d'action -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            
            {{-- Bouton Principal : Contraste AAA (Orange vif + Texte Bleu profond) --}}
            <a href="{{ route('shine.apply') }}" 
               class="bg-[#FE961C] text-[#004A7A] px-10 py-5 rounded-xl font-display font-extrabold text-lg hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-white group">
                Soumettre mon projet
                <svg class="w-5 h-5 ml-2 inline-block transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
            
            {{-- Bouton Secondaire : Bleu profond Shine --}}
            <a href="https://wa.me/2290155990498" 
               target="_blank" 
               rel="noopener noreferrer" 
               class="bg-[#004A7A] text-white px-10 py-5 rounded-xl font-display font-bold text-lg hover:bg-[#003A60] hover:shadow-lg hover:shadow-[#004A7A]/20 transition-all duration-300 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-[#004A7A] focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                </svg>
                Discuter avec un conseiller
            </a>
        </div>
    </div>
</section>