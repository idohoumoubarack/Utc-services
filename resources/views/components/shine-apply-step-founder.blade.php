<div x-show="step === 1" 
     x-transition:enter="transition ease-out duration-300" 
     x-transition:enter-start="opacity-0 translate-x-4" 
     x-transition:enter-end="opacity-100 translate-x-0" 
     class="space-y-6">
    
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-[#2D3E51]">Parle-nous de toi</h2>
        <p class="text-gray-500 text-sm mt-1">Qui est derrière le projet ?</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label for="founder_name" class="block text-sm font-bold text-[#2D3E51] mb-2">
                Nom complet du fondateur principal <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   id="founder_name" 
                   name="founder_name" 
                   x-model="formData.founder_name" 
                   required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all" 
                   placeholder="Ex: Jean-Marc Dossou">
        </div>
        
        <div>
            <label for="founder_email" class="block text-sm font-bold text-[#2D3E51] mb-2">
                Email <span class="text-red-500">*</span>
            </label>
            <input type="email" 
                   id="founder_email" 
                   name="founder_email" 
                   x-model="formData.founder_email" 
                   required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all" 
                   placeholder="ton@email.com">
        </div>
        
        <div>
            <label for="founder_phone" class="block text-sm font-bold text-[#2D3E51] mb-2">
                Téléphone (WhatsApp) <span class="text-red-500">*</span>
            </label>
            <input type="tel" 
                   id="founder_phone" 
                   name="founder_phone" 
                   x-model="formData.founder_phone" 
                   required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all" 
                   placeholder="+229 01 00 00 00 00">
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6 pt-4">
        <div>
            <label class="block text-sm font-bold text-[#2D3E51] mb-3">
                Ton statut actuel <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <template x-for="opt in [{v:'student', l:'Étudiant'},{v:'graduate', l:'Jeune diplômé'},{v:'professional', l:'Professionnel'},{v:'other', l:'Autre'}]">
                    <label class="cursor-pointer">
                        <input type="radio" name="status" :value="opt.v" x-model="formData.status" required class="peer sr-only">
                        <div class="p-3 rounded-xl border-2 border-gray-200 text-center text-sm font-bold text-gray-600 peer-checked:border-[#FDD500] peer-checked:bg-[#FDD500]/10 peer-checked:text-[#2D3E51] transition-all hover:border-gray-300" 
                             x-text="opt.l"></div>
                    </label>
                </template>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-bold text-[#2D3E51] mb-3">
                Taille de l'équipe <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-3 gap-3">
                <template x-for="opt in [{v:'solo', l:'Solo'},{v:'2-3', l:'2-3'},{v:'4+', l:'4+'}]">
                    <label class="cursor-pointer">
                        <input type="radio" name="team_size" :value="opt.v" x-model="formData.team_size" required class="peer sr-only">
                        <div class="p-3 rounded-xl border-2 border-gray-200 text-center text-sm font-bold text-gray-600 peer-checked:border-[#FDD500] peer-checked:bg-[#FDD500]/10 peer-checked:text-[#2D3E51] transition-all hover:border-gray-300" 
                             x-text="opt.l"></div>
                    </label>
                </template>
            </div>
        </div>
    </div>
</div>