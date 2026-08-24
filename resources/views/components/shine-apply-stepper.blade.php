<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20" data-aos="fade-up">
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8">
        <div class="flex items-center justify-between relative">
            <!-- Ligne de fond -->
            <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-200 -z-10 mx-12"></div>
            <!-- Ligne de progression active -->
            <div class="absolute top-5 left-0 h-0.5 bg-[#FDD500] -z-10 mx-12 transition-all duration-500" 
                 :style="`width: calc(${(step - 1) * 33.33}% - 24px)`"></div>

            @php $steps = ['Profil', 'Projet', 'Stade', 'Pitch Deck']; @endphp
            @foreach($steps as $index => $label)
                <div class="flex flex-col items-center bg-white px-2">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 border-2"
                         :class="{ 
                            'bg-[#FDD500] border-[#FDD500] text-[#2D3E51]': step > {{ $index + 1 }},
                            'bg-[#2D3E51] border-[#2D3E51] text-white': step === {{ $index + 1 }},
                            'bg-white border-gray-200 text-gray-400': step < {{ $index + 1 }}
                         }">
                        <template x-if="step > {{ $index + 1 }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </template>
                        <template x-if="step <= {{ $index + 1 }}">
                            <span x-text="{{ $index + 1 }}"></span>
                        </template>
                    </div>
                    <span class="text-xs font-bold mt-2 hidden md:block" 
                          :class="{ 'text-[#2D3E51]': step >= {{ $index + 1 }}, 'text-gray-400': step < {{ $index + 1 }} }" 
                          x-text="{{ $label }}"></span>
                </div>
            @endforeach
        </div>
    </div>
</div>
