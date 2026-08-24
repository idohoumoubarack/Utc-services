<div class="flex items-center justify-between pt-8 border-t border-gray-100">
    <!-- Bouton Précédent -->
    <button
        x-show="currentStep > 1"
        @click="previousStep()"
        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-gray-600 hover:bg-gray-100 transition-all duration-300"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        <span>Précédent</span>
    </button>
    <div x-show="currentStep === 1"></div>

    <!-- Bouton Suivant / Soumettre -->
    <button
        x-show="currentStep < 4"
        @click="nextStep()"
        class="bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-dark hover:shadow-lg transition-all duration-300 flex items-center space-x-2"
    >
        <span>Suivant</span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <button
        x-show="currentStep === 4"
        @click="submitForm()"
        :disabled="!canSubmit"
        class="bg-accent text-primary px-8 py-3 rounded-xl font-bold hover:bg-accent-dark hover:shadow-glow transition-all duration-300 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
    >
        <span>Soumettre l'inscription</span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </button>
</div>
