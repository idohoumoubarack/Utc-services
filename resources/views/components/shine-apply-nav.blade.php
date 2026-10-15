<div class="flex items-center justify-between pt-8 border-t border-[#004A7A]/10 mt-8">
    
    {{-- Bouton Retour (Secondaire) --}}
    <button 
        type="button" 
        x-show="step > 1" 
        @click="step--" 
        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-display font-bold text-[#004A7A]/70 hover:text-[#004A7A] hover:bg-[#004A7A]/5 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#004A7A] focus-visible:ring-offset-2 group"
        aria-label="Revenir à l'étape précédente"
    >
        <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        <span>Retour</span>
    </button>
    
    {{-- Espaceur pour la première étape --}}
    <div x-show="step === 1"></div>

    {{-- Bouton Suivant (Primaire - Bleu profond) --}}
    <button 
        type="button" 
        x-show="step < 4" 
        @click="step++" 
        class="bg-[#004A7A] text-white px-8 py-3 rounded-xl font-display font-bold hover:bg-[#003A60] hover:shadow-lg hover:shadow-[#004A7A]/20 transition-all duration-300 flex items-center space-x-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#004A7A] focus-visible:ring-offset-2 group"
        aria-label="Passer à l'étape suivante"
    >
        <span>Suivant</span>
        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>

    {{-- Bouton Envoyer (Accent - Orange vif, Contraste AAA) --}}
    <button 
        type="submit" 
        x-show="step === 4" 
        :disabled="!formData.accept_terms || isSubmitting" 
        class="bg-[#FE961C] text-[#004A7A] px-8 py-3 rounded-xl font-display font-extrabold hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#FE961C] disabled:hover:shadow-none focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 group"
        aria-label="Envoyer ma candidature"
    >
        <template x-if="!isSubmitting">
            <span>Envoyer ma candidature</span>
        </template>
        <template x-if="isSubmitting">
            <span class="flex items-center space-x-2">
                <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Envoi en cours...</span>
            </span>
        </template>
        <svg x-show="!isSubmitting" class="w-5 h-5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
        </svg>
    </button>
</div>