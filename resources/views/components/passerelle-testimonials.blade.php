@props(['testimonials'])

<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-6 border border-academy-accent/20">
                Ils nous font confiance
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 tracking-tight leading-tight">
                La famille <span class="text-academy-accent">UTC-ACADEMY</span>
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            @foreach($testimonials as $index => $t)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $type = $t['type'] ?? 'parent';
                    $text = $t['text'] ?? 'Une expérience formidable.';
                    $name = $t['name'] ?? 'Témoin';
                    $role = $t['role'] ?? ($type === 'parent' ? 'Parent' : 'Étudiant');
                    $image = $t['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop';
                    
                    // Détermination des styles selon le type (Règle 9 : Contraste AAA)
                    $isParent = $type === 'parent';
                    $badgeClass = $isParent 
                        ? 'bg-academy-primary text-white shadow-[0_0_15px_rgba(46,62,80,0.3)]' 
                        : 'bg-academy-accent text-academy-primary shadow-[0_0_15px_rgba(252,215,11,0.3)]';
                    $badgeLabel = $isParent ? 'Parent' : 'Étudiant';
                @endphp

                <div 
                    class="group relative bg-surface rounded-3xl p-8 md:p-10 border border-border hover:border-academy-accent/30 hover:shadow-xl hover:shadow-academy-primary/5 hover:-translate-y-1 transition-all duration-500" 
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 300) }}"
                    role="article"
                    aria-label="Témoignage de {{ $name }}"
                >
                    <!-- Badge de type (Contraste AAA garanti) -->
                    <div class="absolute -top-4 -right-4 w-14 h-14 {{ $badgeClass }} rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-500">
                        @if($isParent)
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        @else
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                        
                        <!-- Label discret du type -->
                        <span class="sr-only">{{ $badgeLabel }}</span>
                    </div>

                    <!-- Guillemet décoratif géant (Style Premium) -->
                    <svg class="absolute top-6 right-6 w-20 h-20 text-academy-accent/5 pointer-events-none select-none" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/>
                    </svg>

                    <!-- Contenu -->
                    <div class="relative z-10">
                        <!-- Citation -->
                        <blockquote class="mb-8">
                            <p class="text-lg text-text font-sans italic leading-relaxed">
                                "{{ $text }}"
                            </p>
                        </blockquote>

                        <!-- Auteur -->
                        <div class="flex items-center space-x-4 pt-6 border-t border-border">
                            <img 
                                src="{{ $image }}" 
                                alt="{{ $name }}, {{ $role }} - Témoin UTC-ACADEMY" 
                                class="w-14 h-14 rounded-full object-cover border-2 border-surface shadow-md group-hover:scale-105 transition-transform duration-300"
                                loading="lazy"
                                decoding="async"
                            >
                            <div>
                                <div class="font-display font-bold text-academy-primary tracking-tight">
                                    {{ $name }}
                                </div>
                                <div class="text-sm text-text-muted font-sans">
                                    {{ $role }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>