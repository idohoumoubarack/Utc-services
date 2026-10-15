<div class="space-y-6" x-show="currentStep === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
    <div class="text-center mb-8">
        <h3 class="text-2xl font-display font-bold text-primary mb-2">Informations de l'Enfant</h3>
        <p class="text-gray-600">L'apprenant qui participera aux ateliers</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Prénom Enfant -->
        <div>
            <label for="child_first_name" class="block text-sm font-bold text-primary mb-2">
                Prénom <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="child_first_name"
                name="child_first_name"
                x-model="formData.child_first_name"
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
                placeholder="Amina"
            >
        </div>

        <!-- Nom Enfant -->
        <div>
            <label for="child_last_name" class="block text-sm font-bold text-primary mb-2">
                Nom <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="child_last_name"
                name="child_last_name"
                x-model="formData.child_last_name"
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
                placeholder="Dossou"
            >
        </div>
    </div>

    <!-- Date de naissance -->
    <div>
        <label for="child_birth_date" class="block text-sm font-bold text-primary mb-2">
            Date de Naissance <span class="text-red-500">*</span>
        </label>
        <input
            type="date"
            id="child_birth_date"
            name="child_birth_date"
            x-model="formData.child_birth_date"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
        >
        <p class="text-xs text-gray-500 mt-1">L'enfant doit avoir entre 8 et 16 ans</p>
    </div>

        <!-- Genre -->
    <div>
        <label class="block text-sm font-bold text-primary mb-2">
            Genre <span class="text-red-500">*</span>
        </label>
        <div class="grid grid-cols-3 gap-4">
            
            <!-- Option Garçon -->
            <label for="gender_garcon" 
                   class="relative flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent/50 transition-all duration-200 group" 
                   :class="{ 'border-accent bg-accent/5 ring-1 ring-accent/20': formData.child_gender === 'garcon' }">
                <input type="radio" id="gender_garcon" name="child_gender" value="garcon" x-model="formData.child_gender" class="sr-only">
                
                <!-- Indicateur visuel personnalisé (Cercle) -->
                <span class="w-5 h-5 rounded-full border-2 border-gray-300 mb-2 group-hover:border-accent transition-colors duration-200"
                      :class="{ 'border-accent bg-accent': formData.child_gender === 'garcon' }">
                    <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.child_gender === 'garcon'" x-transition.scale></span>
                </span>
                
                <span class="font-semibold text-primary">Garçon</span>
            </label>

            <!-- Option Fille -->
            <label for="gender_fille" 
                   class="relative flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent/50 transition-all duration-200 group" 
                   :class="{ 'border-accent bg-accent/5 ring-1 ring-accent/20': formData.child_gender === 'fille' }">
                <input type="radio" id="gender_fille" name="child_gender" value="fille" x-model="formData.child_gender" class="sr-only">
                
                <span class="w-5 h-5 rounded-full border-2 border-gray-300 mb-2 group-hover:border-accent transition-colors duration-200"
                      :class="{ 'border-accent bg-accent': formData.child_gender === 'fille' }">
                    <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.child_gender === 'fille'" x-transition.scale></span>
                </span>
                
                <span class="font-semibold text-primary">Fille</span>
            </label>

            <!-- Option Autre -->
            <label for="gender_autre" 
                   class="relative flex flex-col items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent/50 transition-all duration-200 group" 
                   :class="{ 'border-accent bg-accent/5 ring-1 ring-accent/20': formData.child_gender === 'autre' }">
                <input type="radio" id="gender_autre" name="child_gender" value="autre" x-model="formData.child_gender" class="sr-only">
                
                <span class="w-5 h-5 rounded-full border-2 border-gray-300 mb-2 group-hover:border-accent transition-colors duration-200"
                      :class="{ 'border-accent bg-accent': formData.child_gender === 'autre' }">
                    <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.child_gender === 'autre'" x-transition.scale></span>
                </span>
                
                <span class="font-semibold text-primary">Autre</span>
            </label>

        </div>
    </div>
    <!-- Niveau scolaire -->
    <div>
        <label for="child_school_level" class="block text-sm font-bold text-primary mb-2">
            Niveau Scolaire Actuel <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="child_school_level"
            name="child_school_level"
            x-model="formData.child_school_level"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
            placeholder="Ex: CM2, 6ème, 4ème..."
        >
    </div>
</div>
