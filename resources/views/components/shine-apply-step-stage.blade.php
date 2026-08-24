<div x-show="step === 3" 
     x-transition:enter="transition ease-out duration-300" 
     x-transition:enter-start="opacity-0 translate-x-4" 
     x-transition:enter-end="opacity-100 translate-x-0" 
     class="space-y-6">
    
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-[#2D3E51]">Stade d'avancement</h2>
        <p class="text-gray-500 text-sm mt-1">Où en es-tu concrètement ?</p>
    </div>

    <div>
        <label class="block text-sm font-bold text-[#2D3E51] mb-3">
            Stade actuel du projet <span class="text-red-500">*</span>
        </label>
        <div class="grid md:grid-cols-3 gap-4">
            <template x-for="opt in [{v:'idea', l:'Idée', d:'Juste un concept'},{v:'prototype', l:'Prototype', d:'MVP ou maquette'},{v:'launched', l:'Lancé', d:'Déjà des clients'}]">
                <label class="cursor-pointer">
                    <input type="radio" name="stage" :value="opt.v" x-model="formData.stage" required class="peer sr-only">
                    <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-[#FDD500] peer-checked:bg-[#FDD500]/10 transition-all hover:border-gray-300 h-full">
                        <div class="font-bold text-[#2D3E51] mb-1" x-text="opt.l"></div>
                        <div class="text-xs text-gray-500" x-text="opt.d"></div>
                    </div>
                </label>
            </template>
        </div>
    </div>

    <div x-show="formData.stage === 'launched'" x-transition>
        <label for="traction" class="block text-sm font-bold text-[#2D3E51] mb-2">
            Traction actuelle <span class="text-xs font-normal text-gray-500">(Optionnel)</span>
        </label>
        <textarea id="traction" 
                  name="traction" 
                  x-model="formData.traction" 
                  rows="2" 
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all resize-none" 
                  placeholder="Ex: 500 utilisateurs, 100k FCFA de CA mensuel..."></textarea>
    </div>

    <div>
        <label class="block text-sm font-bold text-[#2D3E51] mb-3">
            De quoi as-tu le plus besoin chez UTC-SHINE ? <span class="text-red-500">*</span> 
            <span class="text-xs font-normal text-gray-500">(Plusieurs choix possibles)</span>
        </label>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <template x-for="need in ['Mentorat', 'Espace Coworking', 'Financement', 'Réseau', 'Formation Tech', 'Formation Business']">
                <label class="cursor-pointer">
                    <input type="checkbox" name="needs[]" :value="need" x-model="formData.needs" class="peer sr-only">
                    <div class="p-3 rounded-xl border-2 border-gray-200 text-center text-sm font-bold text-gray-600 peer-checked:border-[#FDD500] peer-checked:bg-[#FDD500]/10 peer-checked:text-[#2D3E51] transition-all hover:border-gray-300" 
                         x-text="need"></div>
                </label>
            </template>
        </div>
    </div>
</div>