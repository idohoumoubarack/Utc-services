@props(['syllabus'])

<section id="syllabus" class="py-20 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mb-32 pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                Programme Détaillé
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 mb-4 tracking-tight leading-tight">
                Un parcours progressif et intensif
            </h2>
            <p class="text-lg text-text-muted font-sans max-w-2xl mx-auto leading-relaxed">
                Conçu par des professionnels pour vous rendre opérationnel rapidement, module par module.
            </p>
        </div>

        <div class="space-y-4" x-data="{ openModule: 0 }">
            @foreach($syllabus as $index => $module)
                @php
                    $isActive = "openModule === {$index}";
                @endphp

                <div
                    class="bg-surface rounded-2xl border border-border overflow-hidden shadow-sm transition-all duration-300"
                    :class="{ 'shadow-md border-academy-accent/30': {{ $isActive }} }"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 400) }}"
                >
                    <button
                        @click="openModule = openModule === {{ $index }} ? -1 : {{ $index }}"
                        :aria-expanded="{{ $isActive }} ? 'true' : 'false'"
                        aria-controls="module-content-{{ $index }}"
                        class="w-full flex items-center justify-between p-6 text-left transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-inset rounded-2xl"
                    >
                        <div class="flex items-center space-x-4">
                            <!-- Badge Numéro (Change de couleur quand actif) -->
                            <div
                                class="w-12 h-12 rounded-xl flex items-center justify-center font-display font-bold text-lg flex-shrink-0 transition-all duration-300 shadow-sm"
                                :class="{{ $isActive }} ? 'bg-academy-accent text-academy-primary' : 'bg-academy-primary text-white'"
                            >
                                {{ $index + 1 }}
                            </div>

                            <div>
                                <h3 class="text-lg font-display font-bold text-academy-primary mb-1 transition-colors duration-300" :class="{{ $isActive }} ? 'text-academy-accent' : ''">
                                    {{ $module['title'] }}
                                </h3>
                                <div class="flex items-center text-sm text-text-muted font-sans">
                                    <svg class="w-4 h-4 mr-1.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $module['duration'] }}
                                </div>
                            </div>
                        </div>

                        <!-- Flèche d'accordéon -->
                        <svg
                            class="w-5 h-5 text-text-muted/60 transition-transform duration-300 flex-shrink-0"
                            :class="{ 'rotate-180 text-academy-accent': {{ $isActive }} }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Contenu du module -->
                    <div
                        id="module-content-{{ $index }}"
                        x-show="openModule === {{ $index }}"
                        x-collapse
                        x-cloak
                        class="border-t border-border"
                    >
                        <div class="p-6 pt-5 bg-academy-primary/[0.02]">
                            <ul class="space-y-3">
                                @foreach($module['lessons'] as $lessonIndex => $lesson)
                                    <li class="flex items-start space-x-3 group">
                                        <svg class="w-5 h-5 text-academy-accent flex-shrink-0 mt-0.5 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                        </svg>
                                        <span class="text-text font-sans leading-relaxed group-hover:text-academy-primary transition-colors duration-300">
                                            {{ $lesson }}
                                        </span>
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

<style>
    [x-cloak] { display: none !important; }
</style>
