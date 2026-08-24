@props(['currentStep', 'totalSteps'])

<div class="mb-12" data-aos="fade-up">
    <div class="flex items-center justify-between max-w-2xl mx-auto">
        @for($i = 1; $i <= $totalSteps; $i++)
            <div class="flex items-center">
                <!-- Cercle de l'étape -->
                <div class="relative flex flex-col items-center">
                    <div
                        class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-500"
                        :class="{
                            'bg-accent text-primary scale-110': currentStep === {{ $i }},
                            'bg-primary text-white': currentStep > {{ $i }},
                            'bg-gray-200 text-gray-500': currentStep < {{ $i }}
                        }"
                    >
                        <template x-if="currentStep > {{ $i }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </template>
                        <template x-if="currentStep <= {{ $i }}">
                            <span x-text="{{ $i }}"></span>
                        </template>
                    </div>
                    <span class="absolute -bottom-8 text-xs font-semibold whitespace-nowrap"
                          :class="{ 'text-primary': currentStep >= {{ $i }}, 'text-gray-400': currentStep < {{ $i }} }">
                        @if($i === 1) Parent
                        @elseif($i === 2) Enfant
                        @elseif($i === 3) Programme
                        @else Confirmation
                        @endif
                    </span>
                </div>

                <!-- Ligne de connexion -->
                @if(!$loop->last)
                    <div class="flex-1 h-1 mx-2 rounded-full transition-all duration-500"
                         :class="{ 'bg-primary': currentStep > {{ $i }}, 'bg-gray-200': currentStep <= {{ $i }} }">
                    </div>
                @endif
            </div>
        @endfor
    </div>
</div>
