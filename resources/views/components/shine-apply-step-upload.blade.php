<div x-show="step === 4" 
     x-transition:enter="transition ease-out duration-300" 
     x-transition:enter-start="opacity-0 translate-x-4" 
     x-transition:enter-end="opacity-100 translate-x-0" 
     class="space-y-6">
    
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-[#2D3E51]">Pitch Deck & Validation</h2>
        <p class="text-gray-500 text-sm mt-1">Dernière ligne droite.</p>
    </div>

    <!-- Zone d'Upload Premium -->
    <div>
        <label class="block text-sm font-bold text-[#2D3E51] mb-2">
            Ton Pitch Deck <span class="text-xs font-normal text-gray-500">(Optionnel mais recommandé)</span>
        </label>
        <p class="text-xs text-gray-500 mb-3">PDF, PPT ou PPTX. Max 10MB.</p>
        
        <div class="relative">
            <input type="file" 
                   x-ref="fileInput" 
                   @change="handleFileUpload" 
                   accept=".pdf,.ppt,.pptx" 
                   class="hidden">
            
            <div @click="$refs.fileInput.click()" 
                 @dragover.prevent="isDragging = true" 
                 @dragleave.prevent="isDragging = false" 
                 @drop.prevent="isDragging = false; handleFileDrop($event)"
                 class="border-2 border-dashed rounded-2xl p-8 text-center cursor-pointer transition-all duration-300"
                 :class="isDragging ? 'border-[#FDD500] bg-[#FDD500]/5' : 'border-gray-300 hover:border-[#FDD500] hover:bg-gray-50'">
                
                <template x-if="!formData.pitch_deck">
                    <div>
                        <div class="w-12 h-12 bg-[#FDD500]/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                        </div>
                        <p class="font-bold text-[#2D3E51] mb-1">Clique pour uploader ou glisse ton fichier ici</p>
                        <p class="text-xs text-gray-500">Nous acceptons les formats PDF et PowerPoint</p>
                    </div>
                </template>

                <template x-if="formData.pitch_deck">
                    <div class="flex items-center justify-center space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="text-left flex-grow min-w-0">
                            <p class="font-bold text-[#2D3E51] text-sm truncate" x-text="formData.pitch_deck.name"></p>
                            <p class="text-xs text-gray-500" x-text="formatFileSize(formData.pitch_deck.size)"></p>
                        </div>
                        <button @click.stop="removeFile" type="button" class="text-gray-400 hover:text-red-500 transition-colors flex-shrink-0" aria-label="Supprimer le fichier">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
            
            <!-- Input caché pour le formulaire réel -->
            <input type="file" 
                   name="pitch_deck" 
                   x-ref="realFileInput" 
                   class="hidden" 
                   @change="syncFileToRealInput()"
                   accept=".pdf,.ppt,.pptx">
        </div>
    </div>

    <!-- Consentement -->
    <div class="pt-4">
        <label class="flex items-start space-x-3 cursor-pointer group">
            <input type="checkbox" 
                   x-model="formData.accept_terms" 
                   name="accept_terms" 
                   required 
                   class="w-5 h-5 rounded border-gray-300 text-[#FDD500] focus:ring-[#FDD500] focus:ring-offset-0 mt-0.5">
            <span class="text-sm text-gray-600 group-hover:text-[#2D3E51] transition-colors">
                J'accepte que mes données soient traitées par UTC-SHINE dans le cadre de ma candidature et j'atteste de l'exactitude des informations fournies. <span class="text-red-500">*</span>
            </span>
        </label>
    </div>
</div>