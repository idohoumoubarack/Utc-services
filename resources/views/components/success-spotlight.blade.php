@props(['promotion'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
    $year = $promotion['year'] ?? '2024';
    $data = $promotion['data'] ?? [];
    $major = $data['major_supreme'] ?? [];
    
    $name = $major['name'] ?? 'Major de Promotion';
    $specialty = $major['specialty'] ?? 'Excellence Académique';
    $image = $major['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=600&h=600&fit=crop';
    $grade = $major['grade'] ?? '20/20';
    $quote = $major['quote'] ?? 'L\'excellence n\'est pas un acte, mais une habitude.';
    $project = $major['project'] ?? [];
    $projectName = $project['name'] ?? 'Projet de Fin d\'Études';
    $projectDesc = $project['desc'] ?? 'Un projet innovant qui a marqué la promotion.';
    
    // Extraction de la note (ex: "18/20" → "18")
    $gradeValue = explode('/', $grade)[0] ?? '20';
@endphp

<section 
    class="py-24 bg-background relative overflow-hidden"
    x-show="activeYear === '{{ $year }}'"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    x-cloak
>
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-academy-accent/5 rounded-full blur-[150px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                <svg class="w-3.5 h-3.5 inline-block mr-1.5 text-academy-accent" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z" clip-rule="evenodd"/>
                </svg>
                Major Suprême
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary tracking-tight leading-tight">
                Le fleuron de la promotion <span class="text-academy-accent">{{ $year }}</span>
            </h2>
        </div>

        <!-- Carte Spotlight Premium -->
        <div class="max-w-5xl mx-auto" data-aos="zoom-in" data-aos-delay="100">
            <div class="relative bg-surface rounded-3xl shadow-2xl shadow-academy-primary/10 border border-border overflow-hidden hover:shadow-academy-primary/20 transition-shadow duration-500">
                
                <!-- Bandeau décoratif doré (Premium) -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-academy-accent to-transparent"></div>
                
                <!-- Grille décorative subtile sur le côté gauche -->
                <div class="absolute top-0 left-0 bottom-0 w-1/2 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

                <div class="grid lg:grid-cols-2">
                    
                    <!-- Côté gauche : Photo et Trophée (Fond Bleu Ardoise) -->
                    <div class="relative bg-academy-primary p-8 md:p-12 flex flex-col justify-center items-center text-center overflow-hidden">
                        
                        <!-- Glow d'ambiance doré -->
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-academy-accent/10 rounded-full blur-[100px] pointer-events-none"></div>
                        
                        <!-- Badge "Major XXXX" (Contraste AAA : Jaune d'or + Bleu Ardoise) -->
                        <div class="absolute top-6 left-6 z-10">
                            <div class="flex items-center space-x-2 bg-academy-accent text-academy-primary px-3 py-1.5 rounded-full text-xs font-display font-extrabold uppercase tracking-wider shadow-[0_0_15px_rgba(252,215,11,0.3)]">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z" clip-rule="evenodd"/>
                                </svg>
                                <span>Major {{ $year }}</span>
                            </div>
                        </div>

                        <!-- Photo du Major avec effet premium -->
                        <div class="relative w-48 h-48 md:w-64 md:h-64 mb-8 group" data-aos="zoom-in" data-aos-delay="200">
                            <!-- Glow pulsant derrière la photo -->
                            <div class="absolute inset-0 bg-academy-accent/30 rounded-full blur-2xl floating"></div>
                            
                            <!-- Cercle décoratif -->
                            <div class="absolute inset-0 border-2 border-academy-accent/20 rounded-full scale-110 floating" style="animation-delay: 0.5s;"></div>
                            
                            <img 
                                src="{{ $image }}" 
                                alt="{{ $name }}, Major de la promotion {{ $year }}" 
                                class="relative w-full h-full object-cover rounded-full border-4 border-academy-accent shadow-2xl group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>

                        <!-- Nom -->
                        <h3 class="text-3xl md:text-4xl font-display font-extrabold text-white mb-2 tracking-tight drop-shadow-sm">
                            {{ $name }}
                        </h3>
                        
                        <!-- Spécialité -->
                        <p class="text-academy-accent font-display font-bold text-lg mb-6">
                            {{ $specialty }}
                        </p>

                        <!-- Badge Note (Premium avec glow) -->
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-academy-accent/10 backdrop-blur-sm border-2 border-academy-accent/50 rounded-2xl shadow-[0_0_20px_rgba(252,215,11,0.2)] hover:shadow-[0_0_30px_rgba(252,215,11,0.4)] transition-shadow duration-300">
                            <div class="text-center">
                                <div class="text-3xl font-display font-extrabold text-academy-accent leading-none tracking-tight drop-shadow-[0_0_10px_rgba(252,215,11,0.3)]">
                                    {{ $gradeValue }}
                                </div>
                                <div class="text-[10px] text-academy-accent/70 font-bold uppercase tracking-wider mt-1">/20</div>
                            </div>
                        </div>
                    </div>

                    <!-- Côté droit : Citation et Projet (Fond Clair) -->
                    <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center relative">
                        
                        <!-- Guillemet décoratif géant -->
                        <svg class="absolute top-8 right-8 w-20 h-20 text-academy-accent/5 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/>
                        </svg>

                        <!-- Citation -->
                        <blockquote class="relative z-10 mb-8">
                            <p class="text-xl md:text-2xl font-display font-medium text-academy-primary leading-relaxed italic">
                                "{{ $quote }}"
                            </p>
                        </blockquote>

                        <!-- Projet de Fin d'Études -->
                        <div class="relative z-10 bg-background rounded-2xl p-6 border border-border hover:border-academy-accent/30 transition-colors duration-300">
                            <div class="flex items-center space-x-2 mb-3">
                                <svg class="w-4 h-4 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <div class="text-xs font-bold uppercase tracking-wider text-text-muted font-sans">Projet de Fin d'Études</div>
                            </div>
                            <h4 class="text-xl font-display font-bold text-academy-primary mb-2 tracking-tight">
                                {{ $projectName }}
                            </h4>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">
                                {{ $projectDesc }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    [x-cloak] { display: none !important; }
</style>