<div 
    x-show="step === 4" 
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
        </div>
        <h2 class="text-2xl md:text-3xl font-display font-extrabold text-[#004A7A] tracking-tight">
            Pitch Deck & Validation
        </h2>
        <p class="text-[#004A7A]/60 font-sans text-sm mt-2">
            Dernière ligne droite. Quelques secondes et ton dossier est entre nos mains.
        </p>
    </div>

    <!-- Zone d'Upload Premium -->
    <div>
        <label class="block text-sm font-semibold text-[#004A7A] mb-2">
            Ton Pitch Deck 
            <span class="text-xs font-normal text-[#004A7A]/50 ml-1">(Optionnel mais fortement recommandé)</span>
        </label>
        
        <!-- Badges d'information -->
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#004A7A]/5 text-[#004A7A]/70 border border-[#004A7A]/10">
                <svg class="w-3.5 h-3.5 mr-1 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                PDF, PPT, PPTX
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#004A7A]/5 text-[#004A7A]/70 border border-[#004A7A]/10">
                <svg class="w-3.5 h-3.5 mr-1 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                10 Mo max
            </span>
        </div>
        
        <div class="relative">
            <!-- Input file déclencheur (masqué) -->
            <input 
                type="file" 
                x-ref="fileInput" 
                @change="handleFileUpload" 
                accept=".pdf,.ppt,.pptx" 
                class="hidden"
                aria-hidden="true"
                tabindex="-1">
            
            <div 
                @click="$refs.fileInput.click()" 
                @keydown.enter.prevent="$refs.fileInput.click()"
                @keydown.space.prevent="$refs.fileInput.click()"
                @dragover.prevent="isDragging = true" 
                @dragleave.prevent="isDragging = false" 
                @drop.prevent="isDragging = false; handleFileDrop($event)"
                tabindex="0"
                role="button"
                aria-label="Téléverser ton pitch deck : clique ou glisse ton fichier ici"
                class="relative border-2 border-dashed rounded-2xl p-8 md:p-10 text-center cursor-pointer transition-all duration-300 outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 overflow-hidden"
                :class="isDragging 
                    ? 'border-[#FE961C] bg-[#FE961C]/5 scale-[1.01]' 
                    : 'border-[#004A7A]/20 hover:border-[#FE961C]/50 hover:bg-[#004A7A]/5'">
                
                <!-- ===== ÉTAT VIDE ===== -->
                <template x-if="!formData.pitch_deck">
                    <div>
                        <!-- Halo décoratif -->
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-40 h-40 bg-[#FE961C]/5 rounded-full blur-2xl pointer-events-none"></div>
                        
                        <div class="relative">
                            <div class="w-14 h-14 bg-[#FE961C]/10 rounded-2xl flex items-center justify-center mx-auto mb-5 transition-transform duration-300"
                                 :class="isDragging ? 'scale-110 rotate-6' : ''">
                                <svg class="w-7 h-7 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </div>
                            <p class="font-display font-bold text-[#004A7A] mb-1.5">
                                Clique pour uploader ou <span class="text-[#FE961C]">glisse ton fichier ici</span>
                            </p>
                            <p class="text-xs text-[#004A7A]/50 font-sans">
                                Un pitch deck clair multiplie tes chances d'être retenu
                            </p>
                        </div>
                    </div>
                </template>

                <!-- ===== ÉTAT FICHIER CHARGÉ ===== -->
                <template x-if="formData.pitch_deck">
                    <div class="relative flex items-center justify-center space-x-4 text-left">
                        <!-- Indicateur de succès (Accent Shine) -->
                        <div class="w-14 h-14 bg-[#FE961C] rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md shadow-[#FE961C]/30">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        
                        <div class="flex-grow min-w-0">
                            <p class="font-display font-bold text-[#004A7A] text-sm truncate" x-text="formData.pitch_deck.name"></p>
                            <p class="text-xs text-[#004A7A]/50 font-sans mt-0.5" x-text="formatFileSize(formData.pitch_deck.size)"></p>
                            
                            <!-- Alerte si fichier trop volumineux (> 10 Mo) -->
                            <p 
                                x-show="formData.pitch_deck.size > 10 * 1024 * 1024"
                                x-transition
                                class="mt-1.5 inline-flex items-center text-xs font-semibold text-red-600">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                Fichier trop volumineux (max 10 Mo)
                            </p>
                        </div>
                        
                        <button 
                            @click.stop="removeFile" 
                            @keydown.stop
                            type="button" 
                            class="w-9 h-9 rounded-full bg-[#004A7A]/5 flex items-center justify-center text-[#004A7A]/50 hover:bg-red-50 hover:text-red-600 transition-all duration-300 flex-shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500" 
                            aria-label="Supprimer le fichier téléversé">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
            
            <!-- Input caché pour le formulaire réel (submission) -->
            <input 
                type="file" 
                name="pitch_deck" 
                x-ref="realFileInput" 
                class="hidden" 
                @change="syncFileToRealInput()"
                accept=".pdf,.ppt,.pptx"
                tabindex="-1">
        </div>

        <p class="text-xs text-[#004A7A]/50 mt-3 flex items-start">
            <svg class="w-3.5 h-3.5 mr-1.5 text-[#FE961C] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Ton pitch deck reste strictement confidentiel et n'est partagé qu'avec le comité de sélection.
        </p>
    </div>

    <!-- Consentement (Checkbox personnalisée) -->
    <div class="pt-2">
        <label class="flex items-start space-x-3 cursor-pointer group relative">
            <input 
                type="checkbox" 
                x-model="formData.accept_terms" 
                name="accept_terms" 
                required 
                class="peer sr-only">
            
            <!-- Boîte à cocher personnalisée -->
            <div class="w-6 h-6 rounded-lg border-2 border-[#004A7A]/25 bg-white flex items-center justify-center flex-shrink-0 mt-0.5
                        peer-checked:border-[#FE961C] peer-checked:bg-[#FE961C]
                        peer-focus-visible:ring-2 peer-focus-visible:ring-[#FE961C] peer-focus-visible:ring-offset-2
                        group-hover:border-[#FE961C]/50 transition-all duration-300">
                <svg class="w-4 h-4 text-white opacity-0 scale-50 peer-checked:opacity-100 peer-checked:scale-100 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <span class="text-sm text-[#004A7A]/70 group-hover:text-[#004A7A] transition-colors font-sans leading-relaxed">
                J'accepte que mes données soient traitées par UTC-SHINE dans le cadre de ma candidature et j'atteste de l'exactitude des informations fournies. 
                <a href="{{ route('conditions') }}" target="_blank" class="font-semibold text-[#FE961C] hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">Conditions d'utilisation</a>
                · 
                <a href="{{ route('confidentialite') }}" target="_blank" class="font-semibold text-[#FE961C] hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">Politique de confidentialité</a>
                <span class="text-[#FE961C]" aria-hidden="true">*</span>
                <span class="sr-only">(obligatoire)</span>
            </span>
        </label>

        <!-- Message d'aide si non coché -->
        <p 
            x-show="!formData.accept_terms" 
            x-transition
            class="mt-3 ml-9 inline-flex items-center text-xs font-medium text-[#004A7A]/50">
            <svg class="w-3.5 h-3.5 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            Tu dois accepter ces conditions pour finaliser ta candidature.
        </p>
    </div>
</div>