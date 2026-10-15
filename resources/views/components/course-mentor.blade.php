@props(['mentor'])

@php
    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
    $name = $mentor['name'] ?? 'Expert';
    $role = $mentor['role'] ?? 'Formateur';
    $bio = $mentor['bio'] ?? 'Formateur expérimenté avec une passion pour l\'enseignement.';
    $image = $mentor['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=400&fit=crop';
    $experience = $mentor['experience'] ?? '10+';
    $projects = $mentor['projects'] ?? '50+';
    $students = $mentor['students'] ?? '500+';
@endphp

<section id="mentor" class="py-20 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                Votre Formateur
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 tracking-tight leading-tight">
                Apprenez avec un expert
            </h2>
        </div>

        <div class="max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-surface rounded-3xl p-8 md:p-12 border border-border shadow-xl shadow-academy-primary/5 hover:shadow-2xl transition-shadow duration-500">
                <div class="grid md:grid-cols-3 gap-8 lg:gap-12 items-center">

                    <!-- Image du mentor -->
                    <div class="md:col-span-1" data-aos="zoom-in" data-aos-delay="200">
                        <div class="relative group">
                            <!-- Glow décoratif derrière l'image -->
                            <div class="absolute inset-0 bg-academy-accent/20 rounded-2xl blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                            <img
                                src="{{ $image }}"
                                alt="{{ $name }} - Formateur UTC-ACADEMY"
                                class="relative w-full aspect-square object-cover rounded-2xl shadow-lg group-hover:scale-[1.02] transition-transform duration-500"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="md:col-span-2">
                        <h3 class="text-2xl md:text-3xl font-display font-bold text-academy-primary mb-2 tracking-tight">
                            {{ $name }}
                        </h3>

                        <p class="text-academy-accent font-display font-semibold text-lg mb-4">
                            {{ $role }}
                        </p>

                        <p class="text-text-muted font-sans mb-6 leading-relaxed">
                            {{ $bio }}
                        </p>

                        <!-- Statistiques -->
                        <div class="grid grid-cols-3 gap-4 pt-6 border-t border-border">
                            <div class="group/stat">
                                <div class="flex items-center space-x-2 mb-1">
                                    <svg class="w-4 h-4 text-academy-accent transition-transform duration-300 group-hover/stat:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <div class="text-2xl md:text-3xl font-display font-extrabold text-academy-primary tracking-tight transition-colors duration-300 group-hover/stat:text-academy-accent">
                                        {{ $experience }}
                                    </div>
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider font-medium">
                                    Ans d'expérience
                                </div>
                            </div>

                            <div class="group/stat">
                                <div class="flex items-center space-x-2 mb-1">
                                    <svg class="w-4 h-4 text-academy-accent transition-transform duration-300 group-hover/stat:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <div class="text-2xl md:text-3xl font-display font-extrabold text-academy-primary tracking-tight transition-colors duration-300 group-hover/stat:text-academy-accent">
                                        {{ $projects }}
                                    </div>
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider font-medium">
                                    Projets réalisés
                                </div>
                            </div>

                            <div class="group/stat">
                                <div class="flex items-center space-x-2 mb-1">
                                    <svg class="w-4 h-4 text-academy-accent transition-transform duration-300 group-hover/stat:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <div class="text-2xl md:text-3xl font-display font-extrabold text-academy-primary tracking-tight transition-colors duration-300 group-hover/stat:text-academy-accent">
                                        {{ $students }}
                                    </div>
                                </div>
                                <div class="text-xs text-text-muted font-sans uppercase tracking-wider font-medium">
                                    Étudiants formés
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
