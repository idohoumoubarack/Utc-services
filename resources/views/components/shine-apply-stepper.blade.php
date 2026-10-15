<div 
    class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20" 
    data-aos="fade-up"
    data-aos-delay="100"
>
    <div 
        class="bg-white rounded-2xl shadow-xl shadow-[#004A7A]/5 border border-[#004A7A]/5 p-6 md:p-8"
        role="navigation" 
        aria-label="Progression du formulaire de candidature"
    >
        <div class="flex items-center justify-between relative">
            
            <!-- Ligne de fond (état inactif) -->
            <div class="absolute top-5 left-0 right-0 h-0.5 bg-[#004A7A]/10 -z-10 mx-12 md:mx-16 rounded-full"></div>
            
            <!-- Ligne de progression active (Dégradé symbolisant la transformation) -->
            <div 
                class="absolute top-5 left-0 h-0.5 -z-10 mx-12 md:mx-16 rounded-full transition-all duration-700 ease-out"
                :style="`width: calc(${(step - 1) * 33.33}% - ${window.innerWidth < 768 ? '48px' : '64px'}); background: linear-gradient(90deg, #004A7A 0%, #FE961C 100%); box-shadow: 0 0 12px rgba(254, 150, 28, 0.3);`"
            ></div>

            @php 
                $steps = [
                    ['label' => 'Profil', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['label' => 'Projet', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
                    ['label' => 'Stade', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                    ['label' => 'Pitch Deck', 'icon' => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12']
                ]; 
            @endphp
            
            @foreach($steps as $index => $stepData)
                @php
                    $stepNumber = $index + 1;
                    $label = $stepData['label'];
                    $icon = $stepData['icon'];
                @endphp
                
                <div 
                    class="flex flex-col items-center bg-white px-2 relative group/step"
                    :aria-current="step === {{ $stepNumber }} ? 'step' : false"
                    aria-label="Étape {{ $stepNumber }} : {{ $label }}"
                >
                    <!-- Cercle de l'étape -->
                    <div 
                        class="w-10 h-10 rounded-full flex items-center justify-center font-display font-bold text-sm transition-all duration-500 border-2 relative"
                        :class="{ 
                            // ✅ ÉTAPE COMPLÉTÉE : Orange vif + coche blanche + ombre orange
                            'bg-[#FE961C] border-[#FE961C] text-white shadow-lg shadow-[#FE961C]/30 scale-100': step > {{ $stepNumber }},
                            // 🔵 ÉTAPE ACTIVE : Bleu profond + numéro blanc + anneau orange animé
                            'bg-[#004A7A] border-[#004A7A] text-white shadow-lg shadow-[#004A7A]/30 scale-110 ring-4 ring-[#FE961C]/20': step === {{ $stepNumber }},
                            // ⚪ ÉTAPE FUTURE : Blanc + bordure bleu pâle + texte bleu pâle
                            'bg-white border-[#004A7A]/20 text-[#004A7A]/40': step < {{ $stepNumber }}
                        }"
                    >
                        <!-- Icône de coche (étape complétée) -->
                        <template x-if="step > {{ $stepNumber }}">
                            <svg 
                                class="w-5 h-5 transition-all duration-500"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 scale-50"
                                x-transition:enter-end="opacity-100 scale-100"
                                fill="none" 
                                stroke="currentColor" 
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </template>
                        
                        <!-- Icône thématique (étape active) -->
                        <template x-if="step === {{ $stepNumber }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path>
                            </svg>
                        </template>
                        
                        <!-- Numéro (étape future) -->
                        <template x-if="step < {{ $stepNumber }}">
                            <span x-text="{{ $stepNumber }}"></span>
                        </template>
                        
                        <!-- Pulse animé sur l'étape active -->
                        <template x-if="step === {{ $stepNumber }}">
                            <span class="absolute inset-0 rounded-full bg-[#FE961C]/20 animate-ping" style="animation-duration: 2s;"></span>
                        </template>
                    </div>
                    
                    <!-- Label de l'étape -->
                    <span 
                        class="text-xs font-semibold mt-3 hidden md:block transition-all duration-300 whitespace-nowrap"
                        :class="{ 
                            'text-[#FE961C] font-bold': step === {{ $stepNumber }},
                            'text-[#004A7A]': step > {{ $stepNumber }},
                            'text-[#004A7A]/40': step < {{ $stepNumber }}
                        }"
                        x-text="'{{ $label }}'"
                    ></span>
                    
                    <!-- Tooltip mobile (visible au tap) -->
                    <div 
                        class="absolute -bottom-8 left-1/2 -translate-x-1/2 md:hidden opacity-0 group-hover/step:opacity-100 transition-opacity duration-300 pointer-events-none"
                        x-show="step === {{ $stepNumber }}"
                    >
                        <span class="text-xs font-semibold text-[#FE961C] whitespace-nowrap">{{ $label }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>