<div x-show="step === 2" 
     x-transition:enter="transition ease-out duration-300" 
     x-transition:enter-start="opacity-0 translate-x-4" 
     x-transition:enter-end="opacity-100 translate-x-0" 
     class="space-y-6">
    
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-[#2D3E51]">Ton Projet</h2>
        <p class="text-gray-500 text-sm mt-1">Quel problème résous-tu ?</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <label for="project_name" class="block text-sm font-bold text-[#2D3E51] mb-2">
                Nom du projet / startup <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   id="project_name" 
                   name="project_name" 
                   x-model="formData.project_name" 
                   required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all" 
                   placeholder="Ex: PayFacile">
        </div>
        
        <div>
            <label for="sector" class="block text-sm font-bold text-[#2D3E51] mb-2">
                Secteur d'activité <span class="text-red-500">*</span>
            </label>
            <select id="sector" 
                    name="sector" 
                    x-model="formData.sector" 
                    required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all bg-white">
                <option value="">Sélectionne un secteur...</option>
                <option value="fintech">FinTech / Mobile Money</option>
                <option value="edtech">EdTech / Éducation</option>
                <option value="agritech">AgriTech / Agriculture</option>
                <option value="ecommerce">E-commerce / Retail</option>
                <option value="health">Santé / HealthTech</option>
                <option value="services">Services / B2B</option>
                <option value="other">Autre</option>
            </select>
        </div>
    </div>

    <div>
        <label for="problem" class="block text-sm font-bold text-[#2D3E51] mb-2">
            Le Problème (Pain Point) <span class="text-red-500">*</span> 
            <span class="text-xs font-normal text-gray-500">(Min. 50 caractères)</span>
        </label>
        <textarea id="problem" 
                  name="problem" 
                  x-model="formData.problem" 
                  rows="3" 
                  required
                  minlength="50"
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all resize-none" 
                  placeholder="Décris le problème concret que tu as observé sur le terrain..."></textarea>
        <div class="text-xs text-gray-400 mt-1 text-right">
            <span x-text="formData.problem.length"></span>/50 min
        </div>
    </div>

    <div>
        <label for="solution" class="block text-sm font-bold text-[#2D3E51] mb-2">
            Ta Solution <span class="text-red-500">*</span> 
            <span class="text-xs font-normal text-gray-500">(Min. 50 caractères)</span>
        </label>
        <textarea id="solution" 
                  name="solution" 
                  x-model="formData.solution" 
                  rows="3" 
                  required
                  minlength="50"
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all resize-none" 
                  placeholder="Comment ton produit/service résout-il ce problème de manière unique ?"></textarea>
        <div class="text-xs text-gray-400 mt-1 text-right">
            <span x-text="formData.solution.length"></span>/50 min
        </div>
    </div>
</div>