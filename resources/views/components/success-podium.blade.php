@props(['promotion'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs sur les données imbriquées
    $year = $promotion['year'] ?? '2024';
    $majors = $promotion['data']['majors'] ?? [];
@endphp

<section 
    class="py-24 bg-background relative overflow-hidden"
    x-show="activeYear === '{{ $year }}'"
    x-transition:enter="transition ease-out duration-500 delay-200"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    x-cloak
>
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                Le Podium
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary tracking-tight leading-tight">
                Le Top 3 de la promotion <span class="text-academy-accent">{{ $year }}</span>
            </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6 lg:gap-8 max-w-5xl mx-auto items-end">
            @foreach($majors as $index => $major)
                @php
                    // Fallbacks par carte
                    $name = $major['name'] ?? 'Étudiant';
                    $specialty = $major['specialty'] ?? 'Excellence';
                    $image = $major['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop';
                    $rank = $major['rank'] ?? ($index + 1) . 'ème';
                    $project = $major['project'] ?? [];
                    $projectName = $project['name'] ?? 'Projet de Fin d\'Études';
                    $grade = $major['grade'] ?? '20/20';
                    $gradeValue = explode('/', $grade)[0] ?? '20';

                    // Logique visuelle du Podium (Ordre : 2ème, 1er, 3ème sur desktop)
                    $isFirst = ($index === 0);
                    $orderClass = $isFirst ? 'md:order-2 md:z-10' : ($index === 1 ? 'md:order-1' : 'md:order-3');
                    $heightClass = $isFirst ? 'md:-mt-6' : ''; // Légère surélévation pour la 1ère place
                    
                    // Styles conditionnels Premium
                    $borderClass = $isFirst ? 'border-academy-accent shadow-[0_0_30px_rgba(252,215,11,0.15)]' : 'border-border';
                    $badgeClass = $isFirst 
                        ? 'bg-academy-accent text-academy-primary shadow-[0_0_10px_rgba(252,215,11,0.4)]' 
                        : 'bg-surface text-text-muted border border-border';
                    $imageBorder = $isFirst ? 'border-academy-accent' : 'border-border';
                @endphp

                <div 
                    class="group relative bg-surface rounded-2xl p-6 lg:p-8 border-2 {{ $borderClass }} hover:shadow-xl hover:-translate-y-1 transition-all duration-500 {{ $orderClass }} {{ $heightClass }}" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 150, 300) }}"
                >
                    <!-- Couronne décorative pour la 1ère place -->
                    @if($isFirst)
                        <div class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(252,215,11,0.5)] z-20">
                            <svg class="w-5 h-5 text-academy-primary" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @endif

                    <!-- Photo et Badge Rang -->
                    <div class="flex justify-center mb-6 relative">
                        <div class="relative">
                            <!-- Glow d'ambiance pour la 1ère place -->
                            @if($isFirst)
                                <div class="absolute inset-0 bg-academy-accent/20 rounded-full blur-xl floating"></div>
                            @endif
                            
                            <img 
                                src="{{ $image }}" 
                                alt="{{ $name }}, {{ $rank }} de la promotion {{ $year }}" 
                                class="relative w-28 h-28 lg:w-32 lg:h-32 rounded-full object-cover border-4 {{ $imageBorder }} shadow-lg group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                                decoding="async"
                            >
                            
                            <!-- Badge Rang -->
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 {{ $badgeClass }} px-4 py-1.5 rounded-full text-xs font-display font-extrabold uppercase tracking-wider whitespace-nowrap transition-all duration-300">
                                {{ $rank }}
                            </div>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="text-center">
                        <h3 class="text-xl font-display font-bold text-academy-primary mb-1 tracking-tight group-hover:text-academy-accent transition-colors duration-300">
                            {{ $name }}
                        </h3>
                        <p class="text-sm text-text-muted font-sans mb-5">{{ $specialty }}</p>

                        <!-- Projet -->
                        <div class="bg-background rounded-xl p-4 mb-5 border border-border group-hover:border-academy-accent/30 transition-colors duration-300">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-text-muted mb-1.5 flex items-center justify-center space-x-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <span>Projet</span>
                            </div>
                            <div class="font-display font-bold text-academy-primary text-sm line-clamp-2 leading-snug">
                                {{ $projectName }}
                            </div>
                        </div>

                        <!-- Note (Style Médaille) -->
                        <div class="inline-flex items-center justify-center w-16 h-16 {{ $isFirst ? 'bg-academy-accent/10 border-academy-accent/50' : 'bg-surface border-border' }} border-2 rounded-2xl shadow-sm group-hover:shadow-md transition-shadow duration-300">
                            <div class="text-center">
                                <div class="text-xl font-display font-extrabold {{ $isFirst ? 'text-academy-accent' : 'text-academy-primary' }} leading-none tracking-tight">
                                    {{ $gradeValue }}
                                </div>
                                <div class="text-[9px] {{ $isFirst ? 'text-academy-accent/70' : 'text-text-muted' }} font-bold uppercase tracking-wider mt-0.5">/20</div>
                            </div>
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