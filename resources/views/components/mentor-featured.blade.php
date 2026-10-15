@props(['mentor'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
    $name = $mentor['name'] ?? 'Mentor';
    $role = $mentor['role'] ?? 'Formateur Expert';
    $image = $mentor['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=600&h=600&fit=crop';
    $specialtyLabel = $mentor['specialtyLabel'] ?? 'Expert';
    $quote = $mentor['quote'] ?? 'Passionné par la transmission du savoir.';
    $bio = $mentor['bio'] ?? 'Un parcours riche et une expertise reconnue dans son domaine.';
    $companies = $mentor['companies'] ?? [];
    $experience = $mentor['experience'] ?? '—';
    $projects = $mentor['projects'] ?? '—';
    $students = $mentor['students'] ?? '—';
@endphp

<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- En-tête de section -->
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Portrait
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 tracking-tight leading-tight">
                Mentor à la une
            </h2>
        </div>

        <!-- Carte principale (Style Premium) -->
        <div class="max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-academy-primary rounded-3xl p-8 md:p-12 lg:p-16 text-white relative overflow-hidden shadow-2xl shadow-academy-primary/20 border border-white/5">
                
                <!-- Grille décorative subtile (Style Vercel/Linear) -->
                <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
                
                <!-- Éléments décoratifs -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-academy-accent/10 rounded-full blur-[100px] -mr-32 -mt-32 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-[80px] -ml-20 -mb-20 pointer-events-none"></div>

                <div class="grid lg:grid-cols-5 gap-12 items-center relative z-10">
                    
                    <!-- Photo -->
                    <div class="lg:col-span-2 group" data-aos="zoom-in" data-aos-delay="200">
                        <div class="relative">
                            <!-- Glow décoratif derrière l'image -->
                            <div class="absolute inset-0 bg-academy-accent/20 rounded-2xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            
                            <img
                                src="{{ $image }}"
                                alt="{{ $name }}, {{ $role }} - Mentor vedette UTC-ACADEMY"
                                class="relative w-full aspect-square object-cover rounded-2xl shadow-2xl group-hover:scale-[1.02] transition-transform duration-500"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="lg:col-span-3">
                        <!-- Badge spécialité (Contraste AAA) -->
                        <div class="inline-block px-3 py-1.5 bg-academy-accent/10 text-academy-accent text-xs font-bold uppercase tracking-wider rounded-full mb-4 border border-academy-accent/20">
                            {{ $specialtyLabel }}
                        </div>
                        
                        <!-- Nom -->
                        <h3 class="text-3xl md:text-4xl font-display font-extrabold mb-2 tracking-tight">
                            {{ $name }}
                        </h3>
                        
                        <!-- Rôle -->
                        <p class="text-xl text-white/80 font-sans mb-6">{{ $role }}</p>

                        <!-- Citation (Premium) -->
                        <blockquote class="border-l-4 border-academy-accent pl-6 mb-8 relative">
                            <!-- Guillemet décoratif -->
                            <div class="absolute -top-2 -left-2 text-academy-accent/20 text-6xl font-display font-bold leading-none select-none">"</div>
                            <p class="text-lg italic text-white/90 leading-relaxed font-sans relative z-10">
                                "{{ $quote }}"
                            </p>
                        </blockquote>

                        <!-- Bio -->
                        <p class="text-white/70 font-sans mb-8 leading-relaxed">
                            {{ $bio }}
                        </p>

                        <!-- Parcours entreprises -->
                        @if(count($companies) > 0)
                            <div class="mb-8">
                                <div class="text-xs font-bold uppercase tracking-wider text-white/50 mb-3 font-sans">Parcours professionnel</div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($companies as $company)
                                        <span class="px-3 py-1.5 bg-white/5 backdrop-blur-sm text-white/90 text-sm rounded-lg border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-300">
                                            {{ $company }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/10">
                            <div class="group/stat">
                                <div class="text-3xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_10px_rgba(252,215,11,0.2)] transition-all duration-300 group-hover/stat:scale-105">
                                    {{ $experience }}
                                </div>
                                <div class="text-xs text-white/50 font-sans uppercase tracking-wider font-medium">Expérience</div>
                            </div>
                            <div class="group/stat">
                                <div class="text-3xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_10px_rgba(252,215,11,0.2)] transition-all duration-300 group-hover/stat:scale-105">
                                    {{ $projects }}
                                </div>
                                <div class="text-xs text-white/50 font-sans uppercase tracking-wider font-medium">Projets</div>
                            </div>
                            <div class="group/stat">
                                <div class="text-3xl font-display font-extrabold text-academy-accent mb-1 tracking-tight drop-shadow-[0_0_10px_rgba(252,215,11,0.2)] transition-all duration-300 group-hover/stat:scale-105">
                                    {{ $students }}
                                </div>
                                <div class="text-xs text-white/50 font-sans uppercase tracking-wider font-medium">Étudiants</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>