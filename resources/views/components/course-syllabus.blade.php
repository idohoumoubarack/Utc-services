@props(['syllabus'])

<section id="syllabus" class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Programme détaillé</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4 mb-6">
                5 modules pour devenir développeur
            </h2>
            <p class="text-lg text-gray-600">
                Un parcours progressif et intensif, conçu par des professionnels.
            </p>
        </div>

        <div class="space-y-4" x-data="{ openModule: 0 }">
            @foreach($syllabus as $index => $module)
                <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <button
                        @click="openModule = openModule === {{ $index }} ? -1 : {{ $index }}"
                        class="w-full flex items-center justify-between p-6 text-left hover:bg-gray-50 transition-colors"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <h3 class="text-lg font-display font-bold text-primary mb-1">{{ $module['title'] }}</h3>
                                <div class="flex items-center text-sm text-gray-500">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $module['duration'] }}
                                </div>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-gray-400 transition-transform flex-shrink-0" :class="{ 'rotate-180': openModule === {{ $index }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="openModule === {{ $index }}" x-collapse class="border-t border-gray-100">
                        <div class="p-6 pt-4">
                            <ul class="space-y-3">
                                @foreach($module['lessons'] as $lesson)
                                    <li class="flex items-start space-x-3">
                                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                        <span class="text-gray-700">{{ $lesson }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
