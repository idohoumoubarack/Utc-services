<div 
    x-show="step === 3" 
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
        </div>
        <h2 class="text-2xl md:text-3xl font-display font-extrabold text-[#004A7A] tracking-tight">
            Stade d'avancement
        </h2>
        <p class="text-[#004A7A]/60 font-sans text-sm mt-2">
            Où en es-tu concrètement ? Sois honnête, il n'y a pas de mauvaise réponse.
        </p>
    </div>

    <!-- Stade actuel du projet (Radio buttons stylisés) -->
    <div>
        <label class="block text-sm font-semibold text-[#004A7A] mb-3">
            Stade actuel du projet <span class="text-[#FE961C]" aria-hidden="true">*</span>
            <span class="sr-only">(obligatoire)</span>
        </label>
        <div class="grid md:grid-cols-3 gap-4">
            <template x-for="opt in [{v:'idea', l:'Idée', d:'Juste un concept', i:'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'},{v:'prototype', l:'Prototype', d:'MVP ou maquette', i:'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'},{v:'launched', l:'Lancé', d:'Déjà des clients', i:'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'}]">
                <label class="cursor-pointer relative">
                    <input 
                        type="radio" 
                        name="stage" 
                        :value="opt.v" 
                        x-model="formData.stage" 
                        required 
                        class="peer sr-only"
                    >
                    <div class="p-5 rounded-xl border-2 border-[#004A7A]/20 bg-white
                                peer-checked:border-[#FE961C] peer-checked:bg-[#FE961C]/5 peer-checked:ring-1 peer-checked:ring-[#FE961C]
                                hover:border-[#004A7A]/40 hover:bg-[#004A7A]/5
                                transition-all duration-300 h-full flex flex-col">
                        <!-- Icône thématique -->
                        <div class="w-10 h-10 rounded-lg bg-[#004A7A]/5 flex items-center justify-center mb-3 peer-checked:bg-[#FE961C]/10 transition-colors duration-300">
                            <svg class="w-5 h-5 text-[#004A7A]/60 peer-checked:text-[#FE961C] transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="opt.i"></path>
                            </svg>
                        </div>
                        <div class="font-display font-bold text-[#004A7A] mb-1" x-text="opt.l"></div>
                        <div class="text-xs text-[#004A7A]/60 font-sans" x-text="opt.d"></div>
                    </div>
                </label>
            </template>
        </div>
    </div>

    <!-- Champ conditionnel : Traction (visible seulement si lancé) -->
    <div 
        x-show="formData.stage === 'launched'" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="bg-[#FE961C]/5 border border-[#FE961C]/20 rounded-2xl p-6"
    >
        <label for="traction" class="flex items-center text-sm font-semibold text-[#004A7A] mb-3">
            <svg class="w-5 h-5 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
            Traction actuelle 
            <span class="text-xs font-normal text-[#004A7A]/50 ml-2">(Optionnel mais valorisant)</span>
        </label>
        <textarea 
            id="traction" 
            name="traction" 
            x-model="formData.traction" 
            rows="3" 
            class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans resize-y" 
            placeholder="Ex: 500 utilisateurs actifs, 100k FCFA de CA mensuel, 3 partenariats signés..."
        ></textarea>
        <p class="text-xs text-[#004A7A]/50 mt-2 flex items-center">
            <svg class="w-3.5 h-3.5 mr-1 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Ces chiffres aideront notre comité à mieux évaluer ton projet.
        </p>
    </div>

    <!-- Besoins chez UTC-SHINE (Checkboxes stylisées) -->
    <div>
        <label class="block text-sm font-semibold text-[#004A7A] mb-3">
            De quoi as-tu le plus besoin chez UTC-SHINE ? <span class="text-[#FE961C]" aria-hidden="true">*</span> 
            <span class="text-xs font-normal text-[#004A7A]/50 ml-1">(Plusieurs choix possibles)</span>
        </label>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <template x-for="need in ['Mentorat', 'Espace Coworking', 'Financement', 'Réseau', 'Formation Tech', 'Formation Business']">
                <label class="cursor-pointer relative">
                    <input 
                        type="checkbox" 
                        name="needs[]" 
                        :value="need" 
                        x-model="formData.needs" 
                        class="peer sr-only"
                    >
                    <div class="p-3.5 rounded-xl border-2 border-[#004A7A]/20 bg-white text-center text-sm font-semibold text-[#004A7A]/70
                                peer-checked:border-[#FE961C] peer-checked:bg-[#FE961C]/10 peer-checked:text-[#004A7A] peer-checked:ring-1 peer-checked:ring-[#FE961C]
                                hover:border-[#004A7A]/40 hover:bg-[#004A7A]/5
                                transition-all duration-300 flex items-center justify-center"
                         x-text="need">
                    </div>
                    <!-- Indicateur visuel de sélection (check) -->
                    <div class="absolute top-2 right-2 w-5 h-5 rounded-full bg-[#FE961C] flex items-center justify-center opacity-0 peer-checked:opacity-100 scale-50 peer-checked:scale-100 transition-all duration-300">
                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </label>
            </template>
        </div>
        <p class="text-xs text-[#004A7A]/50 mt-3 flex items-center">
            <svg class="w-3.5 h-3.5 mr-1 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Ces informations nous aident à t'orienter vers les bons programmes et mentors.
        </p>
    </div>
</div>