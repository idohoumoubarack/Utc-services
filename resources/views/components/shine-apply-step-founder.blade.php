<div 
    x-show="step === 1" 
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
        </div>
        <h2 class="text-2xl md:text-3xl font-display font-extrabold text-[#004A7A] tracking-tight">
            Parle-nous de toi
        </h2>
        <p class="text-[#004A7A]/60 font-sans text-sm mt-2">
            Qui est derrière le projet ? Ces informations nous permettent de te recontacter facilement.
        </p>
    </div>

    <!-- Champs de saisie principaux -->
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Nom complet -->
        <div class="md:col-span-2">
            <label for="founder_name" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Nom complet du fondateur principal <span class="text-[#FE961C]" aria-hidden="true">*</span>
                <span class="sr-only">(obligatoire)</span>
            </label>
            <input 
                type="text" 
                id="founder_name" 
                name="founder_name" 
                x-model="formData.founder_name" 
                required
                autocomplete="name"
                class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans" 
                placeholder="Ex: Jean-Marc Dossou"
            >
        </div>
        
        <!-- Email -->
        <div>
            <label for="founder_email" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Adresse email <span class="text-[#FE961C]" aria-hidden="true">*</span>
                <span class="sr-only">(obligatoire)</span>
            </label>
            <input 
                type="email" 
                id="founder_email" 
                name="founder_email" 
                x-model="formData.founder_email" 
                required
                autocomplete="email"
                class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans" 
                placeholder="ton@email.com"
            >
        </div>
        
        <!-- Téléphone -->
        <div>
            <label for="founder_phone" class="block text-sm font-semibold text-[#004A7A] mb-2">
                Téléphone (WhatsApp) <span class="text-[#FE961C]" aria-hidden="true">*</span>
                <span class="sr-only">(obligatoire)</span>
            </label>
            <input 
                type="tel" 
                id="founder_phone" 
                name="founder_phone" 
                x-model="formData.founder_phone" 
                required
                autocomplete="tel"
                class="w-full px-4 py-3.5 rounded-xl border border-[#004A7A]/20 bg-white text-[#004A7A] placeholder-[#004A7A]/40 focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/20 outline-none transition-all duration-300 font-sans" 
                placeholder="+229 01 00 00 00 00"
            >
        </div>
    </div>

    <!-- Sélecteurs rapides (Radio buttons stylisés) -->
    <div class="grid md:grid-cols-2 gap-8 pt-2">
        <!-- Statut actuel -->
        <div>
            <label class="block text-sm font-semibold text-[#004A7A] mb-3">
                Ton statut actuel <span class="text-[#FE961C]" aria-hidden="true">*</span>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <template x-for="opt in [{v:'student', l:'Étudiant'},{v:'graduate', l:'Jeune diplômé'},{v:'professional', l:'Professionnel'},{v:'other', l:'Autre'}]">
                    <label class="cursor-pointer relative">
                        <input 
                            type="radio" 
                            name="status" 
                            :value="opt.v" 
                            x-model="formData.status" 
                            required 
                            class="peer sr-only"
                        >
                        <div class="p-3.5 rounded-xl border-2 border-[#004A7A]/20 text-center text-sm font-semibold text-[#004A7A]/70 
                                    peer-checked:border-[#FE961C] peer-checked:bg-[#FE961C]/10 peer-checked:text-[#004A7A] peer-checked:ring-1 peer-checked:ring-[#FE961C]
                                    hover:border-[#004A7A]/40 hover:bg-[#004A7A]/5 
                                    transition-all duration-300" 
                             x-text="opt.l">
                        </div>
                    </label>
                </template>
            </div>
        </div>
        
        <!-- Taille de l'équipe -->
        <div>
            <label class="block text-sm font-semibold text-[#004A7A] mb-3">
                Taille de l'équipe <span class="text-[#FE961C]" aria-hidden="true">*</span>
            </label>
            <div class="grid grid-cols-3 gap-3">
                <template x-for="opt in [{v:'solo', l:'Solo'},{v:'2-3', l:'2-3'},{v:'4+', l:'4+'}]">
                    <label class="cursor-pointer relative">
                        <input 
                            type="radio" 
                            name="team_size" 
                            :value="opt.v" 
                            x-model="formData.team_size" 
                            required 
                            class="peer sr-only"
                        >
                        <div class="p-3.5 rounded-xl border-2 border-[#004A7A]/20 text-center text-sm font-semibold text-[#004A7A]/70 
                                    peer-checked:border-[#FE961C] peer-checked:bg-[#FE961C]/10 peer-checked:text-[#004A7A] peer-checked:ring-1 peer-checked:ring-[#FE961C]
                                    hover:border-[#004A7A]/40 hover:bg-[#004A7A]/5 
                                    transition-all duration-300" 
                             x-text="opt.l">
                        </div>
                    </label>
                </template>
            </div>
        </div>
    </div>
</div>