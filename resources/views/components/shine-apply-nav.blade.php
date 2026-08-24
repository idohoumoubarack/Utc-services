<div class="flex items-center justify-between pt-8 border-t border-gray-100 mt-8">
    <button type="button" x-show="step > 1" @click="step--" class="flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-gray-600 hover:bg-gray-100 transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        <span>Retour</span>
    </button>
    <div x-show="step === 1"></div>

    <button type="button" x-show="step < 4" @click="step++" class="bg-[#2D3E51] text-white px-8 py-3 rounded-xl font-bold hover:bg-[#1A2530] hover:shadow-lg transition-all flex items-center space-x-2">
        <span>Suivant</span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </button>

    <button type="submit" x-show="step === 4" :disabled="!formData.accept_terms || isSubmitting" class="bg-[#FDD500] text-[#2D3E51] px-8 py-3 rounded-xl font-bold hover:bg-[#E5C200] hover:shadow-lg hover:shadow-yellow-500/20 transition-all flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed">
        <template x-if="!isSubmitting">
            <span>Envoyer ma candidature</span>
        </template>
        <template x-if="isSubmitting">
            <span>Envoi en cours...</span>
        </template>
        <svg x-show="!isSubmitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    </button>
</div>