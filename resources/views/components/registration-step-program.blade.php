@props(['programs'])

<div class="space-y-6" x-show="currentStep === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
    <div class="text-center mb-8">
        <h3 class="text-2xl font-display font-bold text-primary mb-2">Choix du Programme</h3>
        <p class="text-gray-600">Sélectionnez la formation adaptée à votre enfant</p>
    </div>

    <!-- Type de programme -->
    <div>
        <label class="block text-sm font-bold text-primary mb-4">
            Programme souhaité <span class="text-red-500">*</span>
        </label>
        <div class="space-y-3">
            @foreach($programs as $key => $program)
                <label
                    class="relative flex items-start p-6 border-2 border-gray-200 rounded-2xl cursor-pointer hover:border-accent transition-all duration-300"
                    :class="{ 'border-accent bg-accent/5 shadow-lg': formData.program_type === '{{ $key }}' }"
                >
                    <input type="radio" name="program_type" value="{{ $key }}" x-model="formData.program_type" class="sr-only">

                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="font-display font-bold text-primary text-lg">{{ $program['name'] }}</h4>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">{{ $program['age'] }}</span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">Horaires : {{ implode(' / ', $program['schedule']) }}</p>
                        <div class="text-accent-dark font-bold">{{ $program['price'] }}</div>
                    </div>

                    <div class="ml-4 mt-1">
                        <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center" :class="{ 'border-accent bg-accent': formData.program_type === '{{ $key }}' }">
                            <svg x-show="formData.program_type === '{{ $key }}'" class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Horaire préféré -->
    <div x-show="formData.program_type">
        <label for="preferred_schedule" class="block text-sm font-bold text-primary mb-2">
            Horaire préféré <span class="text-red-500">*</span>
        </label>
        <select
            id="preferred_schedule"
            name="preferred_schedule"
            x-model="formData.preferred_schedule"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white"
        >
            <option value="">Sélectionnez un horaire...</option>
            <template x-if="formData.program_type === 'decouverte' || formData.program_type === 'codeurs'">
                <optgroup label="Ateliers réguliers">
                    <option value="mercredi">Mercredi 14h-17h</option>
                    <option value="samedi">Samedi 9h-12h</option>
                </optgroup>
            </template>
            <template x-if="formData.program_type === 'camp'">
                <optgroup label="Sessions de camp">
                    <option value="juillet">Session Juillet 2026</option>
                    <option value="aout">Session Août 2026</option>
                </optgroup>
            </template>
        </select>
    </div>
</div>
