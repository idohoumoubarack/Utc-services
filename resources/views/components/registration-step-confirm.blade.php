<div class="space-y-6" x-show="currentStep === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
    <div class="text-center mb-8">
        <h3 class="text-2xl font-display font-bold text-primary mb-2">Récapitulatif & Consentement</h3>
        <p class="text-gray-600">Vérifiez les informations avant de soumettre</p>
    </div>

    <!-- Récapitulatif -->
    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
        <h4 class="font-display font-bold text-primary mb-4 text-lg">📋 Récapitulatif de l'inscription</h4>

        <div class="space-y-4 text-sm">
            <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-200">
                <div>
                    <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Parent</span>
                    <span class="font-bold text-primary" x-text="formData.parent_first_name + ' ' + formData.parent_last_name"></span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Contact</span>
                    <span class="font-bold text-primary" x-text="formData.parent_email"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pb-4 border-b border-gray-200">
                <div>
                    <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Enfant</span>
                    <span class="font-bold text-primary" x-text="formData.child_first_name + ' ' + formData.child_last_name"></span>
                </div>
                <div>
                    <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Âge</span>
                    <span class="font-bold text-primary" x-text="calculateAge(formData.child_birth_date) + ' ans'"></span>
                </div>
            </div>

            <div>
                <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Programme choisi</span>
                <span class="font-bold text-accent-dark text-base" x-text="getProgramName(formData.program_type)"></span>
            </div>
        </div>
    </div>

    <!-- Allergies & Notes médicales -->
    <div>
        <label for="allergies" class="block text-sm font-bold text-primary mb-2">
            Allergies ou restrictions alimentaires
        </label>
        <textarea
            id="allergies"
            name="allergies"
            x-model="formData.allergies"
            rows="2"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all resize-none"
            placeholder="Ex: Allergie aux arachides, intolérance au gluten..."
        ></textarea>
    </div>

    <div>
        <label for="medical_notes" class="block text-sm font-bold text-primary mb-2">
            Notes médicales importantes
        </label>
        <textarea
            id="medical_notes"
            name="medical_notes"
            x-model="formData.medical_notes"
            rows="2"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all resize-none"
            placeholder="Ex: Traitement en cours, conditions particulières..."
        ></textarea>
    </div>

    <!-- Consentements légaux -->
    <div class="space-y-4 pt-4">
        <label class="flex items-start space-x-3 cursor-pointer group">
            <input type="checkbox" x-model="formData.accept_cgu" class="w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 mt-0.5">
            <span class="text-sm text-gray-700 group-hover:text-primary transition-colors">
                J'accepte les <a href="{{ route('conditions') }}" class="text-accent font-bold hover:underline">conditions générales d'utilisation</a> et le règlement intérieur de l'UTC-ACADEMY. <span class="text-red-500">*</span>
            </span>
        </label>

        <label class="flex items-start space-x-3 cursor-pointer group">
            <input type="checkbox" x-model="formData.accept_privacy" class="w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 mt-0.5">
            <span class="text-sm text-gray-700 group-hover:text-primary transition-colors">
                J'autorise l'UTC-ACADEMY à collecter et traiter les données personnelles de mon enfant conformément à la <a href="{{ route('confidentialite') }}" class="text-accent font-bold hover:underline">politique de confidentialité</a>. <span class="text-red-500">*</span>
            </span>
        </label>

        <label class="flex items-start space-x-3 cursor-pointer group">
            <input type="checkbox" x-model="formData.accept_medical" class="w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 mt-0.5">
            <span class="text-sm text-gray-700 group-hover:text-primary transition-colors">
                Je certifie que les informations médicales fournies sont exactes et j'autorise le personnel à intervenir en cas d'urgence. <span class="text-red-500">*</span>
            </span>
        </label>
    </div>
</div>
