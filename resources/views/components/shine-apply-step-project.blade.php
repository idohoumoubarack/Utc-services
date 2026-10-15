<div 
    x-show="step === 2" 
    x-transition:enter="transition ease-out duration-300" 
    x-transition:enter-start="opacity-0 translate-x-4" 
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 -translate-x-4"
    class="space-y-8"
>
    <!-- En-tête de l'étape -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#FE961C]/10 text-[#FE961C] mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
            </svg>
        </div>
        <h2 class="text-2xl md:text-3xl font-display font-extrabold text-[#004A7A] tracking-tight">
            Ton Projet
        </h2>
        <p class="text-[#004A7A]/60 font-sans text-sm mt-2">
            Quel problème résous-tu ? Sois clair et concis sur la valeur que tu apportes.
        </p>
    </div>

    <!-- Champs de saisie principaux -->
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Nom du projet -->
        <div>
            <label for="project_name" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Nom du projet / startup <span class="text-[#FE961C]" aria-hidden="true">*</span>
                <span class="sr-only">(obligatoire)</span>
            </label>
            <input 
                type="text" 
                id="project_name" 
                name="project_name" 
                x-model="formData.project_name" 
                required
                autocomplete="organization"
                class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans" 
                placeholder="Ex: PayFacile"
            >
        </div>
        
        <!-- Secteur d'activité -->
        <div>
            <label for="sector" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Secteur d'activité <span class="text-[#FE961C]" aria-hidden="true">*</span>
                <span class="sr-only">(obligatoire)</span>
            </label>
            <div class="relative">
                <select 
                    id="sector" 
                    name="sector" 
                    x-model="formData.sector" 
                    required
                    class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans appearance-none cursor-pointer"
                >
                    <option value="" disabled selected>Sélectionne un secteur...</option>
                    <option value="fintech">FinTech / Mobile Money</option>
                    <option value="edtech">EdTech / Éducation</option>
                    <option value="agritech">AgriTech / Agriculture</option>
                    <option value="ecommerce">E-commerce / Retail</option>
                    <option value="health">Santé / HealthTech</option>
                    <option value="services">Services / B2B</option>
                    <option value="other">Autre</option>
                </select>
                <!-- Icône de dropdown personnalisée -->
                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-[#004A7A]/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Zones de texte (Problème et Solution) -->
    <div class="space-y-6">
        <!-- Le Problème -->
        <div>
            <label for="problem" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Le Problème (Pain Point) <span class="text-[#FE961C]" aria-hidden="true">*</span> 
                <span class="text-xs font-normal text-[#004A7A]/50 ml-1">(Min. 50 caractères)</span>
            </label>
            <textarea 
                id="problem" 
                name="problem" 
                x-model="formData.problem" 
                rows="4" 
                required
                minlength="50"
                class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans resize-y" 
                placeholder="Décris le problème concret que tu as observé sur le terrain..."
            ></textarea>
            <div class="flex justify-end mt-1.5">
                <span 
                    class="text-xs font-medium transition-colors duration-300"
                    :class="formData.problem.length >= 50 ? 'text-[#FE961C]' : 'text-[#004A7A]/40'"
                >
                    <span x-text="formData.problem.length"></span>/50 min
                </span>
            </div>
        </div>

        <!-- Ta Solution -->
        <div>
            <label for="solution" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Ta Solution <span class="text-[#FE961C]" aria-hidden="true">*</span> 
                <span class="text-xs font-normal text-[#004A7A]/50 ml-1">(Min. 50 caractères)</span>
            </label>
            <textarea 
                id="solution" 
                name="solution" 
                x-model="formData.solution" 
                rows="4" 
                required
                minlength="50"
                class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans resize-y" 
                placeholder="Comment ton produit/service résout-il ce problème de manière unique ?"
            ></textarea>
            <div class="flex justify-end mt-1.5">
                <span 
                    class="text-xs font-medium transition-colors duration-300"
                    :class="formData.solution.length >= 50 ? 'text-[#FE961C]' : 'text-[#004A7A]/40'"
                >
                    <span x-text="formData.solution.length"></span>/50 min
                </span>
            </div>
        </div>
    </div>
</div>